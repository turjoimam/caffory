<?php
// Start the session
session_start();

// Include database connection
require_once 'config/database.php';
require_once 'includes/settings_helper.php';

// Set page title
$page_title = "Checkout";
$meta_description = "Complete your purchase at CAFFORY. Secure checkout with multiple payment options.";

// Check if cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit;
}

// Initialize variables
$cart_items = [];
$subtotal = 0;
$shipping = 0;
$total = 0;

// Get payment numbers from settings
$payment_numbers = getPaymentNumbers($pdo);

// Check if this is user's first order
$is_first_order = false;
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

if ($user_id > 0) {
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) as order_count FROM orders WHERE user_id = ? AND status != 'cancelled'");
        $stmt->execute([$user_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $is_first_order = $result['order_count'] == 0;
    } catch (PDOException $e) {
        // If query fails, assume not first order
        $is_first_order = false;
    }
}

// Get cart items from session
if (isset($_SESSION['cart']) && !empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    // Debug: Log session cart
    error_log("Checkout - Session ID: " . session_id());
    error_log("Checkout - Session cart: " . print_r($_SESSION['cart'], true));
    error_log("Checkout - Session cart count: " . count($_SESSION['cart']));
    
    // Get product details for items in cart
    $product_ids = array_column($_SESSION['cart'], 'id');
    if (!empty($product_ids)) {
        error_log("Checkout - Product IDs: " . print_r($product_ids, true));
        
        $placeholders = rtrim(str_repeat('?,', count($product_ids)), ',');
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
        $stmt->execute($product_ids);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        error_log("Checkout - Products from DB: " . print_r($products, true));

        // Map products by ID for easy access
        $products_by_id = [];
        foreach ($products as $product) {
            $products_by_id[$product['id']] = $product;
        }

        // Prepare cart items with product details
        foreach ($_SESSION['cart'] as $item) {
            if (isset($products_by_id[$item['id']])) {
                $product = $products_by_id[$item['id']];
                $item_total = $item['price'] * $item['quantity'];
                $subtotal += $item_total;
                
                error_log("Checkout - Processing item: ID={$item['id']}, Name={$product['name']}, Quantity={$item['quantity']}, Price={$item['price']}, Total={$item_total}");
                
                $cart_items[] = [
                    'id' => $item['id'],
                    'name' => $product['name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'image' => $product['image'],
                    'total' => $item_total
                ];
            } else {
                error_log("Checkout - Product not found for ID: " . $item['id']);
            }
        }
        
        error_log("Checkout - Final cart items for display: " . print_r($cart_items, true));
        error_log("Checkout - Final subtotal: " . $subtotal);
        
        // Calculate shipping based on city and first order
        $shipping = 0;
        $city = isset($_POST['city']) ? trim($_POST['city']) : '';
        
        if (!empty($cart_items) && !$is_first_order) {
            // Check if city is Dhaka (case-insensitive)
            $is_dhaka = preg_match('/dhaka/i', $city);
            
            if ($is_dhaka) {
                $shipping = 80; // Inside Dhaka
            } else {
                $shipping = 150; // Outside Dhaka
            }
        }
        
        $total = $subtotal + $shipping;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $address = isset($_POST['address']) ? trim($_POST['address']) : '';
    $city = isset($_POST['city']) ? trim($_POST['city']) : '';
    $payment_method = isset($_POST['payment_method']) ? $_POST['payment_method'] : '';
    $payment_number = isset($_POST['payment_number']) ? trim($_POST['payment_number']) : '';
    $transaction_id = isset($_POST['transaction_id']) ? trim($_POST['transaction_id']) : '';
    
    // Validate form data
    $errors = [];
    if (empty($name)) $errors[] = "Name is required";
    if (empty($email)) $errors[] = "Email is required";
    if (empty($phone)) $errors[] = "Phone is required";
    if (empty($address)) $errors[] = "Address is required";
    if (empty($city)) $errors[] = "City is required";
    if (empty($payment_method)) $errors[] = "Payment method is required";
    
    // Additional validation for bKash and Nagad
    if ($payment_method === 'bkash' || $payment_method === 'nagad') {
        if (empty($payment_number)) $errors[] = "Payment number is required for " . ucfirst($payment_method);
        if (empty($transaction_id)) $errors[] = "Transaction ID is required for " . ucfirst($payment_method);
        
        // Validate phone number format (Bangladesh mobile numbers)
        if (!empty($payment_number) && !preg_match('/^01[3-9]\d{8}$/', $payment_number)) {
            $errors[] = "Invalid " . ucfirst($payment_method) . " number format. Please use format: 01XXXXXXXXX";
        }
    }
    
    if (empty($errors)) {
        try {
            // Start transaction
            $pdo->beginTransaction();
            
            // Insert order (use 0 for guest users, or actual user_id if logged in)
            $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
            
            // Check if payment columns exist before using them
            $stmt = $pdo->prepare("DESCRIBE orders");
            $stmt->execute();
            $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            $has_payment_columns = in_array('payment_number', $columns) && in_array('transaction_id', $columns);
            
            if ($has_payment_columns) {
                // Full insert with payment details
                $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, shipping_address, city, phone, payment_method, payment_number, transaction_id, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
                $stmt->execute([$user_id, $total, $address, $city, $phone, $payment_method, $payment_number, $transaction_id]);
            } else {
                // Insert without payment details (for backward compatibility)
                $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, shipping_address, city, phone, payment_method, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
                $stmt->execute([$user_id, $total, $address, $city, $phone, $payment_method]);
            }
            
            $order_id = $pdo->lastInsertId();
            
            // Insert order items
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            error_log("Checkout - Inserting order items: " . print_r($cart_items, true));
            foreach ($cart_items as $item) {
                error_log("Checkout - Inserting item: " . print_r($item, true));
                $stmt->execute([$order_id, $item['id'], $item['quantity'], $item['price']]);
            }
            
            // Commit transaction
            $pdo->commit();
            
            // Clear cart
            unset($_SESSION['cart']);
            
            // Redirect to order success page
            header('Location: order_success.php?id=' . $order_id);
            exit;
            
        } catch (PDOException $e) {
            // Rollback transaction
            $pdo->rollBack();
            $errors[] = "Error processing order: " . $e->getMessage();
        }
    }
}

// Include header after all PHP processing
include 'includes/header.php';
?>

<!-- Page Header -->
<div class="page-header py-5 position-relative overflow-hidden" style="background: linear-gradient(135deg, #6F4E37 0%, #8B4513 50%, #A67C52 100%);">
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="text-white">
                    <h1 class="display-4 fw-bold mb-3">
                        <i class="fas fa-shopping-cart me-3"></i>Complete Your Order
                    </h1>
                    <p class="lead mb-4">Fresh coffee is just a few steps away. Fill in your details and choose your preferred payment method.</p>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb bg-transparent">
                            <li class="breadcrumb-item"><a href="index.php" class="text-white">Home</a></li>
                            <li class="breadcrumb-item"><a href="cart.php" class="text-white">Cart</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">Checkout</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="col-lg-4 text-center">
                <div class="coffee-bean-animation">
                    <i class="fas fa-coffee fa-5x text-white opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <!-- Decorative coffee beans -->
    <div class="position-absolute top-0 end-0 opacity-10">
        <i class="fas fa-coffee fa-2x" style="transform: rotate(15deg);"></i>
    </div>
    <div class="position-absolute bottom-0 start-0 opacity-10">
        <i class="fas fa-coffee fa-2x" style="transform: rotate(-15deg);"></i>
    </div>
</div>

<style>
/* Coffee-themed checkout styles */
.checkout-section {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    min-height: 100vh;
}

.checkout-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(111, 78, 55, 0.1);
    overflow: hidden;
}

.checkout-card .card-header {
    background: linear-gradient(135deg, #6F4E37 0%, #8B4513 100%);
    color: white;
    border: none;
    padding: 20px;
}

.checkout-card .card-body {
    padding: 30px;
}

.form-control:focus {
    border-color: #6F4E37;
    box-shadow: 0 0 0 0.2rem rgba(111, 78, 55, 0.25);
}

.form-label {
    font-weight: 600;
    color: #6F4E37;
    margin-bottom: 8px;
}

.payment-method-card {
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 15px;
    margin-bottom: 15px;
    transition: all 0.3s ease;
    cursor: pointer;
}

.payment-method-card:hover {
    border-color: #6F4E37;
    box-shadow: 0 5px 15px rgba(111, 78, 55, 0.1);
}

.payment-method-card.selected {
    border-color: #6F4E37;
    background: linear-gradient(135deg, rgba(111, 78, 55, 0.05) 0%, rgba(139, 69, 19, 0.05) 100%);
}

.payment-method-card .form-check-input:checked {
    background-color: #6F4E37;
    border-color: #6F4E37;
}

.order-summary-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(111, 78, 55, 0.1);
    position: sticky;
    top: 20px;
}

.order-summary-card .card-header {
    background: linear-gradient(135deg, #6F4E37 0%, #8B4513 100%);
    color: white;
    border: none;
    border-radius: 15px 15px 0 0;
}

.coffee-divider {
    height: 2px;
    background: linear-gradient(90deg, #6F4E37 0%, #8B4513 50%, #A67C52 100%);
    margin: 20px 0;
}

.btn-primary {
    background: linear-gradient(135deg, #6F4E37 0%, #8B4513 100%);
    border: none;
    border-radius: 25px;
    padding: 12px 30px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(111, 78, 55, 0.3);
    background: linear-gradient(135deg, #8B4513 0%, #6F4E37 100%);
}

.payment-details-card {
    border: 2px solid #6F4E37;
    border-radius: 15px;
    overflow: hidden;
}

.payment-details-card .card-header {
    background: linear-gradient(135deg, #6F4E37 0%, #8B4513 100%);
    color: white;
    border: none;
}

.cart-item {
    border-bottom: 1px solid #e9ecef;
    padding: 15px 0;
}

.cart-item:last-child {
    border-bottom: none;
}

.cart-item img {
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.step-indicator {
    display: flex;
    justify-content: center;
    margin-bottom: 30px;
}

.step {
    display: flex;
    align-items: center;
    margin: 0 10px;
}

.step-number {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #e9ecef;
    color: #6c757d;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    margin-right: 10px;
}

.step.active .step-number {
    background: linear-gradient(135deg, #6F4E37 0%, #8B4513 100%);
    color: white;
}

.step.completed .step-number {
    background: #28a745;
    color: white;
}

.coffee-bean-animation {
    animation: float 3s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

.alert {
    border-radius: 10px;
    border: none;
}

.alert-danger {
    background: linear-gradient(135deg, rgba(220, 53, 69, 0.1) 0%, rgba(220, 53, 69, 0.05) 100%);
    color: #721c24;
    border-left: 4px solid #dc3545;
}

.alert-info {
    background: linear-gradient(135deg, rgba(23, 162, 184, 0.1) 0%, rgba(23, 162, 184, 0.05) 100%);
    color: #0c5460;
    border-left: 4px solid #17a2b8;
}

/* Enhanced Order Summary Styles */
.cart-items-preview {
    background: linear-gradient(135deg, rgba(111, 78, 55, 0.03) 0%, rgba(139, 69, 19, 0.03) 100%);
    border-radius: 10px;
    padding: 15px;
    border: 1px solid rgba(111, 78, 55, 0.1);
}

.cart-items-list {
    padding-right: 5px;
}

.cart-items-list::-webkit-scrollbar {
    width: 6px;
}

.cart-items-list::-webkit-scrollbar-track {
    background: rgba(111, 78, 55, 0.1);
    border-radius: 3px;
}

.cart-items-list::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #6F4E37 0%, #8B4513 100%);
    border-radius: 3px;
}

.cart-items-list::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #8B4513 0%, #6F4E37 100%);
}

.cart-item-summary {
    transition: all 0.3s ease;
}

.cart-item-summary:hover {
    background: rgba(111, 78, 55, 0.08) !important;
    transform: translateX(5px);
}

.shipping-promotion {
    border-radius: 8px;
    border: none;
    font-size: 0.85rem;
}

.total-section {
    background: linear-gradient(135deg, rgba(111, 78, 55, 0.05) 0%, rgba(139, 69, 19, 0.05) 100%);
    border-radius: 10px;
    padding: 15px;
    border: 1px solid rgba(111, 78, 55, 0.1);
}

.order-benefits {
    background: rgba(40, 167, 69, 0.05);
    border-radius: 8px;
    padding: 12px;
    border: 1px solid rgba(40, 167, 69, 0.1);
}

.payment-method-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #6F4E37 0%, #8B4513 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    cursor: pointer;
}

.payment-method-icon:hover {
    transform: scale(1.1);
    box-shadow: 0 2px 10px rgba(111, 78, 55, 0.3);
}

.checkout-cta {
    text-align: center;
}

.checkout-cta .btn-lg {
    padding: 15px 20px;
    font-weight: 600;
    border-radius: 25px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .checkout-card .card-body {
        padding: 20px;
    }
    
    .order-summary-card {
        position: relative;
        margin-top: 20px;
    }
    
    .cart-item-summary {
        font-size: 0.85rem;
    }
    
    .total-section h3 {
        font-size: 1.5rem;
    }
}
</style>

<!-- Checkout Section -->
<section class="checkout-section py-5">
    <div class="container">
        <!-- Step Indicator -->
        <div class="step-indicator">
            <div class="step completed">
                <div class="step-number">1</div>
                <span class="d-none d-md-inline">Cart</span>
            </div>
            <div class="step active">
                <div class="step-number">2</div>
                <span class="d-none d-md-inline">Checkout</span>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <span class="d-none d-md-inline">Complete</span>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-8 mb-4 mb-lg-0">
                <div class="checkout-card">
                    <div class="card-header">
                        <h4 class="mb-0">
                            <i class="fas fa-user-circle me-2"></i>
                            Billing Information
                        </h4>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-exclamation-triangle me-3 mt-1"></i>
                                    <div>
                                        <strong>Please fix the following errors:</strong>
                                        <ul class="mb-0 mt-2">
                                            <?php foreach ($errors as $error): ?>
                                                <li><?php echo htmlspecialchars($error); ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="checkout.php" id="checkoutForm">
                            <!-- Personal Information -->
                            <div class="mb-4">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-user me-2"></i>Personal Information
                                </h6>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label">
                                            <i class="fas fa-signature me-1 text-muted"></i>Full Name *
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            <input type="text" class="form-control" id="name" name="name" required
                                                   value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>"
                                                   placeholder="Enter your full name">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">
                                            <i class="fas fa-envelope me-1 text-muted"></i>Email Address *
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                            <input type="email" class="form-control" id="email" name="email" required
                                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                                                   placeholder="your.email@example.com">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Contact Information -->
                            <div class="mb-4">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-phone me-2"></i>Contact Information
                                </h6>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">
                                            <i class="fas fa-phone me-1 text-muted"></i>Phone Number *
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                            <input type="tel" class="form-control" id="phone" name="phone" required
                                                   value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>"
                                                   placeholder="01XXXXXXXXX">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="city" class="form-label">
                                            <i class="fas fa-city me-1 text-muted"></i>City *
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                            <select class="form-select" id="city" name="city" required onchange="updateShipping()">
                                                <option value="">Select City</option>
                                                <option value="Dhaka" <?php echo (isset($_POST['city']) && $_POST['city'] === 'Dhaka') ? 'selected' : ''; ?>>Dhaka (Inside Dhaka)</option>
                                                <option value="Gazipur" <?php echo (isset($_POST['city']) && $_POST['city'] === 'Gazipur') ? 'selected' : ''; ?>>Gazipur</option>
                                                <option value="Narayanganj" <?php echo (isset($_POST['city']) && $_POST['city'] === 'Narayanganj') ? 'selected' : ''; ?>>Narayanganj</option>
                                                <option value="Chattogram" <?php echo (isset($_POST['city']) && $_POST['city'] === 'Chattogram') ? 'selected' : ''; ?>>Chattogram</option>
                                                <option value="Khulna" <?php echo (isset($_POST['city']) && $_POST['city'] === 'Khulna') ? 'selected' : ''; ?>>Khulna</option>
                                                <option value="Rajshahi" <?php echo (isset($_POST['city']) && $_POST['city'] === 'Rajshahi') ? 'selected' : ''; ?>>Rajshahi</option>
                                                <option value="Sylhet" <?php echo (isset($_POST['city']) && $_POST['city'] === 'Sylhet') ? 'selected' : ''; ?>>Sylhet</option>
                                                <option value="Barishal" <?php echo (isset($_POST['city']) && $_POST['city'] === 'Barishal') ? 'selected' : ''; ?>>Barishal</option>
                                                <option value="Rangpur" <?php echo (isset($_POST['city']) && $_POST['city'] === 'Rangpur') ? 'selected' : ''; ?>>Rangpur</option>
                                                <option value="Mymensingh" <?php echo (isset($_POST['city']) && $_POST['city'] === 'Mymensingh') ? 'selected' : ''; ?>>Mymensingh</option>
                                                <option value="Other" <?php echo (isset($_POST['city']) && $_POST['city'] === 'Other') ? 'selected' : ''; ?>>Other (Outside Dhaka)</option>
                                            </select>
                                        </div>
                                        <small class="text-muted">Select your delivery city</small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Delivery Information -->
                            <div class="mb-4">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-truck me-2"></i>Delivery Information
                                </h6>
                                <div class="mb-3">
                                    <label for="address" class="form-label">
                                        <i class="fas fa-home me-1 text-muted"></i>Delivery Address *
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-home"></i></span>
                                        <textarea class="form-control" id="address" name="address" rows="3" required
                                                  placeholder="Enter your complete delivery address"><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                                    </div>
                                    <small class="text-muted">Where should we deliver your fresh coffee?</small>
                                </div>
                            </div>
                            
                            <!-- Payment Method -->
                            <div class="mb-4">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-credit-card me-2"></i>Payment Method
                                </h6>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <div class="payment-method-card" onclick="selectPaymentMethod('cod')">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cash_on_delivery" required
                                                       <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] == 'cash_on_delivery') ? 'checked' : ''; ?>
                                                       onchange="togglePaymentFields()">
                                                <label class="form-check-label w-100" for="cod">
                                                    <div class="text-center">
                                                        <i class="fas fa-hand-holding-usd fa-2x text-success mb-2"></i>
                                                        <h6 class="mb-1">Cash on Delivery</h6>
                                                        <small class="text-muted">Pay when you receive</small>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="payment-method-card" onclick="selectPaymentMethod('bkash')">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="payment_method" id="bkash" value="bkash"
                                                       <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] == 'bkash') ? 'checked' : ''; ?>
                                                       onchange="togglePaymentFields()">
                                                <label class="form-check-label w-100" for="bkash">
                                                    <div class="text-center">
                                                        <i class="fas fa-mobile-alt fa-2x text-primary mb-2"></i>
                                                        <h6 class="mb-1">bKash</h6>
                                                        <small class="text-muted">Mobile banking</small>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="payment-method-card" onclick="selectPaymentMethod('nagad')">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="payment_method" id="nagad" value="nagad"
                                                       <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] == 'nagad') ? 'checked' : ''; ?>
                                                       onchange="togglePaymentFields()">
                                                <label class="form-check-label w-100" for="nagad">
                                                    <div class="text-center">
                                                        <i class="fas fa-mobile-alt fa-2x text-info mb-2"></i>
                                                        <h6 class="mb-1">Nagad</h6>
                                                        <small class="text-muted">Mobile banking</small>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Payment Details Fields (shown conditionally) -->
                            <div id="paymentDetails" style="display: none;">
                                <div class="payment-details-card">
                                    <div class="card-header">
                                        <h6 class="mb-0">
                                            <i class="fas fa-mobile-alt me-2"></i>
                                            <span id="paymentMethodTitle">Payment Details</span>
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="payment_number" class="form-label">
                                                    <i class="fas fa-phone me-1"></i>
                                                    <span id="paymentNumberLabel">Payment Number</span> *
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                                    <input type="text" class="form-control" id="payment_number" name="payment_number" 
                                                           placeholder="01XXXXXXXXX"
                                                           value="<?php echo isset($_POST['payment_number']) ? htmlspecialchars($_POST['payment_number']) : ''; ?>">
                                                </div>
                                                <small class="text-muted">Enter your bKash/Nagad number</small>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="transaction_id" class="form-label">
                                                    <i class="fas fa-receipt me-1"></i>
                                                    Transaction ID *
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="fas fa-receipt"></i></span>
                                                    <input type="text" class="form-control" id="transaction_id" name="transaction_id" 
                                                           placeholder="Enter transaction ID"
                                                           value="<?php echo isset($_POST['transaction_id']) ? htmlspecialchars($_POST['transaction_id']) : ''; ?>">
                                                </div>
                                                <small class="text-muted">Enter the transaction ID after payment</small>
                                            </div>
                                        </div>
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle me-2"></i>
                                            <strong>Payment Instructions:</strong>
                                            <ol class="mb-0 mt-2">
                                                <li>Send payment to our <strong id="paymentProvider">bKash/Nagad</strong> number: <strong id="paymentNumberDisplay"><?php echo htmlspecialchars($payment_numbers['bkash']); ?></strong></li>
                                                <li>Enter your payment number above</li>
                                                <li>Enter the transaction ID from your payment confirmation</li>
                                                <li>Click "Place Order" to complete your order</li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="coffee-divider"></div>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-shopping-cart me-2"></i>Place Order
                                </button>
                                <a href="cart.php" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Back to Cart
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="order-summary-card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-receipt me-2"></i>
                            Order Summary
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- Cart Items Preview -->
                        <div class="cart-items-preview mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <small class="text-muted fw-bold">YOUR COFFEE SELECTION</small>
                                <span class="badge bg-primary rounded-pill"><?php echo count($cart_items); ?> Items</span>
                            </div>
                            
                            <div class="cart-items-list" style="max-height: 200px; overflow-y: auto;">
                                <?php foreach ($cart_items as $item): ?>
                                    <div class="cart-item-summary d-flex align-items-center mb-2 p-2 rounded" style="background: rgba(111, 78, 55, 0.05);">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-0 small fw-bold text-primary"><?php echo htmlspecialchars($item['name']); ?></h6>
                                            <small class="text-muted">Qty: <?php echo $item['quantity']; ?> × ৳<?php echo number_format($item['price'], 2); ?></small>
                                        </div>
                                        <div class="text-end">
                                            <strong class="text-primary">৳<?php echo number_format($item['total'], 2); ?></strong>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <?php if (count($cart_items) > 5): ?>
                                <div class="text-center mt-2">
                                    <small class="text-muted">Scroll to see all <?php echo count($cart_items); ?> items</small>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="coffee-divider"></div>
                        
                        <!-- Price Breakdown -->
                        <div class="price-breakdown mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-shopping-cart text-muted me-2"></i>
                                    <span class="text-muted">Subtotal</span>
                                </div>
                                <span class="fw-bold">৳<?php echo number_format($subtotal, 2); ?></span>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-truck text-muted me-2"></i>
                                    <span class="text-muted">Delivery Fee</span>
                                </div>
                                <span>
                                    <?php if ($shipping === 0 && $is_first_order): ?>
                                        <span class="badge bg-success rounded-pill">
                                            <i class="fas fa-gift me-1"></i>FIRST ORDER FREE
                                        </span>
                                    <?php elseif ($shipping === 0): ?>
                                        <span class="badge bg-success rounded-pill">
                                            <i class="fas fa-check-circle me-1"></i>FREE
                                        </span>
                                    <?php else: ?>
                                        <span class="fw-bold">৳<?php echo number_format($shipping, 2); ?></span>
                                        <small class="text-muted d-block">
                                            <?php echo ($city === 'Dhaka') ? 'Inside Dhaka' : 'Outside Dhaka'; ?>
                                        </small>
                                    <?php endif; ?>
                                </span>
                            </div>
                            
                            <?php if ($is_first_order): ?>
                                <div class="shipping-promotion alert alert-success py-2 mb-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-gift me-2"></i>
                                        <div>
                                            <small class="fw-bold">🎉 First Order Delivery Free!</small><br>
                                            <small>Enjoy free delivery on your first purchase</small>
                                        </div>
                                    </div>
                                </div>
                            <?php elseif ($shipping > 0): ?>
                                <div class="shipping-promotion alert alert-info py-2 mb-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-truck me-2"></i>
                                        <div>
                                            <small class="fw-bold">Delivery Fee Applied</small><br>
                                            <small>
                                                <?php if ($city === 'Dhaka'): ?>
                                                    Inside Dhaka: ৳80
                                                <?php else: ?>
                                                    Outside Dhaka: ৳150
                                                <?php endif; ?>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="shipping-promotion alert alert-success py-2 mb-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-check-circle me-2"></i>
                                        <div>
                                            <small class="fw-bold">Free Delivery Applied!</small><br>
                                            <small>You saved ৳<?php echo number_format(($city === 'Dhaka') ? 80 : 150); ?> on delivery</small>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="coffee-divider"></div>
                        
                        <!-- Total Section -->
                        <div class="total-section mb-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-1">Total Amount</h5>
                                    <small class="text-muted">Including VAT & Taxes</small>
                                </div>
                                <div class="text-end">
                                    <h3 class="mb-0 text-primary">৳<?php echo number_format($total, 2); ?></h3>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Order Benefits -->
                        <div class="order-benefits mb-4">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-shield-alt text-success me-2"></i>
                                <small class="text-muted">Secure Payment Processing</small>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-box text-success me-2"></i>
                                <small class="text-muted">Fresh Coffee Guaranteed</small>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-undo text-success me-2"></i>
                                <small class="text-muted">7-Day Return Policy</small>
                            </div>
                        </div>
                        
                        <!-- Payment Methods -->
                        <div class="payment-methods mb-4">
                            <small class="text-muted d-block mb-2">ACCEPTED PAYMENT METHODS</small>
                            <div class="d-flex justify-content-center gap-2">
                                <div class="payment-method-icon" title="Cash on Delivery">
                                    <i class="fas fa-hand-holding-usd"></i>
                                </div>
                                <div class="payment-method-icon" title="bKash">
                                    <i class="fas fa-mobile-alt"></i>
                                </div>
                                <div class="payment-method-icon" title="Nagad">
                                    <i class="fas fa-mobile-alt"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="coffee-divider"></div>
                        
                        <!-- Checkout Button -->
                        <div class="checkout-cta">
                            <button type="submit" form="checkoutForm" class="btn btn-primary btn-lg w-100 mb-2">
                                <i class="fas fa-lock me-2"></i>
                                Secure Checkout
                            </button>
                            <small class="text-muted d-block text-center">
                                <i class="fas fa-clock me-1"></i>
                                Estimated delivery: 2-3 business days
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- JavaScript for Payment Field Toggle -->
<script>
// Payment numbers from PHP settings
const paymentNumbers = {
    bkash: '<?php echo htmlspecialchars($payment_numbers['bkash']); ?>',
    nagad: '<?php echo htmlspecialchars($payment_numbers['nagad']); ?>'
};

