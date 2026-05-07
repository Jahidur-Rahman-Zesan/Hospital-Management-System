<?php
session_start();
require 'db.php';
if ($_SESSION['role'] != 'patient') { header("Location: login.php"); exit(); }

$message = "";
$ambulances = $pdo->query("SELECT * FROM Ambulances WHERE status = 'Available'")->fetchAll();

if (isset($_POST['request_ambulance'])) {
    $patient_id = $_SESSION['user_id'];
    $amb_id = $_POST['amb_id'];
    $pickup = $_POST['pickup_location'];
    $dest = $_POST['destination'];

    try {
        $pdo->beginTransaction();

        // 1. Create the booking
        $stmt = $pdo->prepare("INSERT INTO Ambulance_Bookings (patient_id, amb_id, pickup_location, destination, status) VALUES (?, ?, ?, ?, 'Pending')");
        $stmt->execute([$patient_id, $amb_id, $pickup, $dest]);

        // 2. Set ambulance to 'On Mission'
        $upd = $pdo->prepare("UPDATE Ambulances SET status = 'On Mission' WHERE amb_id = ?");
        $upd->execute([$amb_id]);

        $pdo->commit();
        $message = "<div class='alert alert-danger shadow border-0'><i class='fas fa- sirens me-2'></i>Emergency Request Dispatched! Help is on the way.</div>";
    } catch (Exception $e) {
        $pdo->rollBack();
        $message = "<div class='alert alert-warning'>Error: " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Emergency Ambulance | HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #fff5f5; font-family: 'Poppins', sans-serif; }
        .amb-card { border: none; border-radius: 20px; transition: 0.3s; overflow: hidden; background: white; }
        .amb-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(220, 53, 69, 0.1); }
        .status-dot { height: 10px; width: 10px; background-color: #28a745; border-radius: 50%; display: inline-block; margin-right: 5px; }
        .btn-emergency { background: #dc3545; color: white; border-radius: 10px; font-weight: bold; padding: 12px; }
        .btn-emergency:hover { background: #a71d2a; color: white; }
    </style>
</head>
<body class="py-5">
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-danger"><i class="fas fa-ambulance me-2"></i>Emergency Services</h2>
        <a href="patient_dashboard.php" class="btn btn-outline-dark rounded-pill">Back</a>
    </div>

    <?= $message ?>

    <div class="row g-4 mt-2">
        <?php foreach($ambulances as $amb): ?>
        <div class="col-md-4">
            <div class="card amb-card shadow-sm h-100">
                <div class="p-4 text-center bg-danger text-white">
                    <i class="fas fa-truck-medical fa-3x mb-2"></i>
                    <h5 class="mb-0"><?= $amb['type'] ?></h5>
                </div>
                <div class="card-body">
                    <div class="mb-3 text-center">
                        <span class="status-dot"></span> <small class="text-success fw-bold">Ready to Dispatch</small>
                    </div>
                    <p class="mb-1 small text-muted"><b>Driver:</b> <?= $amb['driver_name'] ?></p>
                    <p class="mb-3 small text-muted"><b>Vehicle:</b> <?= $amb['vehicle_number'] ?></p>
                    
                    <button class="btn btn-danger w-100 rounded-pill" data-bs-toggle="modal" data-bs-target="#requestModal<?= $amb['amb_id'] ?>">
                        Request This
                    </button>
                </div>
            </div>

            <div class="modal fade" id="requestModal<?= $amb['amb_id'] ?>" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 rounded-4">
                        <div class="modal-header border-0">
                            <h5 class="fw-bold">Request Details</h5>
                            <button type="button" class="btn-close" data-bs-toggle="modal"></button>
                        </div>
                        <form method="POST">
                            <div class="modal-body p-4">
                                <input type="hidden" name="amb_id" value="<?= $amb['amb_id'] ?>">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Pickup Location</label>
                                    <textarea name="pickup_location" class="form-control" rows="2" placeholder="Enter full address..." required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Destination (Hospital Branch)</label>
                                    <input type="text" name="destination" class="form-control" value="Main HMS City Branch" required>
                                </div>
                                <div class="alert alert-light small text-muted">
                                    <i class="fas fa-info-circle me-1"></i> A driver will contact you at your registered phone number.
                                </div>
                            </div>
                            <div class="modal-footer border-0">
                                <button type="submit" name="request_ambulance" class="btn btn-emergency w-100 shadow">Confirm Emergency Request</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>