<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Session Viewer</title>
    <style>
        pre { background: #f5f5f5; padding: 10px; border-radius: 5px; overflow-x: auto; }
        .debug-section { margin: 20px 0; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
        .item { border: 1px solid #ccc; margin: 10px 0; padding: 10px; border-radius: 5px; }
        .different { background-color: #ffdddd; }
        .same { background-color: #ddffdd; }
    </style>
</head>
<body>
    <h1>Session Cart Viewer</h1>
    
    <div class="debug-section">
        <h2>Session Information</h2>
        <p>Session ID: <?php echo session_id(); ?></p>
        <p><a href="?clear=1">Clear Session</a></p>
        <p><a href="?refresh=1">Refresh</a></p>
    </div>
    
    <div class="debug-section">
        <h2>Raw Session Data</h2>
        <pre><?php print_r($_SESSION); ?></pre>
    </div>
    
    <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
        <div class="debug-section">
            <h2>Cart Items Analysis</h2>
            <?php
            $cart = $_SESSION['cart'];
            $unique_ids = [];
            $duplicate_check = [];
            
            foreach ($cart as $index => $item) {
                echo "<div class='item'>";
                echo "<h4>Item Index: $index</h4>";
                echo "<pre>" . print_r($item, true) . "</pre>";
                
                // Check for duplicates
                if (isset($duplicate_check[$item['id']])) {
                    echo "<p class='different'>⚠️ DUPLICATE ID: {$item['id']} - This ID already exists at index {$duplicate_check[$item['id']]}</p>";
                } else {
                    $duplicate_check[$item['id']] = $index;
                    echo "<p class='same'>✓ Unique ID: {$item['id']}</p>";
                }
                
                $unique_ids[] = $item['id'];
                echo "</div>";
            }
            
            echo "<h3>Summary:</h3>";
            echo "<p>Total items in cart: " . count($cart) . "</p>";
            echo "<p>Unique product IDs: " . count(array_unique($unique_ids)) . "</p>";
            
            if (count($cart) !== count(array_unique($unique_ids))) {
                echo "<p style='color: red; font-weight: bold;'>⚠️ DUPLICATES DETECTED!</p>";
            } else {
                echo "<p style='color: green; font-weight: bold;'>✓ No duplicates found in cart array</p>";
            }
            ?>
        </div>
        
        <div class="debug-section">
            <h2>Database Product Check</h2>
            <?php
            require_once 'config/database.php';
            $product_ids = array_column($cart, 'id');
            
            if (!empty($product_ids)) {
                $placeholders = rtrim(str_repeat('?,', count($product_ids)), ',');
                $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
                $stmt->execute($product_ids);
                $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                echo "<h3>Products from Database:</h3>";
                foreach ($products as $product) {
                    echo "<div class='item'>";
                    echo "<h4>Product ID: {$product['id']}</h4>";
                    echo "<p><strong>Name:</strong> {$product['name']}</p>";
                    echo "<p><strong>Price:</strong> {$product['price']}</p>";
                    echo "<p><strong>Image:</strong> {$product['image']}</p>";
                    echo "</div>";
                }
            }
            ?>
        </div>
    <?php else: ?>
        <div class="debug-section">
            <h2>Cart is Empty</h2>
            <p>No items in the cart session.</p>
        </div>
    <?php endif; ?>
    
    <?php
    if (isset($_GET['clear'])) {
        session_destroy();
        session_start();
        echo "<div class='debug-section'><h3>Session Cleared!</h3></div>";
    }
    ?>
    
    <div class="debug-section">
        <p><a href="products.php">Go to Products Page</a></p>
        <p><a href="cart.php">Go to Cart Page</a></p>
        <p><a href="debug_cart.php">Debug Cart</a></p>
    </div>
</body>
</html>