// First order status
const isFirstOrder = <?php echo $is_first_order ? 'true' : 'false'; ?>;
const currentSubtotal = <?php echo $subtotal; ?>;

function updateShipping() {
    const citySelect = document.getElementById('city');
    const shippingElement = document.getElementById('shipping-amount');
    const totalElement = document.getElementById('total-amount');
    const shippingPromotion = document.querySelector('.shipping-promotion');
    
    if (!citySelect.value) {
        // Reset to initial state
        location.reload();
        return;
    }
    
    let shipping = 0;
    let shippingText = '';
    let promotionHtml = '';
    
    // Check if first order
    if (isFirstOrder) {
        shipping = 0;
        shippingText = '<span class="badge bg-success rounded-pill"><i class="fas fa-gift me-1"></i>FIRST ORDER FREE</span>';
        promotionHtml = `
            <div class="shipping-promotion alert alert-success py-2 mb-3">
                <div class="d-flex align-items-center">
                    <i class="fas fa-gift me-2"></i>
                    <div>
                        <small class="fw-bold">🎉 First Order Delivery Free!</small><br>
                        <small>Enjoy free delivery on your first purchase</small>
                    </div>
                </div>
            </div>
        `;
    } else {
        // Calculate shipping based on city
        const isDhaka = citySelect.value.toLowerCase() === 'dhaka';
        shipping = isDhaka ? 80 : 150;
        
        const cityName = isDhaka ? 'Inside Dhaka' : 'Outside Dhaka';
        shippingText = `<span class="fw-bold">৳${shipping.toFixed(2)}</span>
                         <small class="text-muted d-block">${cityName}</small>`;
        
        promotionHtml = `
            <div class="shipping-promotion alert alert-info py-2 mb-3">
                <div class="d-flex align-items-center">
                    <i class="fas fa-truck me-2"></i>
                    <div>
                        <small class="fw-bold">Delivery Fee Applied</small><br>
                        <small>${cityName}: ৳${shipping}</small>
                    </div>
                </div>
            </div>
        `;
    }
    
    // Update shipping display
    if (shippingElement) {
        shippingElement.innerHTML = shippingText;
    }
    
    // Update promotion
    if (shippingPromotion) {
        shippingPromotion.outerHTML = promotionHtml;
    }
    
    // Update total
    const total = currentSubtotal + shipping;
    if (totalElement) {
        totalElement.textContent = total.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    }
}

