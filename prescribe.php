<?php
session_start();
require 'db.php';

// Security Check
if ($_SESSION['role'] != 'doctor') { header("Location: login.php"); exit(); }

$message = "";
$patient_id = $_GET['patient_id'] ?? null;

if (!$patient_id) { die("No patient selected for prescription."); }

// 1. Fetch Medicines for the dropdown
$medicines = $pdo->query("SELECT * FROM Medicines WHERE stock_quantity > 0")->fetchAll();

// 2. Logic to save Prescription
if (isset($_POST['save_prescription'])) {
    $instructions = $_POST['instructions'];
    
    try {
        $pdo->beginTransaction();
        
        // Create the main Prescription record
        $stmt = $pdo->prepare("INSERT INTO Prescriptions (patient_id, doctor_id, date_prescribed, instructions) VALUES (?, ?, CURDATE(), ?)");
        $stmt->execute([$patient_id, $_SESSION['user_id'], $instructions]);
        $presc_id = $pdo->lastInsertId();
        
        // Add specific medicine items
        if (!empty($_POST['meds'])) {
            foreach ($_POST['meds'] as $med_id) {
                $stmt = $pdo->prepare("INSERT INTO Prescription_Items (prescription_id, medicine_id, quantity) VALUES (?, ?, 1)");
                $stmt->execute([$presc_id, $med_id]);
                
                // Reduce stock in Pharmacy
                $pdo->prepare("UPDATE Medicines SET stock_quantity = stock_quantity - 1 WHERE medicine_id = ?")->execute([$med_id]);
            }
        }
        
        $pdo->commit();
        $message = "<div class='alert alert-success'>Prescription saved and sent to Pharmacy!</div>";
    } catch (Exception $e) {
        $pdo->rollBack();
        $message = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Write Prescription | HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
<div class="container" style="max-width: 700px;">
    <div class="card shadow-sm border-0 p-4">
        <h4 class="mb-4 text-primary"><i class="fas fa-pills me-2"></i> New Prescription</h4>
        <?php echo $message; ?>
        
        <form method="POST">
            <div class="mb-4">
                <label class="form-label fw-bold">Select Medicines (Hold Ctrl to select multiple)</label>
                <select name="meds[]" class="form-select" multiple size="5" required>
                    <?php foreach($medicines as $m): ?>
                        <option value="<?php echo $m['medicine_id']; ?>">
                            <?php echo $m['medicine_name']; ?> ($<?php echo $m['price_per_unit']; ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <small class="text-muted">Only medicines currently in stock are shown.</small>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Usage Instructions</label>
                <textarea name="instructions" class="form-control" rows="3" placeholder="e.g. 1 tablet twice a day after meals"></textarea>
            </div>

            <div class="d-flex justify-content-between">
                <a href="doctor_dashboard.php" class="btn btn-outline-secondary">Back</a>
                <button type="submit" name="save_prescription" class="btn btn-primary px-4">Save & Finalize</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>