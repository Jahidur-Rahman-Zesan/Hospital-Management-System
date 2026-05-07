<?php
session_start();
require 'db.php';
if ($_SESSION['role'] != 'admin') { header("Location: login.php"); exit(); }

// --- HANDLE APPROVALS ---
if(isset($_GET['approve_reschedule'])) {
    $id = $_GET['approve_reschedule'];
    // Move requested_time to app_time and clear the request
    $pdo->prepare("UPDATE Appointments SET app_time = requested_time, requested_time = NULL, reschedule_status = 'Approved' WHERE app_id = ?")->execute([$id]);
    header("Location: admin_dashboard.php?msg=reschedule_success");
}

// --- FETCH STATS ---
$total_staff = $pdo->query("SELECT COUNT(*) FROM Users WHERE role != 'patient'")->fetchColumn();
$occupied_beds = $pdo->query("SELECT COUNT(*) FROM Beds WHERE is_occupied = 1")->fetchColumn();
$pending_reschedules = $pdo->query("SELECT a.*, p.full_name FROM Appointments a JOIN Patients p ON a.patient_id = p.user_id WHERE reschedule_status = 'Pending'")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Panel | HMS Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .sidebar { height: 100vh; background: #212529; color: white; position: fixed; width: 250px; }
        .main { margin-left: 250px; padding: 30px; }
        .nav-link { color: #adb5bd; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { color: white; background: #343a40; }
        .stat-card { border: none; border-radius: 15px; transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        .badge-pending { background: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
    </style>
</head>
<body>
    <div class="sidebar d-flex flex-column p-3">
        <h4 class="text-center fw-bold py-3 text-primary"><i class="fas fa-hospital-user"></i> HMS ADMIN</h4>
        <hr>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item"><a href="admin_dashboard.php" class="nav-link active"><i class="fas fa-home me-2"></i> Dashboard</a></li>
            <li><a href="manage_staff.php" class="nav-link"><i class="fas fa-user-md me-2"></i> Manage Staff</a></li>
            <li><a href="manage_rooms.php" class="nav-link"><i class="fas fa-bed me-2"></i> Ward Management</a></li>
            <li><a href="manage_billing.php" class="nav-link"><i class="fas fa-file-invoice-dollar me-2"></i> Billing & Discharge</a></li>
            <li><a href="edit_profile.php" class="nav-link"><i class="fas fa-user-cog me-2"></i> Profile Settings</a></li>
        </ul>
        <hr>
        <a href="logout.php" class="btn btn-danger w-100 rounded-pill"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main">
        <h2 class="fw-bold">Administrative Overview</h2>
        
        <div class="row mt-4 g-3">
            <div class="col-md-4">
                <div class="card stat-card shadow-sm p-4 bg-white">
                    <h5>Staff Control</h5>
                    <h3 class="fw-bold text-primary"><?= $total_staff ?></h3>
                    <p class="text-muted small">Total active medical personnel.</p>
                    <a href="manage_staff.php" class="btn btn-outline-primary btn-sm rounded-pill">Manage Staff</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card shadow-sm p-4 bg-white">
                    <h5>Ward Occupancy</h5>
                    <h3 class="fw-bold text-danger"><?= $occupied_beds ?></h3>
                    <p class="text-muted small">Beds currently occupied by patients.</p>
                    <a href="manage_rooms.php" class="btn btn-outline-primary btn-sm rounded-pill">Check Beds</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card shadow-sm p-4 bg-white border-start border-warning border-5">
                    <h5>Reschedule Alerts</h5>
                    <h3 class="fw-bold text-warning"><?= count($pending_reschedules) ?></h3>
                    <p class="text-muted small">Pending appointment changes.</p>
                </div>
            </div>
        </div>

        <div class="card mt-5 border-0 shadow-sm rounded-4">
            <div class="card-header bg-white p-4">
                <h5 class="fw-bold mb-0 text-dark">Reschedule Requests</h5>
            </div>
            <div class="table-responsive p-3">
                <table class="table align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th>Patient</th>
                            <th>Current Time</th>
                            <th>Requested Time</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($pending_reschedules as $pr): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($pr['full_name']) ?></strong></td>
                            <td class="text-muted"><?= $pr['app_time'] ?></td>
                            <td><span class="badge badge-pending px-3 py-2"><?= $pr['requested_time'] ?></span></td>
                            <td>
                                <a href="?approve_reschedule=<?= $pr['app_id'] ?>" class="btn btn-sm btn-success rounded-pill px-3">Approve Change</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(!$pending_reschedules): ?>
                            <tr><td colspan="4" class="text-center py-4 text-muted">No pending reschedule requests.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>