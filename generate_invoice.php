<?php
session_start();
require 'db.php';

if (!isset($_GET['patient_id'])) { die("Patient ID required."); }
$p_id = $_GET['patient_id'];

// 1. Fetch Patient Details
$stmt = $pdo->prepare("SELECT * FROM Patients WHERE patient_id = ?");
$stmt->execute([$p_id]);
$patient = $stmt->fetch();

// 2. Calculate Lab Test Totals
$stmt = $pdo->prepare("SELECT SUM(c.price) as total FROM Lab_Bookings lb 
                       JOIN Lab_Tests_Catalog c ON lb.test_catalog_id = c.test_catalog_id 
                       WHERE lb.patient_id = ? AND lb.payment_status = 'Pending'");
$stmt->execute([$p_id]);
$lab_total = $stmt->fetch()['total'] ?? 0;

// 3. Calculate Pharmacy Totals (from Prescriptions)
$stmt = $pdo->prepare("SELECT SUM(m.price_per_unit) as total FROM Prescription_Items pi 
                       JOIN Medicines m ON pi.medicine_id = m.medicine_id 
                       JOIN Prescriptions p ON pi.prescription_id = p.prescription_id 
                       WHERE p.patient_id = ?");
$stmt->execute([$p_id]);
$med_total = $stmt->fetch()['total'] ?? 0;

// 4. Calculate Room Charges (Stay duration * Price)
$stmt = $pdo->prepare("SELECT SUM(DATEDIFF(COALESCE(discharge_date, CURDATE()), admission_date) * r.price_per_day) as total 
                       FROM Admissions a JOIN Rooms r ON a.room_id = r.room_id 
                       WHERE a.patient_id = ?");
$stmt->execute([$p_id]);
$room_total = $stmt->fetch()['total'] ?? 0;

$grand_total = $lab_total + $med_total + $room_total + 50; // $50 fixed consultation fee
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Invoice #<?php echo time(); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .invoice-box { background: white; padding: 50px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
        @media print { .btn-print { display: none; } }
    </style>
</head>
<body class="bg-secondary py-5">
<div class="container invoice-box" style="max-width: 800px;">
    <div class="d-flex justify-content-between mb-5">
        <div>
            <h2 class="text-primary fw-bold">HMS CARE</h2>
            <p class="text-muted">123 Hospital Lane, Medical City<br>Phone: +1 800-555-0199</p>
        </div>
        <div class="text-end">
            <h4 class="fw-bold">INVOICE</h4>
            <p class="mb-0">Date: <?php echo date('d M Y'); ?></p>
            <p>Patient ID: #<?php echo $p_id; ?></p>
        </div>
    </div>

    <h5>Billed To:</h5>
    <p class="fw-bold mb-4"><?php echo $patient['full_name']; ?><br><span class="fw-normal text-muted"><?php echo $patient['phone'] ?? 'N/A'; ?></span></p>

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Description</th>
                <th class="text-end">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>Consultation Fee (Dr. Assigned)</td><td class="text-end">$50.00</td></tr>
            <tr><td>Laboratory Services (Tests & Reports)</td><td class="text-end">$<?php echo number_format($lab_total, 2); ?></td></tr>
            <tr><td>Pharmacy Charges (Medicines)</td><td class="text-end">$<?php echo number_format($med_total, 2); ?></td></tr>
            <tr><td>Room & Bed Charges (IPD)</td><td class="text-end">$<?php echo number_format($room_total, 2); ?></td></tr>
            <tr class="table-primary fw-bold">
                <td class="text-end text-uppercase">Grand Total</td>
                <td class="text-end">$<?php echo number_format($grand_total, 2); ?></td>
            </tr>
        </tbody>
    </table>

    <div class="mt-5 text-center">
        <button onclick="window.print()" class="btn btn-dark btn-print px-5 rounded-pill">Print Invoice</button>
        <p class="mt-3 small text-muted">Thank you for choosing HMS Care. Wishing you a speedy recovery!</p>
    </div>
</div>
</body>
</html>