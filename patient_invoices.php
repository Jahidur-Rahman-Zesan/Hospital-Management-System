<?php
session_start();
require 'db.php';
if ($_SESSION['role'] != 'patient') { header("Location: login.php"); exit(); }

$patient_id = $_SESSION['user_id'];

// 1. Get Completed Doctor Appointments (Only status = 'Done')
$stmt_doc = $pdo->prepare("SELECT a.*, u.full_name as doctor_name FROM Appointments a JOIN Users u ON a.doctor_id = u.user_id WHERE a.patient_id = ? AND a.status = 'Done'");
$stmt_doc->execute([$patient_id]);
$doc_fees = $stmt_doc->fetchAll();

// 2. Get Lab Bookings
$stmt_lab = $pdo->prepare("SELECT lb.*, lt.test_name FROM Lab_Bookings lb JOIN Lab_Tests lt ON lb.test_id = lt.test_id WHERE lb.patient_id = ?");
$stmt_lab->execute([$patient_id]);
$lab_fees = $stmt_lab->fetchAll();

// 3. Get Ambulance Requests
$stmt_amb = $pdo->prepare("SELECT * FROM Ambulance_Bookings WHERE patient_id = ?");
$stmt_amb->execute([$patient_id]);
$amb_fees = $stmt_amb->fetchAll();

// Calculate Total
$total = 0;
foreach($doc_fees as $d) $total += 50; // Standard $50 fee
foreach($lab_fees as $l) $total += $l['total_fee'];
foreach($amb_fees as $a) $total += 100; // Standard $100 ambulance fee
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Billing | HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; }
        .invoice-box { background: white; border-radius: 20px; padding: 40px; border-top: 8px solid #0d6efd; }
        .table thead { background: #f8f9fa; }
        .total-section { background: #e7f1ff; border-radius: 10px; padding: 20px; }
    </style>
</head>
<body class="py-5">
<div class="container">
    <div class="invoice-box shadow-sm mx-auto" style="max-width: 900px;">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h1 class="fw-bold text-primary mb-0">HMS CARE</h1>
                <p class="text-muted">Invoice for Patient ID: #<?= $patient_id ?></p>
            </div>
            <div class="text-end">
                <h5 class="fw-bold mb-0">Statement Date</h5>
                <p><?= date('M d, Y') ?></p>
                <a href="patient_dashboard.php" class="btn btn-sm btn-outline-secondary d-print-none">Back to Dashboard</a>
            </div>
        </div>

        <h5 class="fw-bold mb-3 border-bottom pb-2">Itemized Charges</h5>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Service Description</th>
                    <th>Date</th>
                    <th class="text-end">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($doc_fees as $d): ?>
                <tr>
                    <td><i class="fas fa-user-md me-2 text-primary"></i>Consultation: Dr. <?= $d['doctor_name'] ?></td>
                    <td><?= $d['app_date'] ?></td>
                    <td class="text-end">$50.00</td>
                </tr>
                <?php endforeach; ?>

                <?php foreach($lab_fees as $l): ?>
                <tr>
                    <td><i class="fas fa-flask me-2 text-success"></i>Lab Test: <?= $l['test_name'] ?></td>
                    <td><?= $l['booking_date'] ?></td>
                    <td class="text-end">$<?= number_format($l['total_fee'], 2) ?></td>
                </tr>
                <?php endforeach; ?>

                <?php foreach($amb_fees as $a): ?>
                <tr>
                    <td><i class="fas fa-ambulance me-2 text-danger"></i>Emergency Ambulance Service</td>
                    <td><?= date('Y-m-d', strtotime($a['request_time'])) ?></td>
                    <td class="text-end">$100.00</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="row mt-5">
            <div class="col-md-6">
                <p class="small text-muted">* Doctor consultation fees are only added after the appointment is marked as completed by the medical staff.</p>
            </div>
            <div class="col-md-6">
                <div class="total-section text-end">
                    <h5 class="mb-1">Total Balance Due</h5>
                    <h2 class="fw-bold text-primary">$<?= number_format($total, 2) ?></h2>
                    <button class="btn btn-primary px-5 mt-3 rounded-pill d-print-none" onclick="window.print()">
                        <i class="fas fa-print me-2"></i>Print Invoice
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>