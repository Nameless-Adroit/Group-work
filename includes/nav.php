<?php
$current_page = basename($_SERVER['PHP_SELF']);
$active_tab = '';

// 1. Determine which tab should be highlighted
if (in_array($current_page, ['products.php', 'edit_product.php', 'delete_product.php', 'view_product.php'])) {
    $active_tab = 'catalogue';
} elseif ($current_page === 'add_product.php') {
    $active_tab = 'add';
} elseif ($current_page === 'record_sale.php') {
    $active_tab = 'sale';
} elseif ($current_page === 'sales_history.php') {
    $active_tab = 'history';
} elseif ($current_page === 'report.php') {
    $active_tab = 'report';
}
?>

<nav class="navbar">
    <ul>
        <li class="<?php if($active_tab === 'catalogue') echo 'active'; ?>">
            <a href="products.php">Products Catalogue</a>
        </li>
        
        <li class="<?php if($active_tab === 'add') echo 'active'; ?>">
            <a href="add_product.php">Add Product</a>
        </li>
        
        <li class="<?php if($active_tab === 'sale') echo 'active'; ?>">
            <a href="record_sale.php">Record Sale</a>
        </li>
        
        <li class="<?php if($active_tab === 'history') echo 'active'; ?>">
            <a href="sales_history.php">Sales History</a>
        </li>
        
        <li class="<?php if($active_tab === 'report') echo 'active'; ?>">
            <a href="report.php">Report</a>
        </li>
    </ul>
</nav>