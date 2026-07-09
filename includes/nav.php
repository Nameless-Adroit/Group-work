<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar">
    <ul>
        <li class="<?php echo ($current_page === 'products.php' || $current_page === 'edit_product.php' || $current_page === 'delete_product.php' || $current_page === 'view_product.php') ? 'active' : ''; ?>">
            <a href="products.php">Products Catalogue</a>
        </li>
        <li class="<?php echo ($current_page === 'add_product.php') ? 'active' : ''; ?>">
            <a href="add_product.php">Add Product</a>
        </li>
        <li class="<?php echo ($current_page === 'record_sale.php') ? 'active' : ''; ?>">
            <a href="record_sale.php">Record Sale</a>
        </li>
        <li class="<?php echo ($current_page === 'sales_history.php') ? 'active' : ''; ?>">
            <a href="sales_history.php">Sales History</a>
        </li>
        <li class="<?php echo ($current_page === 'report.php') ? 'active' : ''; ?>">
            <a href="report.php">Report</a>
        </li>
    </ul>
</nav>
