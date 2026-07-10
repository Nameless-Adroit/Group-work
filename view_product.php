<?php
require_once 'includes/header.php';

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    echo "<p style='color:red;'>Invalid product.</p>";
    require_once 'includes/footer.php';
    exit();
}

// Fetch the product along with its category and supplier details
$stmt = $conn->prepare("
    SELECT p.product_id, p.name, p.price, p.stock_qty, p.created_at,
           c.category_name,
           s.supplier_name, s.phone AS supplier_phone, s.location AS supplier_location
    FROM products p
    JOIN categories c ON p.category_id = c.category_id
    JOIN suppliers s ON p.supplier_id = s.supplier_id
    WHERE p.product_id = ?
");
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

setcookie('last_viewed_product', $row['name'], time() + (86400 * 30), '/'); 
$_COOKIE['last_viewed_product'] = $row['name']; // make it available immediately on this same request too

// Stock status badge, same thresholds used in products.php
$qty = intval($row['stock_qty']);
if ($qty <= 0)      { $badgeClass = 'badge-out-stock'; $badgeText = 'Out of Stock'; }
elseif ($qty <= 5)  { $badgeClass = 'badge-low-stock';  $badgeText = 'Low Stock'; }
else                { $badgeClass = 'badge-in-stock';   $badgeText = 'In Stock'; }
?>

<div class="card" style="max-width: 650px; margin: 0 auto;">
    <div class="card-header card-header-flex">
        <h2 class="card-title"><?= htmlspecialchars($row['name']) ?></h2>
        <span class="badge <?= $badgeClass ?>"><?= $badgeText ?></span>
    </div>

    <table>
        <tbody>
            <tr>
                <td style="color:var(--muted); font-weight:600;">Price</td>
                <td>TSh <?= number_format($row['price'], 2) ?></td>
            </tr>
            <tr>
                <td style="color:var(--muted); font-weight:600;">Stock Quantity</td>
                <td><?= intval($row['stock_qty']) ?> unit(s)</td>
            </tr>
            <tr>
                <td style="color:var(--muted); font-weight:600;">Category</td>
                <td><?= htmlspecialchars($row['category_name']) ?></td>
            </tr>
            <tr>
                <td style="color:var(--muted); font-weight:600;">Supplier</td>
                <td><?= htmlspecialchars($row['supplier_name']) ?></td>
            </tr>
            <tr>
                <td style="color:var(--muted); font-weight:600;">Supplier Phone</td>
                <td><?= htmlspecialchars($row['supplier_phone']) ?></td>
            </tr>
            <tr>
                <td style="color:var(--muted); font-weight:600;">Supplier Location</td>
                <td><?= htmlspecialchars($row['supplier_location']) ?></td>
            </tr>
            <tr>
                <td style="color:var(--muted); font-weight:600;">Added On</td>
                <td><?= date('d M Y, H:i', strtotime($row['created_at'])) ?></td>
            </tr>
        </tbody>
    </table>

    <div class="btn-group">
        <a href="edit_product.php?id=<?= intval($row['product_id']) ?>" class="btn btn-primary btn-warning">Edit</a>
        <a href="delete_product.php?id=<?= intval($row['product_id']) ?>" class="btn btn-danger">Delete</a>
        <a href="products.php" class="btn btn-secondary">Back to Products</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>