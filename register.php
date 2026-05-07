<?php
session_start();
require 'db.php';
$message = "";

// Only run this code IF the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $full_name = $_POST['full_name'];
    $phone = $_POST['phone'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];

    try {
        $pdo->beginTransaction();

        $stmt1 = $pdo->prepare("INSERT INTO Users (email, password, role, full_name, phone) VALUES (?, ?, 'patient', ?, ?)");
        $stmt1->execute([$email, $password, $full_name, $phone]);
        
        $user_id = $pdo->lastInsertId();

        $stmt2 = $pdo->prepare("INSERT INTO Patients (user_id, full_name, dob, gender, phone, address) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt2->execute([$user_id, $full_name, $dob, $gender, $phone, $address]);

        $pdo->commit();
        $message = "<div class='alert alert-success'>Registration successful! <a href='login.php'>Login here</a></div>";
    } catch (Exception $e) {
        $pdo->rollBack();
        $message = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Registration | HMS Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(to right, #ece9e6, #ffffff); font-family: 'Segoe UI', sans-serif; }
        .reg-container { max-width: 800px; margin: 50px auto; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); overflow: hidden; }
        .side-banner { background: #0d6efd; color: white; padding: 40px; display: flex; flex-direction: column; justify-content: center; }
        .form-section { padding: 40px; background: white; }
        .form-control { border-radius: 8px; padding: 10px; border: 1px solid #ddd; }
        .btn-register { background: #0d6efd; border: none; padding: 12px; border-radius: 8px; font-weight: bold; transition: 0.3s; }
        .btn-register:hover { background: #0a58ca; transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="container reg-container">
    <div class="card">
        <div class="row g-0">
            <div class="col-md-4 side-banner d-none d-md-flex text-center">
                <i class="fas fa-hospital-user fa-4x mb-4"></i>
                <h3>Join Us</h3>
                <p>Create your patient profile to book appointments and access medical records 24/7.</p>
            </div>
            <div class="col-md-8 form-section">
                <h2 class="fw-bold mb-4">Register Account</h2>
                <?= $message ?>
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">Full Name</label>
                            <input type="text" name="full_name" class="form-control" placeholder="John Doe" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">Phone Number</label>
                            <input type="text" name="phone" class="form-control" placeholder="+1 234..." required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">Date of Birth</label>
                            <input type="date" name="dob" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">Residential Address</label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Street, City, Zip"></textarea>
                    </div>

                    <button type="submit" name="register" class="btn btn-primary btn-register w-100 shadow">Create My Account</button>
                </form>
                <div class="text-center mt-3">
                    <span class="small text-muted">Already have an account? <a href="login.php" class="text-decoration-none">Login</a></span>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>