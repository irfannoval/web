<?php
include 'includes/config.php';

$total_hpp = 0;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $raw_materials = $_POST['raw_materials'];
    $labor_cost = $_POST['labor_cost'];
    $overhead = $_POST['overhead'];
    $total_hpp = $raw_materials + $labor_cost + $overhead;

    // Assuming user is logged in, but for simplicity, use a dummy user_id
    $user_id = 1; // Replace with actual user session

    $stmt = $pdo->prepare("INSERT INTO hpp_calculations (user_id, raw_materials, labor_cost, overhead, total_hpp) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $raw_materials, $labor_cost, $overhead, $total_hpp]);
}
?>

<?php include 'includes/header.php'; ?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2>HPP Calculator</h2>
            <form method="POST">
                <div class="mb-3">
                    <label for="raw_materials" class="form-label">Raw Materials Cost</label>
                    <input type="number" step="0.01" class="form-control" id="raw_materials" name="raw_materials" required>
                </div>
                <div class="mb-3">
                    <label for="labor_cost" class="form-label">Labor Cost</label>
                    <input type="number" step="0.01" class="form-control" id="labor_cost" name="labor_cost" required>
                </div>
                <div class="mb-3">
                    <label for="overhead" class="form-label">Overhead Cost</label>
                    <input type="number" step="0.01" class="form-control" id="overhead" name="overhead" required>
                </div>
                <button type="submit" class="btn btn-success">Calculate HPP</button>
            </form>
            <?php if ($total_hpp > 0): ?>
                <div class="mt-3 alert alert-info">
                    <strong>Total HPP: </strong><?php echo number_format($total_hpp, 2); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
