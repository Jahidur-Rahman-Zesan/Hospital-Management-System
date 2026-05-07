<?php
session_start();
require 'db.php';
if ($_SESSION['role'] != 'patient') { header("Location: login.php"); exit(); }

$message = "";
$tests = $pdo->query("SELECT * FROM Lab_Tests")->fetchAll();

if (isset($_POST['book_lab'])) {
    $patient_id = $_SESSION['user_id'];
    $test_id = $_POST['test_id'];
    $date = $_POST['booking_date'];
    $time = $_POST['booking_time'];

    // Get price for the invoice
    $st = $pdo->prepare("SELECT price FROM Lab_Tests WHERE test_id = ?");
    $st->execute([$test_id]);
    $price = $st->fetchColumn();

    // Check if slot is taken
    $check = $pdo->prepare("SELECT * FROM Lab_Bookings WHERE booking_date = ? AND app_time = ? AND test_id = ?");
    $check->execute([$date, $time, $test_id]);

    if ($check->rowCount() > 0) {
        $message = "<div class='alert alert-danger'>This slot is already booked! Please choose another time.</div>";
    } else {
        $stmt = $pdo->prepare("INSERT INTO Lab_Bookings (patient_id, test_id, booking_date, app_time, total_fee) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$patient_id, $test_id, $date, $time, $price]);
        $message = "<div class='alert alert-success shadow-sm'><i class='fas fa-check-circle me-2'></i>Lab Test Booked! Total: $$price</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab Booking | HMS Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; font-family: 'Poppins', sans-serif; }
        .test-card { border-radius: 15px; border: none; transition: 0.3s; }
        .test-card:hover { background: #e3f2fd; }
        .slot-btn { width: 80px; font-size: 0.8rem; border-radius: 8px; }
        .sidebar-price { background: white; border-radius: 20px; padding: 25px; height: fit-content; }
    </style>
</head>
<body class="py-5">
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2 class="fw-bold text-dark"><i class="fas fa-flask text-primary me-2"></i>Lab Diagnostic Center</h2>
        <a href="patient_dashboard.php" class="btn btn-outline-secondary rounded-pill">Back to Dashboard</a>
    </div>

    <?= $message ?>

    <div class="row g-4">
        <div class="col-md-5">
            <div class="sidebar-price shadow-sm">
                <h5 class="fw-bold mb-4">Available Tests & Pricing</h5>
                <?php foreach($tests as $t): ?>
                <div class="d-flex justify-content-between align-items-center border-bottom py-3">
                    <div>
                        <h6 class="mb-0 fw-bold"><?= $t['test_name'] ?></h6>
                        <small class="text-muted"><?= $t['description'] ?></small>
                    </div>
                    <span class="badge bg-primary rounded-pill p-2 px-3">$<?= $t['price'] ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card p-4 border-0 shadow-sm rounded-4">
                <h5 class="fw-bold mb-4">Schedule Your Test</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Select Test Type</label>
                        <select name="test_id" class="form-select p-3" required>
                            <option value="">-- Choose a Test --</option>
                            <?php foreach($tests as $t): ?>
                                <option value="<?= $t['test_id'] ?>"><?= $t['test_name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Booking Date</label>
                        <input type="date" name="booking_date" class="form-control p-3" min="<?= date('Y-m-d') ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted">Select 10-Min Slot (08:00 AM - 04:00 PM)</label>
                        <div id="slot-container" class="d-flex flex-wrap gap-2">
                            </div>
                        <input type="hidden" name="booking_time" id="selected_time" required>
                    </div>

                    <button type="submit" name="book_lab" class="btn btn-primary w-100 p-3 shadow rounded-3">Confirm Lab Booking</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Generate 10-minute slots dynamically
    const container = document.getElementById('slot-container');
    const startTime = new Date();
    startTime.setHours(8, 0, 0); // 8:00 AM
    const endTime = new Date();
    endTime.setHours(16, 0, 0); // 4:00 PM

    while (startTime < endTime) {
        let timeStr = startTime.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: false });
        let btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'btn btn-outline-primary btn-sm slot-btn';
        btn.innerText = timeStr;
        btn.onclick = function() {
            document.querySelectorAll('.slot-btn').forEach(b => b.classList.replace('btn-primary', 'btn-outline-primary'));
            this.classList.replace('btn-outline-primary', 'btn-primary');
            document.getElementById('selected_time').value = timeStr;
        };
        container.appendChild(btn);
        startTime.setMinutes(startTime.getMinutes() + 10);
    }
</script>
</body>
</html>