<?php
require_once 'includes/header.php';

$id = intval($_GET['id'] ?? $_POST['id'] ?? 0);

if ($id <= 0) {
    echo "<p style='color:red;'>Invalid product.</p>";
    require_once 'includes/footer.php';
    exit();
}

// Handle the actual deletion (only ever on POST, only after user confirms)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['confirm_delete'])) {
    $stmt = $conn->prepare("DELETE FROM products WHERE product_id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $stmt->close();
        $_SESSION['success_message'] = "Product deleted successfully.";
        header("Location: products.php");
        exit();
    } else {
        $error = "Error deleting product.";
        $stmt->close();
    }
}

// GET (or a failed delete attempt): show the confirmation screen
$stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    echo "<p style='color:red;'>Product not found.</p>";
    require_once 'includes/footer.php';
    exit();
}
?>

<h1>Delete Product</h1>

<?php if (isset($error)): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<div class="card">
    <p>Are you sure you want to delete this product? This action cannot be undone.</p>
    <ul>
        <li><strong>Name:</strong> <?= htmlspecialchars($row['name']) ?></li>
        <li><strong>Price:</strong> TSh <?= number_format($row['price'], 2) ?></li>
        <li><strong>Stock:</strong> <?= htmlspecialchars($row['stock_qty']) ?></li>
    </ul>

    <form method="POST">
        <input type="hidden" name="id" value="<?= intval($row['product_id']) ?>">
        <input type="hidden" name="confirm_delete" value="1">
        <button type="submit" class="btn btn-danger">Yes, Delete It</button>
        <a href="products.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>