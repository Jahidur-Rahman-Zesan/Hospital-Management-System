<?php
session_start();
require 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'patient') {
    header("Location: login.php");
    exit();
}

$patient_user_id = $_SESSION['user_id'];
$message = "";

// Get Patient ID
$stmt = $pdo->prepare("SELECT patient_id FROM Patients WHERE user_id = ?");
$stmt->execute([$patient_user_id]);
$patient = $stmt->fetch();
$patient_id = $patient['patient_id'];

// --- LAB BOOKING LOGIC ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['book_test'])) {
    $test_id = $_POST['test_catalog_id'];
    $booking_date = $_POST['scheduled_date'];
    $booking_time = $_POST['scheduled_time'];

    $stmt = $pdo->prepare("INSERT INTO Lab_Bookings (patient_id, test_catalog_id, scheduled_date, scheduled_time, report_status) VALUES (?, ?, ?, ?, 'Pending')");
    
    if ($stmt->execute([$patient_id, $test_id, $booking_date, $booking_time])) {
        $message = "<div class='alert alert-success animate__animated animate__fadeIn'>Lab test scheduled successfully! Please arrive 10 mins early.</div>";
    }
}

// Fetch available tests from catalog
$tests = $pdo->query("SELECT * FROM Lab_Tests_Catalog")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Book Lab Test | HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; font-family: 'Poppins', sans-serif; }
        .test-card { border: none; border-radius: 15px; transition: 0.3s; cursor: pointer; border: 2px solid transparent; }
        .test-card:hover { border-color: #007bff; transform: translateY(-5px); }
        .price-tag { font-size: 1.25rem; font-weight: bold; color: #28a745; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row">
        <div class="col-md-4">
            <div class="card p-4 shadow-sm sticky-top" style="top: 20px; border-radius: 20px;">
                <h4 class="fw-bold mb-4 text-primary"><i class="fas fa-microscope me-2"></i>Schedule Test</h4>
                <?php echo $message; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Select Test</label>
                        <select name="test_catalog_id" class="form-select" required>
                            <option value="">Choose a test...</option>
                            <?php foreach($tests as $t): ?>
                                <option value="<?php echo $t['test_catalog_id']; ?>">
                                    <?php echo $t['test_name']; ?> - $<?php echo $t['price']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Date</label>
                        <input type="date" name="scheduled_date" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold">Time Slot</label>
                        <select name="scheduled_time" class="form-select" required>
                            <option value="08:00:00">08:00 AM</option>
                            <option value="10:00:00">10:00 AM</option>
                            <option value="12:00:00">12:00 PM</option>
                            <option value="14:00:00">02:00 PM</option>
                        </select>
                    </div>
                    <button type="submit" name="book_test" class="btn btn-primary w-100 rounded-pill py-2">Confirm Booking</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <h3 class="fw-bold mb-4">Available Laboratory Tests</h3>
            <div class="row g-3">
                <?php foreach($tests as $t): ?>
                <div class="col-md-6">
                    <div class="card test-card shadow-sm p-4 h-100">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="fw-bold mb-1"><?php echo $t['test_name']; ?></h5>
                                <p class="text-muted small"><?php echo $t['test_description']; ?></p>
                            </div>
                            <span class="price-tag">$<?php echo $t['price']; ?></span>
                        </div>
                        <div class="mt-auto">
                            <span class="badge bg-light text-dark border"><i class="fas fa-clock me-1 text-primary"></i> 24h Result</span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>