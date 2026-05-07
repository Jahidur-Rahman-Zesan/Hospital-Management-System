<?php
session_start();
require 'db.php';
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM Users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Check if user exists and password matches plain text
    if ($user && $password == $user['password']) {
        
        // 1. SET THE SESSION (The "VIP Pass")
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['role'] = strtolower($user['role']); // Force lowercase to avoid errors
        $_SESSION['email'] = $user['email'];
        
        // 2. REDIRECT BASED ON ROLE
        if ($_SESSION['role'] == 'admin') {
            header("Location: admin_dashboard.php");
            exit();
        } elseif ($_SESSION['role'] == 'doctor') {
            header("Location: doctor_dashboard.php");
            exit();
        } elseif ($_SESSION['role'] == 'nurse') {
            header("Location: nurse_dashboard.php");
            exit();
        } elseif ($_SESSION['role'] == 'patient') {
            header("Location: patient_dashboard.php");
            exit();
        } else {
            // This runs if the role in DB is spelled wrong (e.g., 'Receptionist')
            die("Login success, but your role '" . $user['role'] . "' doesn't have a dashboard page yet.");
        }
    } else {
        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login | HMS Professional</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(rgba(0,123,255,0.7), rgba(0,210,255,0.7)), url('https://images.unsplash.com/photo-1519494026892-80bbd2d670db?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'); background-size: cover; height: 100vh; display: flex; align-items: center; font-family: 'Poppins', sans-serif; }
        .login-box { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border-radius: 20px; padding: 40px; box-shadow: 0 15px 35px rgba(0,0,0,0.2); width: 100%; max-width: 400px; margin: auto; }
        .btn-primary { background: #007bff; border: none; border-radius: 10px; padding: 12px; font-weight: 600; }
    </style>
</head>
<body>
<div class="login-box animate__animated animate__fadeInDown">
    <div class="text-center mb-4">
        <i class="fas fa-heartbeat fa-3x text-primary mb-2"></i>
        <h3 class="fw-bold">Welcome Back</h3>
        <p class="text-muted small">Access your medical portal</p>
    </div>
    <?php if($error) echo "<div class='alert alert-danger small py-2'>$error</div>"; ?>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label small fw-bold">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="name@hospital.com" required>
        </div>
        <div class="mb-4">
            <label class="form-label small fw-bold">Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn btn-primary w-100 shadow-sm">Sign In</button>
    </form>
    <div class="text-center mt-4">
        <span class="small text-muted">New Patient? <a href="register.php" class="text-decoration-none">Create Account</a></span>
    </div>
</div>
</body>
</html>