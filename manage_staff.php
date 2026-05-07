<?php
session_start();
require 'db.php';
if ($_SESSION['role'] != 'admin') { header("Location: login.php"); exit(); }

// ADD LOGIC
if (isset($_POST['add_staff'])) {
    $stmt = $pdo->prepare("INSERT INTO Users (email, password, full_name, phone, role) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$_POST['email'], $_POST['password'], $_POST['full_name'], $_POST['phone'], $_POST['role']]);
    header("Location: manage_staff.php?msg=added");
}

// DELETE LOGIC
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM Users WHERE user_id = ?")->execute([$_GET['delete']]);
    header("Location: manage_staff.php");
}

$staff = $pdo->query("SELECT * FROM Users WHERE role IN ('doctor', 'nurse')")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Staff Control | HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
    <div class="d-flex justify-content-between mb-4">
        <h2 class="fw-bold text-dark">Medical Staff Management</h2>
        <a href="admin_dashboard.php" class="btn btn-outline-secondary px-4 rounded-pill">Back to Dashboard</a>
    </div>

    <div class="card p-4 border-0 shadow-sm mb-4">
        <h5 class="fw-bold mb-3"><i class="fas fa-plus-circle text-success me-2"></i>Add New Staff</h5>
        <form method="POST" class="row g-3">
            <div class="col-md-3"><input type="text" name="full_name" class="form-control" placeholder="Full Name" required></div>
            <div class="col-md-3"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
            <div class="col-md-2"><input type="text" name="password" class="form-control" placeholder="Password" required></div>
            <div class="col-md-2"><input type="text" name="phone" class="form-control" placeholder="Phone"></div>
            <div class="col-md-2">
                <select name="role" class="form-select">
                    <option value="doctor">Doctor</option>
                    <option value="nurse">Nurse</option>
                </select>
            </div>
            <div class="col-12"><button type="submit" name="add_staff" class="btn btn-success px-5 shadow-sm">Add Staff Member</button></div>
        </form>
    </div>

    <div class="card border-0 shadow-sm overflow-hidden">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr><th>Name</th><th>Role</th><th>Email</th><th>Phone</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach($staff as $s): ?>
                <tr>
                    <td><?= htmlspecialchars($s['full_name']) ?></td>
                    <td><span class="badge bg-primary"><?= strtoupper($s['role']) ?></span></td>
                    <td><?= $s['email'] ?></td>
                    <td><?= $s['phone'] ?></td>
                    <td>
                        <a href="edit_profile.php?id=<?= $s['user_id'] ?>" class="btn btn-sm btn-info text-white"><i class="fas fa-edit"></i></a>
                        <a href="?delete=<?= $s['user_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete user?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>