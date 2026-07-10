<?php
require_once 'includes/header.php';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_name = trim($_POST['product_name']);
    $product_price = floatval($_POST['product_price']);
    $stock_qty = intval($_POST['stock_qty']);
    $category_id = intval($_POST['category_id']);
    $supplier_id = intval($_POST['supplier_id']);

    if (empty($product_name)) {
        $errors[] = "Product name is required.";
    } elseif ($product_price <= 0) {
        $errors[] = "Product price must be a positive number.";
    } elseif ($stock_qty < 0) {
        $errors[] = "Stock quantity must be a non-negative number.";
    } elseif (empty($category_id) || empty($supplier_id)) {
        $errors[] = "Category and supplier are required.";
    } else {
        // Columns are `name` and `price`, not `product_name` / `product_price`
        $stmt = $conn->prepare("INSERT INTO products (name, price, category_id, supplier_id, stock_qty, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("sdiii", $product_name, $product_price, $category_id, $supplier_id, $stock_qty);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Product '$product_name' added successfully.";
            header("Location: products.php");
            exit();
        } else {
            $errors[] = "Error adding product: " . htmlspecialchars($stmt->error);
        }
        $stmt->close();
    }
}
?>

<div style="max-width: 600px; margin: 0 auto;">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Add New Product</h2>
        </div>

        <?php if (count($errors) > 0): ?>
            <div class="alert alert-error">
                <ul style="margin-left: 1rem;">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="product_name" class="form-label">Product Name</label>
                <input type="text" id="product_name" name="product_name" class="form-control"
                       value="<?= isset($_POST['product_name']) ? htmlspecialchars($_POST['product_name']) : '' ?>" required>
            </div>

            <div class="form-group">
                <label for="product_price" class="form-label">Product Price (TSh)</label>
                <input type="number" id="product_price" name="product_price" step="0.01" min="0" class="form-control"
                       value="<?= isset($_POST['product_price']) ? htmlspecialchars($_POST['product_price']) : '' ?>" required>
            </div>

            <div class="form-group">
                <label for="stock_qty" class="form-label">Stock Quantity</label>
                <input type="number" id="stock_qty" name="stock_qty" min="0" class="form-control"
                       value="<?= isset($_POST['stock_qty']) ? htmlspecialchars($_POST['stock_qty']) : '' ?>" required>
            </div>

            <div class="form-group">
                <label for="category_id" class="form-label">Category</label>
                <select id="category_id" name="category_id" class="form-control" required>
                    <option value="">-- Choose Category --</option>
                    <?php
                    $cats = $conn->query("SELECT category_id, category_name FROM categories");
                    while ($category_row = $cats->fetch_assoc()) {
                        echo "<option value='" . $category_row['category_id'] . "'>" . htmlspecialchars($category_row['category_name']) . "</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="supplier_id" class="form-label">Supplier</label>
                <select id="supplier_id" name="supplier_id" class="form-control" required>
                    <option value="">-- Choose Supplier --</option>
                    <?php
                    $sups = $conn->query("SELECT supplier_id, supplier_name FROM suppliers");
                    while ($supplier_row = $sups->fetch_assoc()) {
                        echo "<option value='" . $supplier_row['supplier_id'] . "'>" . htmlspecialchars($supplier_row['supplier_name']) . "</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Add Product</button>
                <a href="products.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
