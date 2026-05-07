<?php
session_start();
require 'db.php';
if ($_SESSION['role'] != 'doctor') { header("Location: login.php"); exit(); }

$doctor_id = $_SESSION['user_id'];
$today = date('Y-m-d');

// 1. Fetch Basic Appointment List (No complex joins to avoid SQL errors)
$stmt = $pdo->prepare("
    SELECT a.*, p.full_name, p.gender, p.blood_group, p.dob 
    FROM Appointments a 
    JOIN Patients p ON a.patient_id = p.user_id 
    WHERE a.doctor_id = ? AND a.app_date = ?
    ORDER BY a.status DESC, a.app_time ASC
");
$stmt->execute([$doctor_id, $today]);
$appointments = $stmt->fetchAll();

// 2. Stats for header
$pending_count = 0;
foreach($appointments as $app) if($app['status'] == 'Pending') $pending_count++;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Physician Command Center | HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root { --medical-blue: #1a237e; --soft-bg: #f8f9fa; }
        body { background: var(--soft-bg); font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { background: var(--medical-blue); color: white; height: 100vh; position: fixed; width: 250px; padding: 20px; }
        .main-content { margin-left: 250px; padding: 30px; }
        .stat-banner { background: white; border-radius: 15px; border-left: 5px solid #0d6efd; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .patient-card { background: white; border-radius: 12px; border: none; transition: 0.3s; margin-bottom: 15px; }
        .patient-card:hover { box-shadow: 0 8px 20px rgba(0,0,0,0.1); transform: translateY(-2px); }
        .btn-prescribe { background: #198754; color: white; border-radius: 8px; font-weight: 600; }
        .status-badge { font-size: 0.75rem; padding: 5px 12px; border-radius: 20px; }
    </style>
</head>
<body>

<div class="sidebar d-none d-md-block">
    <div class="text-center mb-5">
        <i class="fas fa-user-md fa-3x mb-3"></i>
        <h5 class="fw-bold">Dr. <?= explode(' ', $_SESSION['full_name'] ?? 'Physician')[0] ?></h5>
        <span class="badge bg-primary">On Duty</span>
    </div>
    <nav class="nav flex-column gap-2">
        <a href="doctor_dashboard.php" class="nav-link text-white bg-primary rounded"><i class="fas fa-th-large me-2"></i> Dashboard</a>
        <a href="edit_profile.php" class="nav-link text-white-50"><i class="fas fa-user-circle me-2"></i> Profile</a>
        <a href="logout.php" class="nav-link text-danger mt-5"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
    </nav>
</div>

<div class="main-content">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold text-dark">Patient Management Queue</h2>
            <p class="text-muted">Review patient history and generate digital prescriptions.</p>
        </div>
        <div class="col-md-4 text-end">
            <div class="stat-banner d-inline-block text-start">
                <small class="text-muted text-uppercase fw-bold">Pending Visits</small>
                <h3 class="mb-0 text-primary"><?= $pending_count ?> Patients</h3>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr class="text-uppercase small fw-bold">
                    <th class="ps-4">Schedule</th>
                    <th>Patient Detail</th>
                    <th>Lab/Diagnostic</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Clinical Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($appointments as $app): ?>
                <tr class="patient-card">
                    <td class="ps-4">
                        <div class="fw-bold text-primary"><?= date('h:i A', strtotime($app['app_time'])) ?></div>
                        <small class="text-muted"><?= date('M d, Y') ?></small>
                    </td>
                    <td>
                        <div class="fw-bold"><?= $app['full_name'] ?></div>
                        <div class="small text-muted"><?= $app['gender'] ?> | <?= $app['blood_group'] ?></div>
                    </td>
                    <td>
                        <?php 
                        // Safe check for Lab Status
                        $lab = $pdo->prepare("SELECT status FROM Lab_Bookings WHERE patient_id = ? ORDER BY lab_id DESC LIMIT 1");
                        $lab->execute([$app['patient_id']]);
                        $lab_data = $lab->fetch();
                        
                        if($lab_data):
                            $color = ($lab_data['status'] == 'Done') ? 'success' : 'warning';
                            echo "<span class='badge bg-$color-subtle text-$color border border-$color px-3 rounded-pill'>
                                  <i class='fas fa-flask me-1'></i> " . $lab_data['status'] . "</span>";
                        else:
                            echo "<span class='text-muted small'>No Labs Booked</span>";
                        endif;
                        ?>
                    </td>
                    <td>
                        <?php if($app['status'] == 'Pending'): ?>
                            <span class="badge bg-warning text-dark status-badge">Waiting</span>
                        <?php else: ?>
                            <span class="badge bg-success status-badge">Consulted</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end pe-4">
                        <div class="btn-group">
                            <a href="patient_history.php?patient_id=<?= $app['patient_id'] ?>" class="btn btn-sm btn-outline-primary shadow-sm px-3 rounded-pill me-2">
                                <i class="fas fa-history me-1"></i> History
                            </a>
                            <?php if($app['status'] == 'Pending'): ?>
                                <a href="write_prescription.php?app_id=<?= $app['app_id'] ?>&patient_id=<?= $app['patient_id'] ?>" class="btn btn-sm btn-prescribe shadow-sm px-4 rounded-pill">
                                    <i class="fas fa-file-medical me-1"></i> Start Session
                                </a>
                            <?php else: ?>
                                <button class="btn btn-sm btn-light disabled rounded-pill">Completed</button>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(count($appointments) == 0): ?>
                    <tr><td colspan="5" class="text-center py-5 text-muted">No appointments found for today.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>