<?php
// Start the session
session_start();

// Include database connection
require_once 'config/database.php';

// Set page title
$page_title = "My Orders";
$meta_description = "View your order history at CAFFORY. Track your orders and view order details.";

// Include header
include 'includes/header.php';

// Initialize variables
$orders = [];
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

// Fetch orders for the user
if ($user_id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Fetch order items for each order
    foreach ($orders as &$order) {
        $stmt = $pdo->prepare("SELECT oi.*, p.name, p.image FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
        $stmt->execute([$order['id']]);
        $order['items'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} else {
    // For guest users, we can't show orders without a user account
    // You might want to implement email-based order lookup for guests
    $guest_orders = [];
    if (isset($_SESSION['guest_orders']) && !empty($_SESSION['guest_orders'])) {
        // Fetch recent orders by phone or email for guest users
        // This is a simplified approach - you might want to implement order lookup by email/phone
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = 0 ORDER BY created_at DESC LIMIT 10");
        $stmt->execute();
        $guest_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($guest_orders as &$order) {
            $stmt = $pdo->prepare("SELECT oi.*, p.name, p.image FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
            $stmt->execute([$order['id']]);
            $order['items'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
}
?>

<!-- Page Header -->
<div class="page-header py-5 position-relative overflow-hidden" style="background: linear-gradient(135deg, #6F4E37 0%, #8B4513 50%, #A67C52 100%);">
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="text-white">
                    <h1 class="display-4 fw-bold mb-3">
                        <i class="fas fa-shopping-bag me-3"></i>My Orders
                    </h1>
                    <p class="lead mb-4">Track your coffee orders and view detailed order history</p>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb bg-transparent">
                            <li class="breadcrumb-item"><a href="index.php" class="text-white">Home</a></li>
                            <li class="breadcrumb-item"><a href="profile.php" class="text-white">Profile</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">My Orders</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="col-lg-4 text-center">
                <div class="coffee-bean-animation">
                    <i class="fas fa-receipt fa-5x text-white opacity-50"></i>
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
/* Enhanced Coffee-themed Orders Styles */
.orders-section {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    min-height: 100vh;
    position: relative;
}

.orders-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="coffee-beans" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse"><circle cx="20" cy="20" r="2" fill="%236F4E37" opacity="0.1"/><circle cx="5" cy="5" r="1" fill="%236F4E37" opacity="0.15"/><circle cx="35" cy="35" r="1.5" fill="%236F4E37" opacity="0.12"/></pattern></defs><rect width="100" height="100" fill="url(%23coffee-beans)"/></svg>');
    opacity: 0.05;
    pointer-events: none;
}

.order-card {
    border: none;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(111, 78, 55, 0.15);
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    background: white;
    position: relative;
}

.order-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #6F4E37 0%, #8B4513 50%, #A67C52 100%);
}

.order-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 50px rgba(111, 78, 55, 0.2);
}

.order-header {
    background: linear-gradient(135deg, rgba(111, 78, 55, 0.08) 0%, rgba(139, 69, 19, 0.08) 100%);
    border-bottom: none;
    padding: 25px;
    position: relative;
}

.order-header::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 25px;
    right: 25px;
    height: 2px;
    background: linear-gradient(90deg, #6F4E37 0%, #8B4513 50%, #A67C52 100%);
}

.order-table {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
}

.order-table thead {
    background: linear-gradient(135deg, rgba(111, 78, 55, 0.15) 0%, rgba(139, 69, 19, 0.15) 100%);
}

.order-table thead th {
    color: #6F4E37;
    font-weight: 700;
    border: none;
    padding: 18px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-size: 0.85rem;
}

.order-table tbody tr {
    border-bottom: 1px solid rgba(111, 78, 55, 0.1);
    transition: all 0.3s ease;
}

.order-table tbody tr:hover {
    background: linear-gradient(135deg, rgba(111, 78, 55, 0.03) 0%, rgba(139, 69, 19, 0.03) 100%);
    transform: translateX(5px);
}

.order-summary {
    background: linear-gradient(135deg, rgba(111, 78, 55, 0.05) 0%, rgba(139, 69, 19, 0.05) 100%);
    border-radius: 15px;
    padding: 25px;
    border: 1px solid rgba(111, 78, 55, 0.1);
    position: relative;
}

.order-summary::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #6F4E37 0%, #8B4513 50%, #A67C52 100%);
    border-radius: 15px 15px 0 0;
}

.coffee-divider {
    height: 2px;
    background: linear-gradient(90deg, #6F4E37 0%, #8B4513 50%, #A67C52 100%);
    margin: 20px 0;
    border-radius: 1px;
}

.coffee-bean-animation {
    animation: float 4s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    25% { transform: translateY(-10px) rotate(-5deg); }
    50% { transform: translateY(-20px) rotate(0deg); }
    75% { transform: translateY(-10px) rotate(5deg); }
}

.product-image {
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
    transition: all 0.3s ease;
    border: 2px solid rgba(111, 78, 55, 0.1);
}

.product-image:hover {
    transform: scale(1.1) rotate(5deg);
    box-shadow: 0 6px 20px rgba(111, 78, 55, 0.25);
}

.status-badge {
    padding: 8px 16px;
    border-radius: 25px;
    font-size: 0.85rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    position: relative;
    overflow: hidden;
}

.status-badge::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.3s ease;
}

.status-badge:hover::before {
    left: 100%;
}

.status-pending {
    background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
    color: #856404;
}

.status-processing {
    background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
    color: #0c5460;
}

.status-shipped {
    background: linear-gradient(135deg, #6f42c1 0%, #5a32a3 100%);
    color: #4a148c;
}

.status-delivered {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: #155724;
}

.status-cancelled {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
    color: #721c24;
}

.quantity-badge {
    background: linear-gradient(135deg, #6F4E37 0%, #8B4513 100%);
    color: white;
    padding: 6px 12px;
    border-radius: 15px;
    font-weight: 600;
    font-size: 0.85rem;
    box-shadow: 0 2px 8px rgba(111, 78, 55, 0.2);
}

.price-display {
    font-weight: 700;
    color: #6F4E37;
    font-size: 1.1rem;
}

.total-display {
    font-weight: 800;
    color: #6F4E37;
    font-size: 1.5rem;
    text-shadow: 0 2px 4px rgba(111, 78, 55, 0.1);
}

.free-delivery-badge {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    padding: 8px 16px;
    border-radius: 25px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.2);
}

.action-buttons {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.btn-custom {
    border-radius: 25px;
    padding: 10px 20px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.btn-custom::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.3s ease;
}

.btn-custom:hover::before {
    left: 100%;
}

.btn-outline-primary {
    border: 2px solid #6F4E37;
    color: #6F4E37;
}

.btn-outline-primary:hover {
    background: linear-gradient(135deg, #6F4E37 0%, #8B4513 100%);
    border-color: #6F4E37;
    color: white;
    transform: translateY(-2px);
}

.btn-outline-success {
    border: 2px solid #28a745;
    color: #28a745;
}

.btn-outline-success:hover {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    border-color: #28a745;
    color: white;
    transform: translateY(-2px);
}

.btn-outline-danger {
    border: 2px solid #dc3545;
    color: #dc3545;
}

.btn-outline-danger:hover {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
    border-color: #dc3545;
    color: white;
    transform: translateY(-2px);
}

/* Empty State Styles */
.empty-state {
    text-align: center;
    padding: 80px 20px;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(248, 249, 250, 0.9) 100%);
    border-radius: 20px;
    border: 2px dashed rgba(111, 78, 55, 0.2);
}

.empty-state-icon {
    font-size: 120px;
    color: #6F4E37;
    opacity: 0.3;
    margin-bottom: 30px;
    animation: float 3s ease-in-out infinite;
}

/* Responsive Design */
@media (max-width: 768px) {
    .order-card {
        margin-bottom: 20px;
    }
    
    .order-header {
        padding: 20px;
    }
    
    .order-summary {
        padding: 20px;
    }
    
    .action-buttons {
        flex-direction: column;
        align-items: stretch;
    }
    
    .btn-custom {
        width: 100%;
        margin-bottom: 10px;
    }
    
    .product-image {
        width: 30px;
        height: 30px;
    }
}
</style>

<!-- Orders Section -->
<section class="orders-section py-5">
    <div class="container">
        <?php if ($user_id > 0): ?>
            <!-- Logged-in user orders -->
            <?php if (!empty($orders)): ?>
                <?php foreach ($orders as $order): ?>
                    <!-- Calculate order details -->
                    <?php
                    $subtotal = 0;
                    $shipping = 0;
                    
                    // Calculate subtotal from order items
                    foreach ($order['items'] as $item) {
                        $subtotal += $item['price'] * $item['quantity'];
                    }
                    
                    // Calculate shipping based on city
                    $city = $order['city'] ?? '';
                    $is_dhaka = preg_match('/dhaka/i', $city);
                    $shipping = $is_dhaka ? 80 : 150;
                    
                    // Check if this was first order (simple check - you might want to improve this)
                    $is_first_order = false;
                    try {
                        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM orders WHERE user_id = ? AND created_at < ? AND status != 'cancelled'");
                        $stmt->execute([$order['user_id'], $order['created_at']]);
                        $result = $stmt->fetch(PDO::FETCH_ASSOC);
                        $is_first_order = $result['count'] == 0;
                    } catch (Exception $e) {
                        $is_first_order = false;
                    }
                    
                    // If first order, shipping was free
                    if ($is_first_order) {
                        $shipping = 0;
                    }
                    
                    $total = $subtotal + $shipping;
                    ?>
                    
                    <div class="order-card">
                        <div class="order-header">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h4 class="mb-1">
                                        <i class="fas fa-receipt me-2"></i>
                                        Order #<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?>
                                    </h4>
                                    <p class="text-muted mb-0">
                                        <i class="fas fa-calendar me-1"></i>
                                        <?php echo date('F j, Y \a\t g:i A', strtotime($order['created_at'])); ?>
                                    </p>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <span class="status-badge status-<?php echo $order['status']; ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                    <p class="mb-0 mt-2">
                                        <strong>Total: ৳<?php echo number_format($order['total_amount'], 2); ?></strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card-body p-4">
                            <!-- Order Items Table -->
                            <div class="order-table mb-4">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th class="text-center">Quantity</th>
                                            <th class="text-end">Unit Price</th>
                                            <th class="text-end">Item Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($order['items'] as $item): ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="assets/images/products/<?php echo !empty($item['image']) ? $item['image'] : 'default.jpg'; ?>" 
                                                             alt="<?php echo htmlspecialchars($item['name']); ?>" 
                                                             class="product-image me-3">
                                                        <div>
                                                            <h6 class="mb-0 fw-bold text-primary"><?php echo htmlspecialchars($item['name']); ?></h6>
                                                            <small class="text-muted">Premium Coffee Product</small>
                                                            <?php if (!empty($item['description'])): ?>
                                                                <small class="text-muted d-block mt-1"><?php echo htmlspecialchars(substr($item['description'], 0, 50)) ?>...</small>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <span class="quantity-badge"><?php echo $item['quantity']; ?></span>
                                                </td>
                                                <td class="text-end">
                                                    <span class="price-display">৳<?php echo number_format($item['price'], 2); ?></span>
                                                </td>
                                                <td class="text-end">
                                                    <strong class="total-display">৳<?php echo number_format($item['price'] * $item['quantity'], 2); ?></strong>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Order Summary -->
                            <div class="order-summary">
                                <h6 class="mb-4">
                                    <i class="fas fa-calculator me-2"></i>
                                    <span class="text-decoration-underline">Order Summary</span>
                                </h6>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <span class="text-muted">
                                                <i class="fas fa-shopping-cart me-2"></i>
                                                Subtotal
                                            </span>
                                            <span class="fw-bold price-display">৳<?php echo number_format($subtotal, 2); ?></span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <span class="text-muted">
                                                <i class="fas fa-truck me-2"></i>
                                                Delivery Fee
                                            </span>
                                            <span>
                                                <?php if ($shipping === 0): ?>
                                                    <span class="free-delivery-badge">
                                                        <i class="fas fa-gift me-1"></i>
                                                        FREE
                                                    </span>
                                                <?php else: ?>
                                                    <span class="fw-bold">৳<?php echo number_format($shipping, 2); ?></span>
                                                    <small class="text-muted d-block">
                                                        <?php echo $is_dhaka ? '🏙️ Inside Dhaka' : '🌍 Outside Dhaka'; ?>
                                                    </small>
                                                <?php endif; ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <?php if ($is_first_order): ?>
                                        <div class="alert alert-success py-3 mb-3">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-gift me-3"></i>
                                                <div class="flex-grow-1">
                                                    <strong>🎉 First Order Delivery Free!</strong>
                                                    <small class="d-block mt-1">You saved ৳<?php echo number_format(($is_dhaka ? 80 : 150), 2); ?> on delivery</small>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="coffee-divider"></div>
                                    
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="mb-0">Total Amount</h5>
                                            <small class="text-muted">Including VAT & Taxes</small>
                                        </div>
                                        <div class="text-end">
                                            <h3 class="mb-0 total-display">৳<?php echo number_format($total, 2); ?></h3>
                                        </div>
                                    </div>
                                </div>
                            
                            <!-- Delivery & Payment Info -->
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <h6 class="mb-3">
                                        <i class="fas fa-truck me-2"></i>Delivery Information
                                    </h6>
                                    <p class="mb-2"><strong>Address:</strong></p>
                                    <p class="text-muted mb-0"><?php echo htmlspecialchars($order['shipping_address']); ?></p>
                                    <p class="mb-2"><strong>City:</strong> <?php echo htmlspecialchars($order['city']); ?></p>
                                    <p class="mb-0"><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="mb-3">
                                        <i class="fas fa-credit-card me-2"></i>Payment Information
                                    </h6>
                                    <p class="mb-2"><strong>Method:</strong> 
                                        <?php 
                                        $payment_method = ucfirst(str_replace('_', ' ', $order['payment_method']));
                                        echo $payment_method;
                                        ?>
                                    </p>
                                    <?php if (!empty($order['payment_number'])): ?>
                                        <p class="mb-2"><strong>Payment Number:</strong> <?php echo htmlspecialchars($order['payment_number']); ?></p>
                                    <?php endif; ?>
                                    <?php if (!empty($order['transaction_id'])): ?>
                                        <p class="mb-0"><strong>Transaction ID:</strong> <?php echo htmlspecialchars($order['transaction_id']); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="mt-4">
                                <div class="action-buttons">
                                    <button class="btn btn-custom btn-outline-primary" onclick="toggleOrderDetails(<?php echo $order['id']; ?>)">
                                        <i class="fas fa-eye me-2"></i>
                                        View Details
                                    </button>
                                    <?php if ($order['status'] == 'pending'): ?>
                                        <button class="btn btn-custom btn-outline-danger" onclick="cancelOrder(<?php echo $order['id']; ?>)">
                                            <i class="fas fa-times me-2"></i>
                                            Cancel Order
                                        </button>
                                    <?php endif; ?>
                                    <button class="btn btn-custom btn-outline-success" onclick="reorderItems(<?php echo $order['id']; ?>)">
                                        <i class="fas fa-redo me-2"></i>
                                        Reorder
                                    </button>
                                    <a href="invoice.php?id=<?php echo $order['id']; ?>" class="btn btn-custom btn-outline-primary">
                                        <i class="fas fa-download me-2"></i>
                                        Invoice
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-shopping-basket"></i>
                    </div>
                    <h2 class="mb-3">Your Coffee Journey Begins Here!</h2>
                    <p class="text-muted mb-4">You haven't placed any orders yet. Start exploring our premium coffee collection to see your orders here.</p>
                    
                    <div class="d-flex justify-content-center gap-3 mb-4">
                        <a href="products.php" class="btn btn-lg btn-primary">
                            <i class="fas fa-coffee me-2"></i>
                            Browse Coffee
                        </a>
                        <a href="index.php" class="btn btn-lg btn-outline-primary">
                            <i class="fas fa-home me-2"></i>
                            Go Home
                        </a>
                    </div>
                    
                    <!-- Featured Products Preview -->
                    <div class="mt-5">
                        <h4 class="mb-3">Popular Choices</h4>
                        <div class="row justify-content-center">
                            <div class="col-md-3 col-sm-6 mb-3">
                                <div class="card border-0 shadow-sm">
                                    <img src="assets/images/products/colombian.jpg" class="card-img-top" alt="Colombian Coffee">
                                    <div class="card-body text-center">
                                        <h6 class="card-title">Colombian Supremo</h6>
                                        <p class="text-primary fw-bold">৳850</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 mb-3">
                                <div class="card border-0 shadow-sm">
                                    <img src="assets/images/products/ethiopian.jpg" class="card-img-top" alt="Ethiopian Coffee">
                                    <div class="card-body text-center">
                                        <h6 class="card-title">Ethiopian Yirgacheffe</h6>
                                        <p class="text-primary fw-bold">৳920</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 mb-3">
                                <div class="card border-0 shadow-sm">
                                    <img src="assets/images/products/brazilian.jpg" class="card-img-top" alt="Brazilian Coffee">
                                    <div class="card-body text-center">
                                        <h6 class="card-title">Brazilian Santos</h6>
                                        <p class="text-primary fw-bold">৳780</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <!-- Guest user message -->
            <div class="text-center py-5">
                <i class="fas fa-user-lock fa-4x text-muted mb-4"></i>
                <h3>Login Required</h3>
                <p class="text-muted mb-4">Please login to view your order history.</p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="login.php" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt me-2"></i> Login
                    </a>
                    <a href="register.php" class="btn btn-outline-primary">
                        <i class="fas fa-user-plus me-2"></i> Register
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Order Details Modal -->
<div class="modal fade" id="orderDetailsModal" tabindex="-1" aria-labelledby="orderDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="orderDetailsModalLabel">Order Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="orderDetailsContent">
                <!-- Order details will be loaded here -->
            </div>
        </div>
    </div>
</div>

<script>
function toggleOrderDetails(orderId) {
    // Load order details via AJAX
    fetch(`includes/get_order_details.php?id=${orderId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const modal = document.getElementById('orderDetailsModal');
                const content = document.getElementById('orderDetailsContent');
                
                // Build order details HTML
                let html = `
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p><strong>Order ID:</strong> #${String(data.order.id).padStart(6, '0')}</p>
                            <p><strong>Order Date:</strong> ${new Date(data.order.created_at).toLocaleDateString()}</p>
                            <p><strong>Status:</strong> <span class="badge bg-warning">${data.order.status}</span></p>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <p><strong>Total Amount:</strong> ৳${parseFloat(data.order.total_amount).toFixed(2)}</p>
                            <p><strong>Payment Method:</strong> ${data.order.payment_method.replace('_', ' ')}</p>
                        </div>
                    </div>
                    <hr>
                    <h6>Order Items:</h6>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                `;
                
                data.items.forEach(item => {
                    html += `
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="assets/images/products/${item.image || 'default.jpg'}" 
                                         alt="${item.name}" 
                                         class="img-fluid me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                    ${item.name}
                                </div>
                            </td>
                            <td>${item.quantity}</td>
                            <td>৳${parseFloat(item.price).toFixed(2)}</td>
                            <td>৳${(parseFloat(item.price) * item.quantity).toFixed(2)}</td>
                        </tr>
                    `;
                });
                
                html += `
                            </tbody>
                        </table>
                    </div>
                    <hr>
                    <h6>Delivery Information:</h6>
                    <p><strong>Address:</strong> ${data.order.shipping_address}</p>
                    <p><strong>City:</strong> ${data.order.city}</p>
                    <p><strong>Phone:</strong> ${data.order.phone}</p>
                `;
                
                content.innerHTML = html;
                
                // Show modal
                const modalInstance = new bootstrap.Modal(modal);
                modalInstance.show();
            } else {
                alert('Failed to load order details');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while loading order details');
        });
}

function cancelOrder(orderId) {
    if (confirm('Are you sure you want to cancel this order?')) {
        fetch('includes/cancel_order.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `order_id=${orderId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Order cancelled successfully');
                location.reload();
            } else {
                alert('Failed to cancel order: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while cancelling the order');
        });
    }
}
</script>

<?php include 'includes/footer.php'; ?>
