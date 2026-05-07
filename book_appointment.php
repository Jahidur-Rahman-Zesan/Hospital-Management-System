<?php
session_start();
require 'db.php';
if ($_SESSION['role'] != 'patient') { header("Location: login.php"); exit(); }

$doctors = $pdo->query("SELECT user_id, full_name, shift_start, shift_end FROM Users WHERE role='doctor'")->fetchAll();

// Fetch this patient's existing active appointments for the dropdown
$patient_apps = $pdo->prepare("SELECT a.app_id, a.app_date, a.app_time, u.full_name as doc_name 
                               FROM Appointments a 
                               JOIN Users u ON a.doctor_id = u.user_id 
                               WHERE a.patient_id = ? AND a.status != 'Cancelled'");
$patient_apps->execute([$_SESSION['user_id']]);
$my_appointments = $patient_apps->fetchAll();

$reschedule_id = "";
$existing_app = null;
$success_data = null; // To store details for the receipt view

// --- STEP 1: LOAD EXISTING APPOINTMENT VIA DROPDOWN ---
if (isset($_POST['load_appointment']) && !empty($_POST['reschedule_id'])) {
    $reschedule_id = $_POST['reschedule_id'];
    $stmt = $pdo->prepare("SELECT * FROM Appointments WHERE app_id = ? AND patient_id = ?");
    $stmt->execute([$reschedule_id, $_SESSION['user_id']]);
    $existing_app = $stmt->fetch();
}

// --- STEP 2: PROCESS BOOKING OR RESCHEDULE ---
if (isset($_POST['confirm_booking'])) {
    $target_id = $_POST['target_app_id'];
    $time = $_POST['app_time'];
    $date = $_POST['app_date'];
    $doc_id = $_POST['doctor_id'];

    try {
        if (!empty($target_id)) {
            $stmt = $pdo->prepare("UPDATE Appointments SET requested_time = ?, app_date = ?, reschedule_status = 'Pending' WHERE app_id = ?");
            $stmt->execute([$time, $date, $target_id]);
            $msg = "Reschedule Request Sent!";
            $final_id = $target_id;
        } else {
            $stmt = $pdo->prepare("INSERT INTO Appointments (patient_id, doctor_id, app_date, app_time, status) VALUES (?, ?, ?, ?, 'Pending')");
            $stmt->execute([$_SESSION['user_id'], $doc_id, $date, $time]);
            $final_id = $pdo->lastInsertId();
            $msg = "Appointment Booked Successfully!";
        }

        // Fetch details for the Success View
        $stmt = $pdo->prepare("SELECT a.*, u.full_name as doc_name FROM Appointments a JOIN Users u ON a.doctor_id = u.user_id WHERE a.app_id = ?");
        $stmt->execute([$final_id]);
        $success_data = $stmt->fetch();
        $success_data['msg'] = $msg;

    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Appointment | HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; }
        .card { border-radius: 15px; border: none; }
        .slot-btn { transition: 0.2s; border-radius: 8px; width: 85px; margin-bottom: 5px; }
        .active-slot { background-color: #0d6efd !important; color: white !important; }
        .booked-slot { background-color: #e9ecef !important; color: #adb5bd !important; cursor: not-allowed; border: 1px dashed #dee2e6 !important; }
        .receipt-icon { font-size: 3rem; color: #198754; }
    </style>
</head>
<body class="p-4">
    <div class="container" style="max-width: 700px;">
        
        <?php if ($success_data): ?>
            <div class="card p-5 shadow-sm text-center mb-4 bg-white">
                <i class="fas fa-check-circle receipt-icon mb-3"></i>
                <h2 class="fw-bold text-success"><?= $success_data['msg'] ?></h2>
                <hr>
                <div class="row text-start mt-4">
                    <div class="col-6 mb-2 text-muted">Appointment ID:</div>
                    <div class="col-6 mb-2 fw-bold">#<?= $success_data['app_id'] ?></div>
                    <div class="col-6 mb-2 text-muted">Doctor:</div>
                    <div class="col-6 mb-2 fw-bold"><?= $success_data['doc_name'] ?></div>
                    <div class="col-6 mb-2 text-muted">Date:</div>
                    <div class="col-6 mb-2 fw-bold"><?= date('d M Y', strtotime($success_data['app_date'])) ?></div>
                    <div class="col-6 mb-2 text-muted">Time:</div>
                    <div class="col-6 mb-2 fw-bold"><?= date('h:i A', strtotime($success_data['app_time'])) ?></div>
                </div>
                <div class="mt-4 gap-2 d-flex">
                    <a href="book_appointment.php" class="btn btn-outline-primary w-100">Book Another</a>
                    <a href="patient_dashboard.php" class="btn btn-primary w-100">Go to Dashboard</a>
                </div>
            </div>
        <?php else: ?>

        <div class="card p-4 shadow-sm mb-4 bg-white">
            <h5 class="fw-bold mb-3 text-primary"><i class="fas fa-history me-2"></i>Reschedule an Appointment</h5>
            <form method="POST" class="row g-2">
                <div class="col-8">
                    <select name="reschedule_id" class="form-select">
                        <option value="">-- Select Your Appointment --</option>
                        <?php foreach($my_appointments as $app): ?>
                            <option value="<?= $app['app_id'] ?>" <?= ($reschedule_id == $app['app_id']) ? 'selected' : '' ?>>
                                ID #<?= $app['app_id'] ?> - <?= $app['doc_name'] ?> (<?= $app['app_date'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-4">
                    <button type="submit" name="load_appointment" class="btn btn-dark w-100 shadow-sm">Load Info</button>
                </div>
            </form>
        </div>

        <div class="card p-4 shadow-sm">
            <h3 class="fw-bold mb-4">
                <?= $existing_app ? '<span class="text-warning">Rescheduling #'.$reschedule_id.'</span>' : 'New Appointment' ?>
            </h3>
            
            <form method="POST">
                <input type="hidden" name="target_app_id" value="<?= $existing_app ? $existing_app['app_id'] : '' ?>">

                <div class="mb-3">
                    <label class="fw-bold mb-1">Select Doctor</label>
                    <select name="doctor_id" id="doctor_select" class="form-select p-2" onchange="generateSlots()" required <?= $existing_app ? 'disabled' : '' ?>>
                        <option value="">-- Choose Doctor --</option>
                        <?php foreach($doctors as $d): ?>
                            <option value="<?= $d['user_id'] ?>" 
                                    data-start="<?= $d['shift_start'] ?>" 
                                    data-end="<?= $d['shift_end'] ?>"
                                    <?= ($existing_app && $existing_app['doctor_id'] == $d['user_id']) ? 'selected' : '' ?>>
                                <?= $d['full_name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if($existing_app): ?><input type="hidden" name="doctor_id" value="<?= $existing_app['doctor_id'] ?>"><?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="fw-bold mb-1">Appointment Date</label>
                    <input type="date" name="app_date" id="app_date" class="form-control p-2" min="<?= date('Y-m-d') ?>" 
                           value="<?= $existing_app ? $existing_app['app_date'] : date('Y-m-d') ?>" onchange="generateSlots()" required>
                </div>

                <div class="mb-4">
                    <label class="fw-bold mb-1">Available 15-Min Slots</label>
                    <div id="slot_container" class="d-flex flex-wrap gap-2 p-3 border rounded bg-light" style="min-height: 100px;">
                        <small class="text-muted">Select doctor & date to view slots...</small>
                    </div>
                    <input type="hidden" name="app_time" id="selected_time" required>
                </div>

                <button type="submit" name="confirm_booking" class="btn <?= $existing_app ? 'btn-warning' : 'btn-primary' ?> w-100 p-3 fw-bold shadow-sm rounded-pill">
                    <?= $existing_app ? 'Submit Reschedule Request' : 'Confirm Appointment' ?>
                </button>
            </form>
        </div>
        <?php endif; ?>
    </div>

    <script>
    async function generateSlots() {
        const select = document.getElementById('doctor_select');
        const dateInput = document.getElementById('app_date');
        const container = document.getElementById('slot_container');
        const option = select.options[select.selectedIndex];
        
        if(!option.value || !dateInput.value) return;

        container.innerHTML = "<div class='text-muted small'>Checking availability...</div>";

        try {
            const response = await fetch(`get_booked_slots.php?doctor_id=${option.value}&date=${dateInput.value}`);
            const bookedSlots = await response.json();

            let start = option.getAttribute('data-start');
            let end = option.getAttribute('data-end');
            container.innerHTML = "";
            
            let startTime = new Date("1970-01-01 " + start);
            let endTime = new Date("1970-01-01 " + end);

            while (startTime < endTime) {
                let timeStr = startTime.toTimeString().substring(0, 5);
                let btn = document.createElement("button");
                btn.type = "button";
                
                if (bookedSlots.includes(timeStr)) {
                    btn.className = "btn booked-slot btn-sm";
                    btn.innerText = timeStr;
                    btn.disabled = true;
                } else {
                    btn.className = "btn btn-outline-primary btn-sm slot-btn";
                    btn.innerText = timeStr;
                    btn.onclick = function() {
                        document.querySelectorAll('.slot-btn').forEach(b => b.classList.remove('active-slot'));
                        this.classList.add('active-slot');
                        document.getElementById('selected_time').value = timeStr;
                    };
                }
                container.appendChild(btn);
                startTime.setMinutes(startTime.getMinutes() + 15);
            }
        } catch (e) {
            container.innerHTML = "<small class='text-danger'>Error loading slots.</small>";
        }
    }

    window.onload = function() {
        if(document.getElementById('doctor_select').value) {
            generateSlots();
        }
    };
    </script>
</body>
</html>