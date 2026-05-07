<?php
session_start();
require 'db.php';
// (Include similar security and ID fetching as above)
$patient_user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT patient_id FROM Patients WHERE user_id = ?");
$stmt->execute([$patient_user_id]);
$patient = $stmt->fetch();

$query = "SELECT a.*, u.email as doctor_name FROM Appointments a 
          JOIN Doctors d ON a.doctor_id = d.doctor_id 
          JOIN Users u ON d.user_id = u.user_id 
          WHERE a.patient_id = ? ORDER BY app_date DESC";
$stmt = $pdo->prepare($query);
$stmt->execute([$patient['patient_id']]);
$appointments = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Appointments | HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container bg-white p-4 shadow rounded">
        <h4>Your Appointment History</h4>
        <table class="table mt-4">
            <thead>
                <tr>
                    <th>Doctor</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($appointments as $app): ?>
                <tr>
                    <td>Dr. <?php echo $app['doctor_name']; ?></td>
                    <td><?php echo $app['app_date']; ?></td>
                    <td><?php echo $app['app_time']; ?></td>
                    <td>
                        <span class="badge <?php echo ($app['status'] == 'Confirmed') ? 'bg-success' : 'bg-warning'; ?>">
                            <?php echo $app['status']; ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>