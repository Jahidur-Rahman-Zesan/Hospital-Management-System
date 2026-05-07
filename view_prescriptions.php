<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$pres_id = $_GET['id'] ?? null;
$patient_id = $_SESSION['user_id'];

if (!$pres_id) { header("Location: medical_history.php"); exit(); }

// 1. Fetch Prescription Data
$stmt = $pdo->prepare("SELECT * FROM Prescriptions WHERE pres_id = ? AND patient_id = ?");
$stmt->execute([$pres_id, $patient_id]);
$pres = $stmt->fetch();

if (!$pres) { die("<div class='container mt-5 alert alert-danger'>Prescription not found.</div>"); }

// 2. Fetch Doctor and Patient Info separately for safety
$doc_name = $pdo->prepare("SELECT full_name FROM Users WHERE user_id = ?");
$doc_name->execute([$pres['doctor_id']]);
$doctor = $doc_name->fetchColumn();

$pat_info = $pdo->prepare("SELECT * FROM Patients WHERE user_id = ?");
$pat_info->execute([$patient_id]);
$patient = $pat_info->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>E-Prescription | HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #e2e8f0; padding: 60px 0; font-family: 'Inter', sans-serif; }
        .rx-pad { 
            background: white; max-width: 850px; margin: auto; padding: 60px; 
            border-radius: 4px; box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            position: relative; border-top: 15px solid #2563eb;
        }
        .rx-symbol { font-size: 70px; color: #2563eb; font-family: serif; font-weight: bold; line-height: 1; }
        .watermark { position: absolute; top: 40%; left: 25%; font-size: 100px; color: rgba(0,0,0,0.02); transform: rotate(-45deg); pointer-events: none; text-transform: uppercase; }
        .med-list { font-size: 1.15rem; background: #f9fafb; padding: 30px; border-radius: 12px; border-left: 4px solid #2563eb; white-space: pre-wrap; }
        @media print { .no-print { display: none; } body { background: white; padding: 0; } .rx-pad { box-shadow: none; border: none; padding: 20px; } }
    </style>
</head>
<body>

<div class="container">
    <div class="rx-pad shadow">
        <div class="watermark">HMS Care Official</div>
        
        <div class="row border-bottom pb-4 mb-5 align-items-center">
            <div class="col-6">
                <h1 class="fw-bold text-primary mb-0">HMS CARE</h1>
                <p class="text-muted mb-0 small">Specialized Multi-Care Hospital</p>
            </div>
            <div class="col-6 text-end">
                <h4 class="fw-bold mb-1">Dr. <?= htmlspecialchars($doctor) ?></h4>
                <p class="text-muted small mb-0">Visit Date: <?= date('d M, Y', strtotime($pres['created_at'])) ?></p>
            </div>
        </div>

        <div class="row mb-5 bg-light p-3 rounded mx-0">
            <div class="col-md-4"><strong>Patient:</strong> <?= htmlspecialchars($patient['full_name']) ?></div>
            <div class="col-md-4"><strong>Gender:</strong> <?= $patient['gender'] ?></div>
            <div class="col-md-4 text-end"><strong>Blood Group:</strong> <span class="text-danger"><?= $patient['blood_group'] ?></span></div>
        </div>

        <div class="rx-symbol">Rx</div>
        
        <div class="ms-5 ps-2">
            <h6 class="text-uppercase fw-bold text-muted small mb-2">Diagnosis</h6>
            <h4 class="fw-bold text-dark mb-4"><?= htmlspecialchars($pres['diagnosis']) ?></h4>

            <h6 class="text-uppercase fw-bold text-muted small mb-2">Medication Schedule</h6>
            <div class="med-list mb-4 shadow-sm">
                <?= htmlspecialchars($pres['medications']) ?>
            </div>

            <h6 class="text-uppercase fw-bold text-muted small mb-2">Instructions / Advice</h6>
            <p class="text-secondary"><?= nl2br(htmlspecialchars($pres['advice'])) ?></p>
        </div>

        <div class="mt-5 pt-5 border-top no-print text-center">
            <button onclick="window.print()" class="btn btn-primary px-5 py-3 rounded-pill fw-bold shadow">
                <i class="fas fa-print me-2"></i>Print Official Prescription
            </button>
            <a href="medical_history.php" class="btn btn-link d-block mt-3 text-muted">Return to History</a>
        </div>
    </div>
</div>

</body>
</html>