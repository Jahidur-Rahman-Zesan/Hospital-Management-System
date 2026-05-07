<?php
session_start();
require 'db.php';
if ($_SESSION['role'] != 'patient') { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Patient Portal | HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; font-family: 'Poppins', sans-serif; }
        .service-card { border: none; border-radius: 15px; transition: 0.3s; text-align: center; padding: 30px; background: white; height: 100%; }
        .service-card:hover { transform: translateY(-10px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); border-bottom: 4px solid #0d6efd; }
        .icon-box { width: 70px; height: 70px; line-height: 70px; background: #e7f1ff; color: #0d6efd; border-radius: 50%; margin: 0 auto 20px; font-size: 30px; }
        a { text-decoration: none; color: inherit; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold">Welcome, Patient</h2>
                <p class="text-muted">Manage your health and bookings easily.</p>
            </div>
            <div class="dropdown">
                <button class="btn btn-white shadow-sm dropdown-toggle rounded-pill px-4" data-bs-toggle="dropdown">Account</button>
                <ul class="dropdown-menu shadow border-0">
                    <li><a class="dropdown-item" href="edit_profile.php">Settings</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <a href="book_appointment.php"><div class="service-card shadow-sm">
                    <div class="icon-box"><i class="fas fa-calendar-check"></i></div>
                    <h5 class="fw-bold">Doctor Appointment</h5>
                    <p class="small text-muted">Book 15-min slots with specialists.</p>
                </div></a>
            </div>
            <div class="col-md-4">
                <a href="medical_history.php"><div class="service-card shadow-sm">
                    <div class="icon-box" style="background: #fff4e5; color: #ff9800;"><i class="fas fa-file-medical"></i></div>
                    <h5 class="fw-bold">Medical History</h5>
                    <p class="small text-muted">View your past visits and reports.</p>
                </div></a>
            </div>
            <div class="col-md-4">
                <a href="lab_booking.php"><div class="service-card shadow-sm">
                    <div class="icon-box" style="background: #e8f5e9; color: #4caf50;"><i class="fas fa-flask"></i></div>
                    <h5 class="fw-bold">Lab Booking</h5>
                    <p class="small text-muted">Schedule blood tests and X-rays.</p>
                </div></a>
            </div>
            <div class="col-md-4">
                <a href="ambulance.php"><div class="service-card shadow-sm">
                    <div class="icon-box" style="background: #ffebee; color: #f44336;"><i class="fas fa-ambulance"></i></div>
                    <h5 class="fw-bold">Ambulance</h5>
                    <p class="small text-muted">Emergency transport request.</p>
                </div></a>
            </div>
            <div class="col-md-4">
                <a href="patient_invoices.php"><div class="service-card shadow-sm">
                    <div class="icon-box" style="background: #f3e5f5; color: #9c27b0;"><i class="fas fa-file-invoice-dollar"></i></div>
                    <h5 class="fw-bold">Invoice Section</h5>
                    <p class="small text-muted">Pay for completed appointments.</p>
                </div></a>
            </div>
            <div class="col-md-4">
                <a href="view_prescriptions.php"><div class="service-card shadow-sm">
                    <div class="icon-box" style="background: #e0f2f1; color: #009688;"><i class="fas fa-prescription"></i></div>
                    <h5 class="fw-bold">Prescription</h5>
                    <p class="small text-muted">Download doctor's advice.</p>
                </div></a>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>