<?php
require_once 'includes/header.php';

$id = intval($_GET['id']);
$error = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_name = trim($_POST['product_name']);
    $product_price = floatval($_POST['product_price']);
    $stock_qty = intval($_POST['stock_qty']);
    $category_id = intval($_POST['category_id']);
    $supplier_id = intval($_POST['supplier_id']);

    if (empty($product_name)) {
        $error = "Product name is required, it can not be empty.";
    } else if ($product_price <= 0) {
        $error = "Product price must be a positive number.";
    } else if ($stock_qty < 0) {
        $error = "Stock quantity cannot be negative.";
    } else if ($category_id <= 0 || $supplier_id <= 0) {
        $error = "Please select valid category and supplier.";
    } else {
        $stmt = $conn->prepare("UPDATE products SET name=?, category_id=?, supplier_id=?, price=?, stock_qty=? WHERE product_id=?");
        $stmt->bind_param("siidii", $product_name, $category_id, $supplier_id, $product_price, $stock_qty, $id);

        if ($stmt->execute()) {
            header("Location: products.php?msg=Product+updated+successfully");
            exit();
        } else {
            $error = "Error updating product.";
        }
        $stmt->close();
    }
}

$stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    echo "<div class='container'><div class='alert alert-error'>Product not found.</div></div>";
    require_once 'includes/footer.php';
    exit();
}
?>

<div style="max-width: 600px; margin: 0 auto;">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Edit Product</h2>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="product_name" class="form-label">Product Name</label>
                <input type="text" id="product_name" name="product_name" class="form-control" 
                       value="<?= htmlspecialchars($row['name']) ?>" required>
            </div>

            <div class="form-group">
                <label for="product_price" class="form-label">Product Price</label>
                <input type="number" step="0.01" id="product_price" name="product_price" class="form-control" 
                       value="<?= htmlspecialchars($row['price']) ?>" required>
            </div>

            <div class="form-group">
                <label for="stock_qty" class="form-label">Stock Quantity</label>
                <input type="number" id="stock_qty" name="stock_qty" class="form-control" 
                       value="<?= htmlspecialchars($row['stock_qty']) ?>" required>
            </div>

            <div class="form-group">
                <label for="category_id" class="form-label">Category</label>
                <select id="category_id" name="category_id" class="form-control" required>
                    <?php
                    $categories = $conn->query("SELECT * FROM categories");
                    while ($c = $categories->fetch_assoc()) {
                        $selected = ($c['category_id'] == $row['category_id']) ? 'selected' : '';
                        echo "<option value='{$c['category_id']}' $selected>" . htmlspecialchars($c['category_name']) . "</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="supplier_id" class="form-label">Supplier</label>
                <select id="supplier_id" name="supplier_id" class="form-control" required>
                    <?php
                    $suppliers = $conn->query("SELECT * FROM suppliers");
                    while ($supplier = $suppliers->fetch_assoc()) {
                        $selected = ($supplier['supplier_id'] == $row['supplier_id']) ? 'selected' : '';
                        echo "<option value='{$supplier['supplier_id']}' $selected>" . htmlspecialchars($supplier['supplier_name']) . "</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Update Product</button>
                <a href="products.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>