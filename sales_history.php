<?php
    require_once 'includes/header.php';
    
// Display session messages (success or error) from previous actions (Module 3 requirement)
if (isset($_SESSION['success_message'])) {
    echo '<div class="alert alert-success">✓ ' . htmlspecialchars($_SESSION['success_message']) . '</div>';
    unset($_SESSION['success_message']);
}
if (isset($_SESSION['error_message'])) {
    echo '<div class="alert alert-error">⚠️ ' . htmlspecialchars($_SESSION['error_message']) . '</div>';
    unset($_SESSION['error_message']);
}

// Fetch sales with JOIN to products table, ordered by date DESC (Module 3 requirement)
$query = "SELECT s.sale_id, s.qty_sold, s.sale_date, s.total_price, p.name AS product_name, p.price AS unit_price
          FROM sales s
          JOIN products p ON s.product_id = p.product_id
          ORDER BY s.sale_date DESC";

$result = $conn->query($query);

if (!$result) {
    log_and_show_error("Failed to retrieve sales history. Error: " ,$conn->error);
}
?>
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; border-bottom: none; padding-bottom: 0;">
        <h2 class="card-title">Sales History</h2>
        <a href="record_sale.php" class="btn btn-primary btn-sm">+ Record New Sale</a>
    </div>
    
    <div class="table-responsive" style="margin-top: 1.5rem;">
        <table>
            <thead>
                <tr>
                    <th>Sale ID</th>
                    <th>Date & Time</th>
                    <th>Product Name</th>
                    <th>Qty Sold</th>
                    <th>Unit Price</th>
                    <th>Total Price</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <?php 
                        $sale_id = intval($row['sale_id']);
                        $sale_date = date('d M Y, H:i', strtotime($row['sale_date']));
                        $prod_name = htmlspecialchars($row['product_name']);
                        $qty = intval($row['qty_sold']);
                        $unit_price = number_format(floatval($row['unit_price']), 2);
                        $total_price = number_format(floatval($row['total_price']), 2);
                        ?>
                        <tr>
                            <td>#<?php echo $sale_id; ?></td>
                            <td><?php echo $sale_date; ?></td>
                            <td style="font-weight: 600;"><?php echo $prod_name; ?></td>
                            <td><?php echo $qty; ?></td>
                            <td>TSh <?php echo $unit_price; ?></td>
                            <td style="font-weight: 700; color: #10b981;">TSh <?php echo $total_price; ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 2rem;">
                            No sales transactions recorded yet. Click "+ Record New Sale" to log your first transaction.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php
    require_once 'includes/footer.php';
?>