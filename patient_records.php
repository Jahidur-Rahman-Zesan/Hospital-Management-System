<?php
session_start();
require 'db.php';
if ($_SESSION['role'] != 'patient') { header("Location: login.php"); exit(); }

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT patient_id FROM Patients WHERE user_id = ?");
$stmt->execute([$user_id]);
$patient = $stmt->fetch();
$p_id = $patient['patient_id'];

// Fetch Records
$records = $pdo->prepare("SELECT mr.*, u.email as doc_name FROM Medical_Records mr JOIN Doctors d ON mr.doctor_id = d.doctor_id JOIN Users u ON d.user_id = u.user_id WHERE mr.patient_id = ?");
$records->execute([$p_id]);
$my_history = $records->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Records | HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h3><i class="fas fa-file-medical text-success"></i> My Medical History</h3>
    <?php foreach($my_history as $rec): ?>
    <div class="card mb-3 p-3 shadow-sm border-0">
        <div class="d-flex justify-content-between">
            <strong>Diagnosis: <?php echo $rec['diagnosis']; ?></strong>
            <small class="text-muted"><?php echo $rec['record_date']; ?></small>
        </div>
        <p class="mb-0 mt-2 text-secondary">Plan: <?php echo $rec['treatment_plan']; ?></p>
        <small class="text-primary">Attending: Dr. <?php echo $rec['doc_name']; ?></small>
    </div>
    <?php endforeach; ?>
</div>
</body>
</html>