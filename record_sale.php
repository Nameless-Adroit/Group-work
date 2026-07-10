<?php
require_once 'includes/header.php';

$errors = [];
$product_id = 0;
$qty_sold_raw = "";

// Fetch products list for the dropdown
$products_result = $conn->query("SELECT product_id, name, price, stock_qty FROM products ORDER BY name ASC");
if (!$products_result) {
    log_and_show_error("Failed to load products list.", $conn->error);
}

// Form Submission Handling
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Retrieve and clean inputs
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $qty_sold_raw = isset($_POST['qty_sold']) ? trim($_POST['qty_sold']) : '';

    // 2. Server-side validation
    if ($product_id === 0 || $qty_sold_raw === '') {
        $errors[] = "All fields are required. Please select a product and specify quantity.";
    } else {
        if (!is_numeric($qty_sold_raw)) {
            $errors[] = "Quantity sold must be a valid number.";
        } else {
            $qty_sold = intval($qty_sold_raw);
            if ($qty_sold <= 0) {
                $errors[] = "Quantity sold must be a positive integer greater than 0.";
            }
        }
    }

    if (count($errors) === 0) {
        // Fetch current product stock and price to validate stock availability
        $stock_check_query = "SELECT name, price, stock_qty FROM products WHERE product_id = ?";
        $check_stmt = $conn->prepare($stock_check_query);

        if ($check_stmt) {
            $check_stmt->bind_param("i", $product_id);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();

            if ($check_result->num_rows === 0) {
                $errors[] = "Selected product does not exist.";
            } else {
                $product = $check_result->fetch_assoc();
                $product_name = $product['name'];
                $product_price = floatval($product['price']);
                $available_stock = intval($product['stock_qty']);

                // Prevent selling more stock than available
                if ($qty_sold > $available_stock) {
                    $errors[] = "Transaction aborted: Only $available_stock unit(s) of '$product_name' in stock. You requested $qty_sold.";
                }
            }
            $check_stmt->close();
        } else {
            log_and_show_error("Failed to query product stock details. Error: ", $conn->error);
        }
    }

    // 3. Process Sale & Deduct Stock inside Database Transaction
    if (count($errors) === 0) {
        // Auto-calculate total_price = qty_sold x price
        $total_price = floatval($qty_sold * $product_price);

        // Begin Transaction for atomic operations (safety first)
        $conn->begin_transaction();

        try {
            // INSERT sale record
            $insert_query = "INSERT INTO sales (product_id, qty_sold, total_price) VALUES (?, ?, ?)";
            $insert_stmt = $conn->prepare($insert_query);
            if (!$insert_stmt) {
                throw new Exception("Insert query prep failed: " . $conn->error);
            }
            $insert_stmt->bind_param("iid", $product_id, $qty_sold, $total_price);
            if (!$insert_stmt->execute()) {
                throw new Exception("Insert execution failed: " . $insert_stmt->error);
            }
            $insert_stmt->close();

            // Auto-deduct stock
            $update_query = "UPDATE products SET stock_qty = stock_qty - ? WHERE product_id = ?";
            $update_stmt = $conn->prepare($update_query);
            if (!$update_stmt) {
                throw new Exception("Update query prep failed: " . $conn->error);
            }
            $update_stmt->bind_param("ii", $qty_sold, $product_id);
            if (!$update_stmt->execute()) {
                throw new Exception("Update execution failed: " . $update_stmt->error);
            }
            $update_stmt->close();

            // Commit database changes
            $conn->commit();

            $_SESSION['success_message'] = "Sale of $qty_sold unit(s) of '$product_name' recorded. Total price: TSh " . number_format($total_price, 2);
            header("Location: sales_history.php");
            exit();
        } catch (Exception $e) {
            // Rollback database changes on error
            $conn->rollback();
            // Handle all MySQL errors gracefully (Module 5 requirement)
            $errors[] = "An error occurred during transaction. Please try again.";
        }
    }
}

?>
<div style="max-width: 600px; margin: 0 auto;">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Record Sales Transaction</h2>
        </div>

        <!-- Display form validation errors (if any) -->
        <?php if (count($errors) > 0): ?>
            <div class="alert alert-error">
                <ul style="margin-left: 1rem; padding-left: 0;">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="record_sale.php" method="POST" style="margin-top: 1.5rem;" novalidate>
            <div class="form-group">
                <label for="product_id" class="form-label">Select Product</label>
                <select id="product_id" name="product_id" class="form-control" required>
                    <option value="">-- Choose Product --</option>
                    <?php while ($prod = $products_result->fetch_assoc()): ?>
                        <?php
                        $prod_id = intval($prod['product_id']);
                        $prod_name = htmlspecialchars($prod['name']);
                        $prod_price = number_format(floatval($prod['price']), 2);
                        $prod_stock = intval($prod['stock_qty']);

                        // Disable option if out of stock
                        $disabled_attr = ($prod_stock === 0) ? 'disabled' : '';
                        $stock_label = ($prod_stock === 0) ? '[OUT OF STOCK]' : "($prod_stock available)";
                        ?>
                        <option value="<?php echo $prod_id; ?>" <?php echo ($product_id === $prod_id) ? 'selected' : ''; ?> <?php echo $disabled_attr; ?>>
                            <?php echo "$prod_name - Tsh $prod_price $stock_label"; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="qty_sold" class="form-label">Quantity Sold</label>
                <input type="number" min="1" id="qty_sold" name="qty_sold" class="form-control" placeholder="Enter quantity sold" value="<?php echo htmlspecialchars($qty_sold_raw); ?>" required>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Complete Sale</button>
                <a href="products.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>