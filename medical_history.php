<?php
session_start();
require 'db.php';

// Check if patient is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'patient') {
    header("Location: login.php");
    exit();
}

$patient_id = $_SESSION['user_id'];

// Get all records for this patient
$stmt = $pdo->prepare("SELECT * FROM Prescriptions WHERE patient_id = ? ORDER BY created_at DESC");
$stmt->execute([$patient_id]);
$records = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Medical Timeline | HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; font-family: 'Inter', sans-serif; }
        .page-header { background: #1e293b; color: white; padding: 40px 0; border-radius: 0 0 40px 40px; margin-bottom: 30px; }
        .history-card { border: none; border-radius: 20px; transition: 0.3s; background: white; border-left: 6px solid #3b82f6; }
        .history-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .date-box { background: #eff6ff; color: #1d4ed8; padding: 10px; border-radius: 12px; text-align: center; min-width: 80px; }
        .btn-view { background: #3b82f6; color: white; border-radius: 10px; font-weight: 600; }
    </style>
</head>
<body>

<div class="page-header shadow">
    <div class="container text-center">
        <h2 class="fw-bold">My Medical Timeline</h2>
        <p class="opacity-75">All your previous consultations and prescriptions in one place</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                <h4 class="fw-bold text-secondary">Consultation History</h4>
                <a href="patient_dashboard.php" class="btn btn-outline-dark rounded-pill px-4">Back to Dashboard</a>
            </div>

            <?php if (count($records) > 0): ?>
                <?php foreach ($records as $r): 
                    // Separate query for Doctor Name to ensure zero errors
                    $d_stmt = $pdo->prepare("SELECT full_name FROM Users WHERE user_id = ?");
                    $d_stmt->execute([$r['doctor_id']]);
                    $doctor_name = $d_stmt->fetchColumn() ?: "Hospital Doctor";
                ?>
                <div class="card history-card shadow-sm p-4 mb-3">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center border-end">
                            <div class="date-box mx-auto">
                                <h5 class="fw-bold mb-0"><?= date('d', strtotime($r['created_at'])) ?></h5>
                                <small class="text-uppercase"><?= date('M Y', strtotime($r['created_at'])) ?></small>
                            </div>
                        </div>
                        <div class="col-md-7 ps-4">
                            <h5 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($r['diagnosis']) ?></h5>
                            <p class="mb-0 text-muted">
                                <i class="fas fa-user-md me-1 text-primary"></i> Dr. <?= htmlspecialchars($doctor_name) ?>
                            </p>
                        </div>
                        <div class="col-md-3 text-end">
                            <a href="view_prescriptions.php?id=<?= $r['pres_id'] ?>" class="btn btn-view px-4 py-2">
                                <i class="fas fa-file-medical me-2"></i>View Prescription
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-5 bg-white rounded-4 shadow-sm border">
                    <i class="fas fa-clipboard-list fa-4x text-light mb-3"></i>
                    <h4 class="text-muted">No consultations found.</h4>
                    <p class="text-muted small">When a doctor completes your appointment, your records will appear here.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>