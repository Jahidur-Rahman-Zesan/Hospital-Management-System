<?php
session_start();
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['call_ambulance'])) {
    $patient_user_id = $_SESSION['user_id'];
    $location = $_POST['pickup_location'];

    // Get Patient ID
    $stmt = $pdo->prepare("SELECT patient_id FROM Patients WHERE user_id = ?");
    $stmt->execute([$patient_user_id]);
    $p = $stmt->fetch();

    $stmt = $pdo->prepare("INSERT INTO Ambulance_Requests (patient_id, pickup_location, status) VALUES (?, ?, 'Pending')");
    if ($stmt->execute([$p['patient_id'], $location])) {
        $msg = "Ambulance requested! Our team is on the way.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Emergency Ambulance | HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #fff5f5; }
        .emergency-btn { height: 150px; width: 150px; border-radius: 50%; border: 10px solid #feb2b2; font-weight: bold; font-size: 1.2rem; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center vh-100 text-center">
    <div class="card p-5 shadow-lg border-0" style="max-width: 500px; border-radius: 30px;">
        <i class="fas fa-ambulance fa-4x text-danger mb-4"></i>
        <h2 class="fw-bold text-danger">Emergency Pickup</h2>
        <p class="text-muted mb-4">Please enter your exact location below.</p>
        
        <?php if(isset($msg)) echo "<div class='alert alert-danger'>$msg</div>"; ?>

        <form method="POST">
            <textarea name="pickup_location" class="form-control mb-4" rows="3" placeholder="Enter Full Address..." required></textarea>
            <button type="submit" name="call_ambulance" class="btn btn-danger emergency-btn shadow">SOS<br>CALL NOW</button>
        </form>
    </div>
</body>
</html>