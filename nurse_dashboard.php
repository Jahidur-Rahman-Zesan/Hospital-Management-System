<?php
session_start();
require 'db.php';
if ($_SESSION['role'] != 'nurse') { header("Location: login.php"); exit(); }

// 1. Handle Lab Completion
if (isset($_GET['complete_lab'])) {
    $pdo->prepare("UPDATE Lab_Bookings SET status = 'Done' WHERE lab_id = ?")->execute([$_GET['complete_lab']]);
    header("Location: nurse_dashboard.php?msg=lab_done");
}

// 2. Fetch Pending Labs
$labs = $pdo->query("SELECT lb.*, p.full_name, lt.test_name FROM Lab_Bookings lb JOIN Patients p ON lb.patient_id = p.user_id JOIN Lab_Tests lt ON lb.test_id = lt.test_id WHERE lb.status = 'Pending'")->fetchAll();

// 3. Fetch Today's Queue (To record Vitals)
$queue = $pdo->query("SELECT a.*, p.full_name FROM Appointments a JOIN Patients p ON a.patient_id = p.user_id WHERE a.app_date = CURDATE() AND a.status = 'Pending'")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Nurse Station | HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f0fdfa; font-family: 'Segoe UI', sans-serif; }
        .station-card { border: none; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .nav-nurse { background: #0d9488; color: white; }
    </style>
</head>
<body>
<nav class="navbar nav-nurse shadow-sm px-4 py-3 mb-4">
    <span class="navbar-brand text-white fw-bold"><i class="fas fa-user-nurse me-2"></i>Nurse Command Center</span>
    <a href="logout.php" class="btn btn-sm btn-light rounded-pill">Logout</a>
</nav>

<div class="container-fluid px-4">
    <div class="row g-4">
        <div class="col-md-7">
            <div class="card station-card h-100 p-4">
                <h5 class="fw-bold text-teal mb-4"><i class="fas fa-microscope me-2"></i>Pending Lab Tests</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr><th>Patient</th><th>Test Name</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach($labs as $l): ?>
                            <tr>
                                <td class="fw-bold"><?= $l['full_name'] ?></td>
                                <td><span class="badge bg-info text-dark"><?= $l['test_name'] ?></span></td>
                                <td><a href="?complete_lab=<?= $l['lab_id'] ?>" class="btn btn-sm btn-success rounded-pill">Mark Done</a></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card station-card h-100 p-4">
                <h5 class="fw-bold mb-4 text-primary"><i class="fas fa-heartbeat me-2"></i>Patient Vitals Prep</h5>
                <p class="small text-muted">Update vitals for patients in today's queue.</p>
                <div class="list-group list-group-flush">
                    <?php foreach($queue as $q): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <div>
                            <div class="fw-bold"><?= $q['full_name'] ?></div>
                            <small class="text-muted">Appt: <?= $q['app_time'] ?></small>
                        </div>
                        <button class="btn btn-sm btn-outline-primary rounded-pill">Record Vitals</button>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>