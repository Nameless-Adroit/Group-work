<?php
require_once 'includes/header.php';
?>
<h1>Edit Product</h1>
<?php
$id = intval($_GET['id']);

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
            echo "Error updating product.";
        }
        $stmt->close();
    }
}

if (isset($error)) {
    echo "<p style='color:red;'>" . htmlspecialchars($error) . "</p>";
}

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

<form method="POST"><br>
    Product Name: <input type="text" name="product_name" value="<?= htmlspecialchars($row['name']) ?>" required><br>
    Product Price: <input type="number" step="0.01" name="product_price" value="<?= htmlspecialchars($row['price']) ?>" required><br><br>
    Stock Quantity: <input type="number" name="stock_qty" value="<?= htmlspecialchars($row['stock_qty']) ?>" required><br><br>
    Category:
    <select name="category_id" required>
        <?php
        $categories = $conn->query("SELECT * FROM categories");
        while ($c = $categories->fetch_assoc()) {
            $selected = ($c['category_id'] == $row['category_id']) ? 'selected' : '';
            echo "<option value='{$c['category_id']}' $selected>" . htmlspecialchars($c['category_name']) . "</option>";
        }
        ?>
    </select><br><br>
    Supplier:
    <select name="supplier_id" required>
        <?php
        $suppliers = $conn->query("SELECT * FROM suppliers");
        while ($supplier = $suppliers->fetch_assoc()) {
            $selected = ($supplier['supplier_id'] == $row['supplier_id']) ? 'selected' : '';
            echo "<option value='{$supplier['supplier_id']}' $selected>" . htmlspecialchars($supplier['supplier_name']) . "</option>";
        }
        ?>
    </select><br><br>

    <button type="submit">Update Product</button>
</form>

<a href="products.php">Back to Products</a>
<?php
require_once 'includes/footer.php';
?>