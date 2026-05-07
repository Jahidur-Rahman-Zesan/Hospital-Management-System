<?php
require 'db.php';
$doctor_id = $_GET['doctor_id'] ?? 0;
$date = $_GET['date'] ?? '';

// We fetch both confirmed app_time AND requested_time for reschedules
$stmt = $pdo->prepare("SELECT app_time FROM Appointments WHERE doctor_id = ? AND app_date = ? AND status != 'Cancelled'");
$stmt->execute([$doctor_id, $date]);
$booked = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Format times to HH:MM to match JS output
$formatted_booked = array_map(function($time) {
    return substr($time, 0, 5);
}, $booked);

header('Content-Type: application/json');
echo json_encode($formatted_booked);