function selectPaymentMethod(method) {
    // Remove selected class from all cards
    document.querySelectorAll('.payment-method-card').forEach(card => {
        card.classList.remove('selected');
    });
    
    // Add selected class to clicked card
    event.currentTarget.classList.add('selected');
    
    // Check the radio button
    document.getElementById(method).checked = true;
    
    // Toggle payment fields
    togglePaymentFields();
}

function togglePaymentFields() {
    const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
    const paymentDetails = document.getElementById('paymentDetails');
    const paymentMethodTitle = document.getElementById('paymentMethodTitle');
    const paymentNumberLabel = document.getElementById('paymentNumberLabel');
    const paymentProvider = document.getElementById('paymentProvider');
    const paymentNumberDisplay = document.getElementById('paymentNumberDisplay');
    const paymentNumber = document.getElementById('payment_number');
    const transactionId = document.getElementById('transaction_id');
    
    if (paymentMethod && (paymentMethod.value === 'bkash' || paymentMethod.value === 'nagad')) {
        paymentDetails.style.display = 'block';
        
        if (paymentMethod.value === 'bkash') {
            paymentMethodTitle.textContent = 'bKash Payment Details';
            paymentNumberLabel.textContent = 'bKash Number';
            paymentProvider.textContent = 'bKash';
            paymentNumberDisplay.textContent = paymentNumbers.bkash;
            paymentNumber.placeholder = '01XXXXXXXXX (bKash)';
        } else if (paymentMethod.value === 'nagad') {
            paymentMethodTitle.textContent = 'Nagad Payment Details';
            paymentNumberLabel.textContent = 'Nagad Number';
            paymentProvider.textContent = 'Nagad';
            paymentNumberDisplay.textContent = paymentNumbers.nagad;
            paymentNumber.placeholder = '01XXXXXXXXX (Nagad)';
        }
        
        // Make fields required
        paymentNumber.required = true;
        transactionId.required = true;
    } else {
        paymentDetails.style.display = 'none';
        
        // Make fields optional
        paymentNumber.required = false;
        transactionId.required = false;
        paymentNumber.value = '';
        transactionId.value = '';
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    togglePaymentFields();
    
    // Set initial selected state for payment method cards
    const selectedMethod = document.querySelector('input[name="payment_method"]:checked');
    if (selectedMethod) {
        const card = selectedMethod.closest('.payment-method-card');
        if (card) {
            card.classList.add('selected');
        }
    }
});
</script>

<?php include 'includes/footer.php'; ?>
