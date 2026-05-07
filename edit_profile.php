<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

// LOGIC: If an ID is in the URL, edit that user. Otherwise, edit the logged-in user.
$target_user_id = isset($_GET['id']) ? $_GET['id'] : $_SESSION['user_id'];
$message = "";

// Security: Only admins can edit OTHER people. 
if ($target_user_id != $_SESSION['user_id'] && $_SESSION['role'] != 'admin') {
    die("Access Denied.");
}

// 1. Fetch data for the target user
$stmt = $pdo->prepare("SELECT * FROM Users WHERE user_id = ?");
$stmt->execute([$target_user_id]);
$user = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $full_name = $_POST['full_name'];
    $phone = $_POST['phone'];

    $update = $pdo->prepare("UPDATE Users SET email = ?, password = ?, full_name = ?, phone = ? WHERE user_id = ?");
    if ($update->execute([$email, $password, $full_name, $phone, $target_user_id])) {
        $message = "<div class='alert alert-success'>Information updated successfully!</div>";
        // Refresh local variable to show new data in form
        $user['email'] = $email; $user['password'] = $password; $user['full_name'] = $full_name; $user['phone'] = $phone;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit User | HMS Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; }
        .card { border-radius: 15px; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    </style>
</head>
<body class="py-5">
<div class="container" style="max-width: 600px;">
    <div class="card p-4">
        <h3 class="fw-bold mb-4 text-primary"><i class="fas fa-user-edit me-2"></i>Edit Profile</h3>
        <?= $message ?>
        <form method="POST">
            <div class="mb-3"><label class="form-label fw-bold">Full Name</label><input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($user['full_name'] ?? '') ?>" required></div>
            <div class="mb-3"><label class="form-label fw-bold">Email Address</label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required></div>
            <div class="mb-3"><label class="form-label fw-bold">Phone</label><input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>"></div>
            <div class="mb-4"><label class="form-label fw-bold">Password</label><input type="text" name="password" class="form-control" value="<?= htmlspecialchars($user['password']) ?>" required></div>
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary shadow">Save Changes</button>
                <button type="button" onclick="history.back()" class="btn btn-light border">Go Back</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>