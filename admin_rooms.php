<?php
session_start();
require 'db.php';
if ($_SESSION['role'] != 'admin') { header("Location: login.php"); exit(); }

// 1. Add Ward Logic
if(isset($_POST['add_ward'])) {
    $stmt = $pdo->prepare("INSERT INTO Wards (ward_name, ward_type, base_charge) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['name'], $_POST['type'], $_POST['charge']]);
}

// 2. Add Bed Logic
if(isset($_POST['add_bed'])) {
    $stmt = $pdo->prepare("INSERT INTO Beds (ward_id, bed_number, daily_rate) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['ward_id'], $_POST['bed_no'], $_POST['rate']]);
}

// 3. Assign Patient to Bed
if(isset($_POST['assign_patient'])) {
    $stmt = $pdo->prepare("UPDATE Beds SET is_occupied=1, current_patient_id=?, check_in_date=NOW() WHERE bed_id=?");
    $stmt->execute([$_POST['patient_id'], $_POST['bed_id']]);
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
        .bed-item { border: 2px solid #e2e8f0; border-radius: 12px; transition: 0.3s; padding: 15px; }
        .occupied { background: #fee2e2; border-color: #f87171; }
        .available { background: #f0fdf4; border-color: #4ade80; }
    </style>
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2 class="fw-bold">Ward & Bed Management</h2>
        </div>
        <div class="col-md-6 text-end">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#wardModal">+ Add New Ward</button>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#bedModal">+ Add New Bed</button>
        </div>
    </div>

    <?php foreach($wards as $w): ?>
    <div class="card mb-4 border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-dark text-white p-3 fw-bold">
            <?= $w['ward_name'] ?> - <span class="small text-warning"><?= $w['ward_type'] ?></span>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <?php
                $beds = $pdo->prepare("SELECT b.*, p.full_name FROM Beds b LEFT JOIN Patients p ON b.current_patient_id = p.user_id WHERE b.ward_id = ?");
                $beds->execute([$w['ward_id']]);
                foreach($beds->fetchAll() as $b):
                ?>
                <div class="col-md-3">
                    <div class="bed-item text-center <?= $b['is_occupied'] ? 'occupied' : 'available' ?>">
                        <h6 class="fw-bold">Bed <?= $b['bed_number'] ?></h6>
                        <?php if($b['is_occupied']): ?>
                            <small class="d-block text-danger">Patient: <?= $b['full_name'] ?></small>
                        <?php else: ?>
                            <small class="d-block text-success">$<?= $b['daily_rate'] ?> / Day</small>
                            <button class="btn btn-sm btn-dark mt-2 w-100 rounded-pill" data-bs-toggle="modal" data-bs-target="#assignModal<?= $b['bed_id'] ?>">Check-In</button>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="modal fade" id="assignModal<?= $b['bed_id'] ?>" tabindex="-1">
                    <div class="modal-dialog"><form method="POST" class="modal-content">
                        <div class="modal-body p-4">
                            <h5 class="fw-bold mb-3">Assign Bed <?= $b['bed_number'] ?></h5>
                            <input type="hidden" name="bed_id" value="<?= $b['bed_id'] ?>">
                            <select name="patient_id" class="form-select mb-3" required>
                                <option value="">Select Patient</option>
                                <?php foreach($patients as $p) echo "<option value='{$p['user_id']}'>{$p['full_name']}</option>"; ?>
                            </select>
                            <button type="submit" name="assign_patient" class="btn btn-primary w-100">Confirm Check-In</button>
                        </div>
                    </form></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="modal fade" id="wardModal" tabindex="-1">
    <div class="modal-dialog"><form method="POST" class="modal-content p-4">
        <h5 class="fw-bold">Create Ward</h5>
        <input type="text" name="name" class="form-control mb-2" placeholder="Ward Name (e.g. Ward A)" required>
        <select name="type" class="form-select mb-2">
            <option>General</option><option>ICU</option><option>VIP</option>
        </select>
        <input type="number" name="charge" class="form-control mb-3" placeholder="Base Admission Charge">
        <button type="submit" name="add_ward" class="btn btn-primary">Save Ward</button>
    </form></div>
</div>

<div class="modal fade" id="bedModal" tabindex="-1">
    <div class="modal-dialog"><form method="POST" class="modal-content p-4">
        <h5 class="fw-bold">Add Bed</h5>
        <select name="ward_id" class="form-select mb-2">
            <?php foreach($wards as $w) echo "<option value='{$w['ward_id']}'>{$w['ward_name']}</option>"; ?>
        </select>
        <input type="text" name="bed_no" class="form-control mb-2" placeholder="Bed Number (e.g. 101)" required>
        <input type="number" name="rate" class="form-control mb-3" placeholder="Daily Rate ($)" required>
        <button type="submit" name="add_bed" class="btn btn-primary">Save Bed</button>
    </form></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>