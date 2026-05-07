<?php
session_start();
require 'db.php';
if ($_SESSION['role'] != 'admin') { header("Location: login.php"); exit(); }

// Assign Patient to Bed
if(isset($_POST['assign_bed'])) {
    $bed_id = $_POST['bed_id'];
    $p_id = $_POST['patient_id'];
    $stmt = $pdo->prepare("UPDATE Beds SET is_occupied=1, current_patient_id=?, check_in_date=NOW() WHERE bed_id=?");
    $stmt->execute([$p_id, $bed_id]);
    header("Location: admin_beds.php?msg=assigned");
}

$wards = $pdo->query("SELECT * FROM Wards")->fetchAll();
$patients = $pdo->query("SELECT user_id, full_name FROM Patients")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Bed Management | HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .bed-box { border-radius: 15px; border: 2px solid #e2e8f0; transition: 0.3s; }
        .bed-occupied { background: #fee2e2; border-color: #ef4444; }
        .bed-free { background: #f0fdf4; border-color: #22c55e; }
    </style>
</head>
<body class="bg-light p-5">
<div class="container">
    <div class="d-flex justify-content-between mb-4">
        <h2 class="fw-bold">Ward & Bed Status</h2>
        <a href="admin_dashboard.php" class="btn btn-outline-dark">Back</a>
    </div>

    <?php foreach($wards as $w): ?>
    <div class="card mb-4 border-0 shadow-sm rounded-4">
        <div class="card-header bg-white p-4">
            <h5 class="fw-bold mb-0"><?= $w['ward_name'] ?> (<?= $w['ward_type'] ?>)</h5>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <?php
                $beds = $pdo->prepare("SELECT * FROM Beds WHERE ward_id = ?");
                $beds->execute([$w['ward_id']]);
                foreach($beds->fetchAll() as $b):
                ?>
                <div class="col-md-3">
                    <div class="bed-box p-3 text-center <?= $b['is_occupied'] ? 'bed-occupied' : 'bed-free' ?>">
                        <i class="fas fa-bed fa-2x mb-2"></i>
                        <h6 class="fw-bold mb-1">Bed <?= $b['bed_number'] ?></h6>
                        
                        <?php if($b['is_occupied']): ?>
                            <small class="text-danger d-block mb-2">Occupied</small>
                            <button class="btn btn-sm btn-outline-danger w-100 rounded-pill">View Patient</button>
                        <?php else: ?>
                            <small class="text-success d-block mb-2">Available ($<?= $b['daily_rate'] ?>/day)</small>
                            <button class="btn btn-sm btn-success w-100 rounded-pill" data-bs-toggle="modal" data-bs-target="#assignModal<?= $b['bed_id'] ?>">Assign</button>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="modal fade" id="assignModal<?= $b['bed_id'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <form method="POST" class="modal-content">
                            <div class="modal-header">Assign Bed <?= $b['bed_number'] ?></div>
                            <div class="modal-body">
                                <input type="hidden" name="bed_id" value="<?= $b['bed_id'] ?>">
                                <select name="patient_id" class="form-select" required>
                                    <option value="">Select Patient</option>
                                    <?php foreach($patients as $p) echo "<option value='{$p['user_id']}'>{$p['full_name']}</option>"; ?>
                                </select>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" name="assign_bed" class="btn btn-primary">Check-In Patient</button>
                            </div>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>