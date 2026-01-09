<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cart Test</title>
</head>
<body>
    <h1>Cart Test Page</h1>
    
    <?php
    // Display session info
    echo "<h2>Session Info:</h2>";
    echo "<p>Session ID: " . session_id() . "</p>";
    echo "<p>Session Status: " . session_status() . "</p>";
    
    // Display cart contents
    echo "<h2>Cart Contents:</h2>";
    if (isset($_SESSION['cart'])) {
        echo "<pre>" . print_r($_SESSION['cart'], true) . "</pre>";
        echo "<p>Cart has " . count($_SESSION['cart']) . " items</p>";
    } else {
        echo "<p>Cart is empty or not set</p>";
    }
    
    // Add test product
    if (!isset($_GET['action'])) {
        echo '<p><a href="?action=add">Add Test Product to Cart</a></p>';
    } else {
        if ($_GET['action'] == 'add') {
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }
            $_SESSION['cart'][] = [
                'id' => 1,
                'name' => 'Test Product',
                'price' => 100,
                'quantity' => 1,
                'image' => 'test.jpg'
            ];
            echo "<p>Test product added to cart!</p>";
            echo '<p><a href="test_cart.php">Refresh</a></p>';
        }
    }
    
    // Clear cart
    if (isset($_GET['clear'])) {
        unset($_SESSION['cart']);
        echo "<p>Cart cleared!</p>";
        echo '<p><a href="test_cart.php">Back</a></p>';
    } else {
        echo '<p><a href="?clear=1">Clear Cart</a></p>';
    }
    ?>
    
    <hr>
    <p><a href="products.php">Go to Products Page</a></p>
    <p><a href="cart.php">Go to Cart Page</a></p>
</body>
</html>
