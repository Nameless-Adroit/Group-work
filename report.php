<?php
require_once 'includes/header.php';

// (a) Today's sales summary
$today = $conn->query("
    SELECT SUM(total_price) AS sales_sum, COUNT(sale_id) AS sales_count
    FROM sales WHERE DATE(sale_date) = CURDATE()
");
if (!$today) log_and_show_error("Failed to calculate today's sales. Error: ", $conn->error);
$today_data = $today->fetch_assoc();
$total_sales_today = floatval($today_data['sales_sum']);
$count_sales_today = intval($today_data['sales_count']);

// (b) Top 3 best-selling products
$top_sellers = $conn->query("
    SELECT p.name AS product_name, SUM(s.qty_sold) AS total_qty, SUM(s.total_price) AS total_rev, c.category_name
    FROM sales s
    JOIN products p ON s.product_id = p.product_id
    JOIN categories c ON p.category_id = c.category_id
    GROUP BY s.product_id, p.name, c.category_name
    ORDER BY total_qty DESC
    LIMIT 3
");
if (!$top_sellers) log_and_show_error("Failed to fetch top sellers. Error: ", $conn->error);
$top_sellers = $top_sellers->fetch_all(MYSQLI_ASSOC);

// (c) Low stock alerts
$low_stock = $conn->query("
    SELECT p.product_id, p.name, p.stock_qty, c.category_name, s.supplier_name, s.phone AS supplier_phone
    FROM products p
    JOIN categories c ON p.category_id = c.category_id
    JOIN suppliers s ON p.supplier_id = s.supplier_id
    WHERE p.stock_qty < 5
    ORDER BY p.stock_qty ASC
");
if (!$low_stock) log_and_show_error("Failed to query low stock inventory. Error: ", $conn->error);
$low_stock = $low_stock->fetch_all(MYSQLI_ASSOC);
$low_count = count($low_stock);
?>

<div class="grid-3">
    <div class="report-metric" style="border-left: 4px solid var(--primary-color);">
        <div class="report-metric-title">Today's Revenue</div>
        <div class="report-metric-value">TSh <?= number_format($total_sales_today, 2) ?></div>
        <div class="report-metric-desc">Generated from <?= $count_sales_today ?> sales transactions today.</div>
    </div>

    <div class="report-metric" style="border-left: 4px solid <?= $low_count > 0 ? 'var(--badge-low-stock)' : 'var(--badge-in-stock)' ?>;">
        <div class="report-metric-title">Restock Alerts</div>
        <div class="report-metric-value"><?= $low_count ?></div>
        <div class="report-metric-desc">Products currently with stock levels below 5 units.</div>
    </div>

    <div class="report-metric" style="border-left: 4px solid var(--badge-in-stock);">
        <div class="report-metric-title">Business Location</div>
        <div class="report-metric-value" style="font-size: 1.5rem; margin-top: 0.5rem;">East Africa</div>
        <div class="report-metric-desc">Target currency: Kenya Shilling (KSh)</div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr; gap: 2rem;">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">🔥 Top 3 Best-Selling Products</h3>
        </div>
        <div class="table-responsive" style="margin-top: 1rem;">
            <table>
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Units Sold</th>
                        <th>Total Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($top_sellers)): ?>
                        <tr>
                            <td colspan="5" style="text-align:center; color:var(--text-muted); padding:1.5rem;">No sales recorded yet. Top sellers list will appear once sales occur.</td>
                        </tr>
                        <?php else: foreach ($top_sellers as $i => $row): ?>
                            <tr>
                                <td><strong>#<?= $i + 1 ?></strong></td>
                                <td style="font-weight:600; color:var(--text);"><?= htmlspecialchars($row['product_name']) ?></td>
                                <td><?= htmlspecialchars($row['category_name']) ?></td>
                                <td style="font-weight:600;;"><?= intval($row['total_qty']) ?> units</td>
                                <td style="font-weight:600; color:var(--badge-in-stock);">TSh <?= number_format(floatval($row['total_rev']), 2) ?></td>
                            </tr>
                    <?php endforeach;
                    endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card" style="border-color: <?= $low_count > 0 ? 'rgba(245, 158, 11, 0.3)' : 'var(--border-color)' ?>;">
        <div class="card-header">
            <h3 class="card-title">⚠️ Low Stock Alerts (Stock Qty &lt; 5)</h3>
        </div>
        <div class="table-responsive" style="margin-top: 1rem;">
            <table>
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Stock Level</th>
                        <th>Supplier Name</th>
                        <th>Supplier Contact</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($low_stock)): ?>
                        <tr>
                            <td colspan="6" style="text-align:center; color:var(--badge-in-stock); padding:1.5rem; font-weight:500;">✓ All product stocks are in healthy levels (no items below 5 units).</td>
                        </tr>
                        <?php else: foreach ($low_stock as $row):
                            $stock = intval($row['stock_qty']);
                            $badge_class = $stock === 0 ? 'badge-out-stock' : 'badge-low-stock';
                            $badge_text  = $stock === 0 ? 'Out of Stock' : "Low Stock ($stock)";
                        ?>
                            <tr>
                                <td style="font-weight:600;"><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['category_name']) ?></td>
                                <td><span class="badge <?= $badge_class ?>"><?= $badge_text ?></span></td>
                                <td><?= htmlspecialchars($row['supplier_name']) ?></td>
                                <td><?= htmlspecialchars($row['supplier_phone']) ?></td>
                            </tr>
                    <?php endforeach;
                    endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>