<?php
session_start();
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Checkout Test</title>
    <style>
        pre { background: #f5f5f5; padding: 10px; border-radius: 5px; }
        .debug-section { margin: 20px 0; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>Checkout Debug Information</h1>
    
    <div class="debug-section">
        <h2>Current Cart Contents</h2>
        <?php if (isset($_SESSION['cart'])): ?>
            <p>Cart exists with <?php echo count($_SESSION['cart']); ?> items</p>
            <pre><?php print_r($_SESSION['cart']); ?></pre>
            
            <?php
            // Simulate checkout process
            $cart_items = [];
            $subtotal = 0;
            
            // Get product details
            $product_ids = array_column($_SESSION['cart'], 'id');
            if (!empty($product_ids)) {
                $placeholders = rtrim(str_repeat('?,', count($product_ids)), ',');
                $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
                $stmt->execute($product_ids);
                $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                echo "<h3>Products from Database:</h3>";
                echo "<pre>" . print_r($products, true) . "</pre>";
                
                // Map products by ID
                $products_by_id = [];
                foreach ($products as $product) {
                    $products_by_id[$product['id']] = $product;
                }
                
                // Prepare cart items
                foreach ($_SESSION['cart'] as $item) {
                    if (isset($products_by_id[$item['id']])) {
                        $product = $products_by_id[$item['id']];
                        $item_total = $item['price'] * $item['quantity'];
                        $subtotal += $item_total;
                        
                        $cart_items[] = [
                            'id' => $item['id'],
                            'name' => $product['name'],
                            'price' => $item['price'],
                            'quantity' => $item['quantity'],
                            'image' => $product['image'],
                            'total' => $item_total
                        ];
                    }
                }
                
                echo "<h3>Final Cart Items for Checkout:</h3>";
                echo "<pre>" . print_r($cart_items, true) . "</pre>";
                echo "<p>Subtotal: ৳" . number_format($subtotal, 2) . "</p>";
            }
            ?>
        <?php else: ?>
            <p>Cart is empty</p>
        <?php endif; ?>
    </div>
    
    <div class="debug-section">
        <h2>Test Order Submission</h2>
        <form method="post">
            <input type="hidden" name="test_order" value="1">
            <label>Name: <input type="text" name="name" value="Test User" required></label><br><br>
            <label>Email: <input type="email" name="email" value="test@example.com" required></label><br><br>
            <label>Phone: <input type="text" name="phone" value="01234567890" required></label><br><br>
            <label>Address: <input type="text" name="address" value="123 Test Street" required></label><br><br>
            <label>City: <input type="text" name="city" value="Dhaka" required></label><br><br>
            <label>Payment Method: 
                <select name="payment_method">
                    <option value="cash_on_delivery">Cash on Delivery</option>
                    <option value="bkash">bKash</option>
                </select>
            </label><br><br>
            <button type="submit">Submit Test Order</button>
        </form>
    </div>
    
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['test_order'])) {
        // Simulate order submission
        if (!empty($cart_items)) {
            try {
                $pdo->beginTransaction();
                
                // Insert order
                $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
                $total = $subtotal + ($subtotal >= 1000 ? 0 : 100);
                $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, shipping_address, city, phone, payment_method, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
                $stmt->execute([$user_id, $total, $_POST['address'], $_POST['city'], $_POST['phone'], $_POST['payment_method']]);
                $order_id = $pdo->lastInsertId();
                
                // Insert order items
                $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
                foreach ($cart_items as $item) {
                    $stmt->execute([$order_id, $item['id'], $item['quantity'], $item['price']]);
                }
                
                $pdo->commit();
                
                echo "<div class='debug-section'>";
                echo "<h3>Order Submitted Successfully!</h3>";
                echo "<p>Order ID: " . $order_id . "</p>";
                echo "<p>Total: ৳" . number_format($total, 2) . "</p>";
                
                // Show what was inserted
                $stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
                $stmt->execute([$order_id]);
                $inserted_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
                echo "<h4>Items Inserted:</h4>";
                echo "<pre>" . print_r($inserted_items, true) . "</pre>";
                echo "</div>";
                
            } catch (PDOException $e) {
                $pdo->rollBack();
                echo "<div class='debug-section'>";
                echo "<h3>Error: " . $e->getMessage() . "</h3>";
                echo "</div>";
            }
        } else {
            echo "<div class='debug-section'>";
            echo "<h3>No items in cart to order</h3>";
            echo "</div>";
        }
    }
    ?>
    
    <div class="debug-section">
        <p><a href="cart.php">Go to Cart</a></p>
        <p><a href="products.php">Go to Products</a></p>
        <p><a href="debug_cart.php">Debug Cart</a></p>
    </div>
</body>
</html>
