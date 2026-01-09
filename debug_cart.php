<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cart Debug</title>
    <style>
        pre { background: #f5f5f5; padding: 10px; border-radius: 5px; }
        .debug-section { margin: 20px 0; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>Cart Debug Information</h1>
    
    <div class="debug-section">
        <h2>Session Information</h2>
        <p>Session ID: <?php echo session_id(); ?></p>
        <p>Session Status: <?php echo session_status(); ?></p>
    </div>
    
    <div class="debug-section">
        <h2>Cart Contents</h2>
        <?php if (isset($_SESSION['cart'])): ?>
            <p>Cart exists with <?php echo count($_SESSION['cart']); ?> items</p>
            <pre><?php print_r($_SESSION['cart']); ?></pre>
        <?php else: ?>
            <p>Cart does not exist in session</p>
        <?php endif; ?>
    </div>
    
    <div class="debug-section">
        <h2>Test Adding Products</h2>
        <form method="post">
            <label>Product ID: <input type="number" name="product_id" value="1" min="1" max="8"></label><br><br>
            <label>Quantity: <input type="number" name="quantity" value="1" min="1"></label><br><br>
            <button type="submit" name="action" value="add">Add to Cart</button>
            <button type="submit" name="action" value="clear">Clear Cart</button>
        </form>
    </div>
    
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if ($_POST['action'] === 'add') {
            $product_id = (int)$_POST['product_id'];
            $quantity = (int)$_POST['quantity'];
            
            // Simulate adding to cart
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }
            
            // Sample product data
            $products = [
                1 => ['name' => 'Colombian Supremo', 'price' => 1200, 'image' => 'colombian-supremo.jpg'],
                2 => ['name' => 'Ethiopian Yirgacheffe', 'price' => 1500, 'image' => 'ethiopian-yirgacheffe.jpg'],
                3 => ['name' => 'Guatemala Antigua', 'price' => 1300, 'image' => 'guatemala-antigua.jpg'],
                4 => ['name' => 'Espresso Blend', 'price' => 1400, 'image' => 'espresso-blend.jpg'],
                5 => ['name' => 'Decaf House Blend', 'price' => 1100, 'image' => 'decaf-house.jpg'],
                6 => ['name' => 'Sumatra Mandheling', 'price' => 1250, 'image' => 'sumatra-mandheling.jpg'],
                7 => ['name' => 'Breakfast Blend', 'price' => 1150, 'image' => 'breakfast-blend.jpg'],
                8 => ['name' => 'French Roast', 'price' => 1350, 'image' => 'french-roast.jpg']
            ];
            
            if (isset($products[$product_id])) {
                $found = false;
                foreach ($_SESSION['cart'] as &$item) {
                    if ($item['id'] == $product_id) {
                        $item['quantity'] += $quantity;
                        $found = true;
                        break;
                    }
                }
                
                if (!$found) {
                    $_SESSION['cart'][] = [
                        'id' => $product_id,
                        'name' => $products[$product_id]['name'],
                        'price' => $products[$product_id]['price'],
                        'quantity' => $quantity,
                        'image' => $products[$product_id]['image']
                    ];
                }
                
                echo '<div class="debug-section"><h3>Product Added!</h3><pre>' . print_r($_SESSION['cart'], true) . '</pre></div>';
            }
        } elseif ($_POST['action'] === 'clear') {
            unset($_SESSION['cart']);
            echo '<div class="debug-section"><h3>Cart Cleared!</h3></div>';
        }
    }
    ?>
    
    <div class="debug-section">
        <p><a href="cart.php">Go to Cart Page</a></p>
        <p><a href="products.php">Go to Products Page</a></p>
    </div>
</body>
</html>
