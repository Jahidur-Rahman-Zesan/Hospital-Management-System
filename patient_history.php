<?php
session_start();
require 'db.php';
if ($_SESSION['role'] != 'doctor') { header("Location: login.php"); exit(); }

$patient_id = $_GET['patient_id'];

// Get Patient Info
$p_stmt = $pdo->prepare("SELECT * FROM Patients WHERE user_id = ?");
$p_stmt->execute([$patient_id]);
$patient = $p_stmt->fetch();

// Get History from ALL doctors
$h_stmt = $pdo->prepare("
    SELECT p.*, u.full_name as doctor_name 
    FROM Prescriptions p 
    JOIN Users u ON p.doctor_id = u.user_id 
    WHERE p.patient_id = ? 
    ORDER BY p.created_at DESC
");
$h_stmt->execute([$patient_id]);
$history = $h_stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Clinical History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
<div class="container" style="max-width: 900px;">
    <div class="card border-0 shadow-sm p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h3><i class="fas fa-file-medical-alt text-primary me-2"></i>Medical Timeline: <?= $patient['full_name'] ?></h3>
            <button onclick="history.back()" class="btn btn-secondary rounded-pill">Back</button>
        </div>
    </div>

    <?php foreach($history as $h): ?>
    <div class="card mb-3 border-0 shadow-sm">
        <div class="card-header bg-white fw-bold d-flex justify-content-between">
            <span>Visit Date: <?= date('d M Y', strtotime($h['created_at'])) ?></span>
            <span class="text-primary">Attended by: Dr. <?= $h['doctor_name'] ?></span>
        </div>
        <div class="card-body">
            <p><strong>Diagnosis:</strong> <?= $h['diagnosis'] ?></p>
            <p><strong>Medications:</strong><br><span class="text-danger"><?= nl2br($h['medications']) ?></span></p>
            <p class="mb-0 text-muted italic"><strong>Advice:</strong> <?= $h['advice'] ?></p>
        </div>
    </div>
    <?php endforeach; ?>
    
    <?php if(count($history) == 0): ?>
        <div class="alert alert-info">No previous medical records found for this patient.</div>
    <?php endif; ?>
</div>
</body>
</html>