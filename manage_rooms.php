<?php
session_start();
require 'db.php';
if ($_SESSION['role'] != 'admin') { header("Location: login.php"); exit(); }

// 1. ADD ROOM LOGIC
if (isset($_POST['add_room'])) {
    $stmt = $pdo->prepare("INSERT INTO Rooms (room_number, room_type, price_per_day) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['room_num'], $_POST['type'], $_POST['price']]);
    header("Location: manage_rooms.php?msg=room_added");
}

// 2. ADD BED LOGIC
if (isset($_POST['add_bed'])) {
    $stmt = $pdo->prepare("INSERT INTO Beds (room_id, bed_number) VALUES (?, ?)");
    $stmt->execute([$_POST['room_id'], $_POST['bed_num']]);
    header("Location: manage_rooms.php?msg=bed_added");
}

// 3. PATIENT CHECK-IN LOGIC (New Feature)
if (isset($_POST['check_in'])) {
    $bed_id = $_POST['bed_id'];
    $patient_id = $_POST['patient_id'];
    // Update bed status and set check-in time
    $stmt = $pdo->prepare("UPDATE Beds SET is_occupied = 1, current_patient_id = ?, check_in_date = NOW() WHERE bed_id = ?");
    $stmt->execute([$patient_id, $bed_id]);
    header("Location: manage_rooms.php?msg=checked_in");
}

// 4. DELETE LOGIC
if (isset($_GET['delete_room'])) {
    $pdo->prepare("DELETE FROM Rooms WHERE room_id = ?")->execute([$_GET['delete_room']]);
    header("Location: manage_rooms.php");
}
if (isset($_GET['delete_bed'])) {
    $pdo->prepare("DELETE FROM Beds WHERE bed_id = ?")->execute([$_GET['delete_bed']]);
    header("Location: manage_rooms.php");
}

// Fetch all rooms, patients (for dropdown), and beds
$rooms = $pdo->query("SELECT * FROM Rooms ORDER BY room_number ASC")->fetchAll();
$patients = $pdo->query("SELECT user_id, full_name FROM Patients")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Ward Management | HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .room-card { border: none; border-radius: 15px; margin-bottom: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); overflow: hidden; }
        .bed-item { background: white; border: 1px solid #dee2e6; border-radius: 10px; padding: 10px; margin-bottom: 10px; transition: 0.3s; }
        .bed-occupied { border-left: 5px solid #dc3545; background: #fff5f5; }
        .bed-available { border-left: 5px solid #198754; }
    </style>
</head>
<body class="py-4">
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary"><i class="fas fa-hospital me-2"></i>Ward & Bed Control</h2>
        <a href="admin_dashboard.php" class="btn btn-secondary rounded-pill shadow-sm">Back to Dashboard</a>
    </div>

    <div class="card p-4 shadow-sm border-0 mb-4 rounded-4">
        <h5 class="fw-bold mb-3">Add New Room/Ward</h5>
        <form method="POST" class="row g-3">
            <div class="col-md-3">
                <label class="small fw-bold">Room Number</label>
                <input type="text" name="room_num" class="form-control" placeholder="e.g. 101" required>
            </div>
            <div class="col-md-3">
                <label class="small fw-bold">Type</label>
                <select name="type" class="form-select">
                    <option value="General">General</option>
                    <option value="Ward">Ward</option>
                    <option value="Private">Private</option>
                    <option value="ICU">ICU</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="small fw-bold">Price per Day ($)</label>
                <input type="number" name="price" class="form-control" placeholder="e.g. 150" required>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" name="add_room" class="btn btn-primary w-100 shadow-sm"><i class="fas fa-plus me-1"></i> Add Room</button>
            </div>
        </form>
    </div>

    <div class="row">
        <?php foreach($rooms as $r): ?>
        <div class="col-md-12">
            <div class="card room-card">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <span class="badge bg-primary me-2"><?= $r['room_type'] ?></span>
                        <strong class="fs-5">Room <?= $r['room_number'] ?></strong>
                        <span class="text-muted ms-3 font-monospace">$<?= $r['price_per_day'] ?>/day</span>
                    </div>
                    <a href="?delete_room=<?= $r['room_id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete Room and all its beds?')"><i class="fas fa-trash"></i></a>
                </div>
                
                <div class="card-body bg-light border-top">
                    <div class="row">
                        <div class="col-md-8">
                            <h6 class="fw-bold mb-3 text-secondary">Beds Status:</h6>
                            <div class="row">
                            <?php 
                            $stmt = $pdo->prepare("SELECT b.*, p.full_name FROM Beds b LEFT JOIN Patients p ON b.current_patient_id = p.user_id WHERE b.room_id = ?");
                            $stmt->execute([$r['room_id']]);
                            $beds = $stmt->fetchAll();
                            
                            foreach($beds as $b): ?>
                                <div class="col-md-6">
                                    <div class="bed-item <?= $b['is_occupied'] ? 'bed-occupied' : 'bed-available' ?>">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span>
                                                <i class="fas fa-bed me-2 <?= $b['is_occupied'] ? 'text-danger' : 'text-success' ?>"></i>
                                                <strong><?= $b['bed_number'] ?></strong>
                                            </span>
                                            <a href="?delete_bed=<?= $b['bed_id'] ?>" class="text-danger text-decoration-none" onclick="return confirm('Remove Bed?')">&times;</a>
                                        </div>
                                        
                                        <?php if($b['is_occupied']): ?>
                                            <div class="mt-2 small text-muted">
                                                <i class="fas fa-user me-1"></i> <?= htmlspecialchars($b['full_name']) ?><br>
                                                <i class="fas fa-calendar-alt me-1"></i> In: <?= date('d M, H:i', strtotime($b['check_in_date'])) ?>
                                            </div>
                                        <?php else: ?>
                                            <form method="POST" class="mt-2 d-flex gap-1">
                                                <input type="hidden" name="bed_id" value="<?= $b['bed_id'] ?>">
                                                <select name="patient_id" class="form-select form-select-sm" required>
                                                    <option value="">Assign Patient...</option>
                                                    <?php foreach($patients as $p) echo "<option value='{$p['user_id']}'>{$p['full_name']}</option>"; ?>
                                                </select>
                                                <button type="submit" name="check_in" class="btn btn-sm btn-success">Assign</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="col-md-4 border-start">
                            <h6 class="fw-bold mb-3 text-secondary">Quick Add Bed:</h6>
                            <form method="POST" class="input-group input-group-sm mb-3">
                                <input type="hidden" name="room_id" value="<?= $r['room_id'] ?>">
                                <input type="text" name="bed_num" class="form-control" placeholder="Bed Number (B-01)" required>
                                <button type="submit" name="add_bed" class="btn btn-dark"><i class="fas fa-plus"></i></button>
                            </form>
                            <p class="small text-muted">Beds added here will inherit the room's daily price.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>