<?php
session_start();
require 'db.php';
if ($_SESSION['role'] != 'admin') { header("Location: login.php"); exit(); }

// DISCHARGE LOGIC
if (isset($_POST['discharge_patient'])) {
    $bed_id = $_POST['bed_id'];
    $patient_id = $_POST['patient_id'];
    $discount = $_POST['discount'] ?? 0;

    // 1. Get Room Price and Stay Duration
    $stmt = $pdo->prepare("SELECT b.check_in_date, r.price_per_day 
                           FROM Beds b 
                           JOIN Rooms r ON b.room_id = r.room_id 
                           WHERE b.bed_id = ?");
    $stmt->execute([$bed_id]);
    $data = $stmt->fetch();

    $check_in = new DateTime($data['check_in_date']);
    $today = new DateTime();
    $days = $check_in->diff($today)->days;
    if ($days == 0) $days = 1; // Minimum 1 day charge

    $room_total = $days * $data['price_per_day'];
    $final_total = $room_total - $discount;

    // 2. Insert into Invoices Table
    $stmt = $pdo->prepare("INSERT INTO Invoices (patient_id, total_amount, room_charges, discount_amount, status) VALUES (?, ?, ?, ?, 'Paid')");
    $stmt->execute([$patient_id, $final_total, $room_total, $discount]);

    // 3. Reset Bed to Available
    $pdo->prepare("UPDATE Beds SET is_occupied = 0, current_patient_id = NULL, check_in_date = NULL WHERE bed_id = ?")->execute([$bed_id]);

    header("Location: manage_billing.php?msg=discharged");
}

// Fetch currently admitted patients
$admitted = $pdo->query("SELECT b.*, p.full_name, r.room_number, r.price_per_day 
                         FROM Beds b 
                         JOIN Patients p ON b.current_patient_id = p.user_id 
                         JOIN Rooms r ON b.room_id = r.room_id 
                         WHERE b.is_occupied = 1")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Billing & Discharge | HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .sidebar { height: 100vh; background: #212529; color: white; position: fixed; width: 250px; }
        .main { margin-left: 250px; padding: 30px; }
        .billing-card { border: none; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
    <div class="sidebar d-flex flex-column p-3">
        <h4 class="text-center fw-bold py-3 text-primary">HMS ADMIN</h4>
        <hr>
        <ul class="nav nav-pills flex-column mb-auto">
            <li><a href="admin_dashboard.php" class="nav-link text-white"><i class="fas fa-home me-2"></i> Dashboard</a></li>
            <li><a href="manage_rooms.php" class="nav-link text-white"><i class="fas fa-bed me-2"></i> Ward Management</a></li>
            <li><a href="manage_billing.php" class="nav-link active"><i class="fas fa-file-invoice-dollar me-2"></i> Billing</a></li>
        </ul>
    </div>

    <div class="main">
        <h2 class="fw-bold mb-4">Final Billing & Discharge</h2>

        <div class="row">
            <?php foreach($admitted as $row): ?>
            <div class="col-md-6 mb-4">
                <div class="card billing-card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0"><?= htmlspecialchars($row['full_name']) ?></h5>
                        <span class="badge bg-primary">Room <?= $row['room_number'] ?> / Bed <?= $row['bed_number'] ?></span>
                    </div>
                    
                    <div class="bg-light p-3 rounded-3 mb-3 small">
                        <div class="d-flex justify-content-between">
                            <span>Check-in Date:</span>
                            <strong><?= date('d M Y', strtotime($row['check_in_date'])) ?></strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Room Rate:</span>
                            <strong>$<?= $row['price_per_day'] ?> / Day</strong>
                        </div>
                    </div>

                    <form method="POST">
                        <input type="hidden" name="bed_id" value="<?= $row['bed_id'] ?>">
                        <input type="hidden" name="patient_id" value="<?= $row['current_patient_id'] ?>">
                        
                        <div class="mb-3">
                            <label class="small fw-bold">Admin Discount ($)</label>
                            <input type="number" name="discount" class="form-control" placeholder="Enter amount to deduct">
                        </div>
                        
                        <button type="submit" name="discharge_patient" class="btn btn-danger w-100 rounded-pill shadow-sm">
                            <i class="fas fa-sign-out-alt me-1"></i> Confirm Discharge & Generate Bill
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>

            <?php if(empty($admitted)): ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-bed fa-3x text-light mb-3"></i>
                <h4 class="text-muted">No patients currently admitted.</h4>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>