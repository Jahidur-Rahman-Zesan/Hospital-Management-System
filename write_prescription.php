<?php
session_start();
require 'db.php';
if ($_SESSION['role'] != 'doctor') { header("Location: login.php"); exit(); }

$app_id = $_GET['app_id'];
$patient_id = $_GET['patient_id'];

if (isset($_POST['save_pres'])) {
    $diag = $_POST['diagnosis'];
    $meds = $_POST['medications'];
    $advice = $_POST['advice'];
    $doc_id = $_SESSION['user_id'];

    // 1. Save Prescription
    $stmt = $pdo->prepare("INSERT INTO Prescriptions (app_id, patient_id, doctor_id, diagnosis, medications, advice) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$app_id, $patient_id, $doc_id, $diag, $meds, $advice]);

    // 2. Mark Appointment as Done (This triggers the Invoice fee)
    $upd = $pdo->prepare("UPDATE Appointments SET status = 'Done' WHERE app_id = ?");
    $upd->execute([$app_id]);

    header("Location: doctor_dashboard.php?msg=prescribed");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>New Prescription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container" style="max-width: 700px;">
        <div class="card border-0 shadow-lg p-4">
            <h4 class="fw-bold mb-4 text-success"><i class="fas fa-prescription-bottle-alt me-2"></i>Generate Prescription</h4>
            <form method="POST">
                <div class="mb-3">
                    <label class="fw-bold">Diagnosis / Problem</label>
                    <input type="text" name="diagnosis" class="form-control" placeholder="e.g. Acute Migraine" required>
                </div>
                <div class="mb-3">
                    <label class="fw-bold">Medications & Dosage</label>
                    <textarea name="medications" class="form-control" rows="4" placeholder="1. Paracetamol 500mg - Twice daily..." required></textarea>
                </div>
                <div class="mb-4">
                    <label class="fw-bold">Special Advice</label>
                    <textarea name="advice" class="form-control" rows="2" placeholder="Drink plenty of water, rest for 2 days..."></textarea>
                </div>
                <div class="d-grid">
                    <button type="submit" name="save_pres" class="btn btn-success p-3 fw-bold shadow">Save Prescription & Complete Session</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>