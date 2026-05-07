<?php
session_start();
require 'db.php';
if ($_SESSION['role'] != 'doctor') { header("Location: login.php"); exit(); }
// Fetch appointments for this doctor
$stmt = $pdo->prepare("SELECT a.*, p.full_name FROM Appointments a JOIN Patients p ON a.patient_id = p.patient_id WHERE a.app_date = CURDATE()");
$stmt->execute();
$appointments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Doctor Portal | HMS Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar { height: 100vh; background: #004d40; color: white; position: fixed; width: 250px; }
        .main { margin-left: 250px; padding: 30px; }
        .nav-link { color: #b2dfdb; }
        .nav-link:hover, .nav-link.active { color: white; background: #00695c; }
    </style>
</head>
<body>
    <div class="sidebar d-flex flex-column p-3">
        <h4 class="text-center fw-bold py-3"><i class="fas fa-user-md"></i> DOCTOR</h4>
        <hr>
        <ul class="nav nav-pills flex-column mb-auto">
            <li><a href="doctor_dashboard.php" class="nav-link active"><i class="fas fa-calendar-check me-2"></i> Appointments</a></li>
            <li><a href="clinical_records.php" class="nav-link"><i class="fas fa-history me-2"></i> Medical History</a></li>
            <li><a href="edit_profile.php" class="nav-link"><i class="fas fa-id-card me-2"></i> Profile Info</a></li>
        </ul>
        <a href="logout.php" class="btn btn-outline-light w-100"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main">
        <h2 class="mb-4">Today's Patient List</h2>
        <div class="table-responsive bg-white p-4 shadow-sm rounded">
            <table class="table align-middle">
                <thead><tr><th>Patient Name</th><th>Time</th><th>Reason</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach($appointments as $app): ?>
                    <tr>
                        <td class="fw-bold"><?= $app['full_name'] ?></td>
                        <td><?= $app['app_time'] ?></td>
                        <td><?= $app['reason'] ?></td>
                        <td>
                            <a href="prescribe.php?patient_id=<?= $app['patient_id'] ?>" class="btn btn-success btn-sm rounded-pill px-3">Write Prescription</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>