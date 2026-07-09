<?php
    require_once __DIR__ . '/db.php';
    $current_page = basename($_SERVER['PHP_SELF']);
    $titles = [
    'add_product.php' => 'Add Product',
    'products.php' => 'Products Catalogue',
    'edit_product.php' => 'Edit Product',
    'delete_product.php' => 'Confirm Delete',
    'view_product.php' => 'View Product',
    'record_sale.php' => 'Record Sale',
    'sales_history.php' => 'Sales History',
    'report.php' => 'Reports'
];
$page_title = $titles[$current_page] ?? 'Duka Bora Inventory System';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . " - Duka Bora" : "Duka Bora Inventory System"; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    
 <!-- Consistent header banner showing shop name (Module 4 requirement) -->
    <header class="header-banner">
        <div class="logo-container">
            <span class="logo-icon">📦</span>
            <span class="logo-text">Duka Bora</span>
            <span class="logo-badge">Inventory</span>
        </div>
        <div style="font-size: 0.85rem; color: var(--text-muted);">
            Active Session | <?php echo date('d M Y'); ?>
        </div>
    </header>
    
    <!-- Include shared navigation bar -->
    <?php include 'nav.php'; ?>
    
    <main class="container">