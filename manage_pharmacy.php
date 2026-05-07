<?php
session_start();
require 'db.php';
if ($_SESSION['role'] != 'admin') { header("Location: login.php"); exit(); }

if(isset($_POST['add_med'])) {
    $name = $_POST['med_name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $stmt = $pdo->prepare("INSERT INTO Medicines (medicine_name, price_per_unit, stock_quantity) VALUES (?, ?, ?)");
    $stmt->execute([$name, $price, $stock]);
}

$medicines = $pdo->query("SELECT * FROM Medicines")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pharmacy Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
    <h3>Pharmacy Stock</h3>
    <form method="POST" class="row g-2 mb-4">
        <div class="col-md-4"><input type="text" name="med_name" class="form-control" placeholder="Medicine Name"></div>
        <div class="col-md-3"><input type="number" step="0.01" name="price" class="form-control" placeholder="Price"></div>
        <div class="col-md-3"><input type="number" name="stock" class="form-control" placeholder="Stock"></div>
        <div class="col-md-2"><button type="submit" name="add_med" class="btn btn-dark w-100">Add</button></div>
    </form>
    <table class="table table-striped shadow-sm bg-white">
        <thead><tr><th>Name</th><th>Price</th><th>Stock</th></tr></thead>
        <tbody>
            <?php foreach($medicines as $m): ?>
            <tr>
                <td><?php echo $m['medicine_name']; ?></td>
                <td>$<?php echo $m['price_per_unit']; ?></td>
                <td><?php echo $m['stock_quantity']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>