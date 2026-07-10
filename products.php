<?php
require_once 'includes/header.php';

// Display session messages (success or error)
if (isset($_SESSION['success_message'])) {
    echo '<div class="alert alert-success">✓ ' . htmlspecialchars($_SESSION['success_message']) . '</div>';
    unset($_SESSION['success_message']);
}
if (isset($_SESSION['error_message'])) {
    echo '<div class="alert alert-error">⚠️ ' . htmlspecialchars($_SESSION['error_message']) . '</div>';
    unset($_SESSION['error_message']);
}

// Last viewed product cookie
if (isset($_COOKIE['last_viewed_product'])) {
    echo '<div class="alert alert-cookie"><strong>Last Viewed Product:</strong> ' . htmlspecialchars($_COOKIE['last_viewed_product']) . '</div>';
}

// Returns [badge_class, badge_text] for a given stock quantity
function stock_badge($qty) {
    if ($qty <= 0)  return ['badge-out-stock', 'Out of Stock'];
    if ($qty <= 5)  return ['badge-low-stock', 'Low Stock'];
    return ['badge-in-stock', 'In Stock'];
}

// Fetch products
$result = $conn->query("
    SELECT p.product_id, p.name, p.price, p.stock_qty, c.category_name, s.supplier_name
    FROM products p
    JOIN categories c ON p.category_id = c.category_id
    JOIN suppliers s ON p.supplier_id = s.supplier_id
    ORDER BY p.name ASC
");

if (!$result) {
    log_and_show_error("Failed to retrieve products. Error: ", $conn->error);
}

$products = $result->fetch_all(MYSQLI_ASSOC);

// Free the database result memory now that the data is safely in our associative array
$result->free();
?>

<div class="card">
    <div class="card-header card-header-flex">
        <h2 class="card-title">All Products</h2>
        <a href="add_product.php" class="btn btn-primary btn-sm">+ Add New Product</a>
    </div>

    <div class="table-responsive table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Product Name</th><th>Price</th><th>Stock Status</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr><td colspan="6" class="empty-state">No products found. Click "+ Add New Product" to start building your catalogue.</td></tr>
                <?php else: foreach ($products as $p):
                    [$badgeClass, $badgeText] = stock_badge($p['stock_qty']); ?>
                    <tr>
                        <td><a href="view_product.php?id=<?= intval($p['product_id']) ?>" class="product-link"><?= htmlspecialchars($p['name']) ?></a></td>
                        <td>TSh <?= number_format($p['price'], 2) ?></td>
                        <td><span class="badge <?= $badgeClass ?>"><?= $badgeText ?> <?php echo $p['stock_qty'] ?></span></td>
                        <td>
                            <div class="btn-group action-buttons">
                                <a href="view_product.php?id=<?= intval($p['product_id']) ?>" class="btn btn-secondary btn-sm" title="View details">View</a>
                                <a href="edit_product.php?id=<?= intval($p['product_id']) ?>" class="btn btn-secondary btn-sm btn-warning" title="Edit product">Edit</a>
                                <a href="delete_product.php?id=<?= intval($p['product_id']) ?>" class="btn btn-danger btn-sm" title="Delete product">Delete</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>