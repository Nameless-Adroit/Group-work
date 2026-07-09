<?php
    require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . " - Duka Bora" : "Duka Bora Inventory System"; ?></title>
    <link rel="stylesheet" href="style.css">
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