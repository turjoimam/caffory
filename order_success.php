<?php
// Start the session
session_start();

// Include database connection
require_once 'config/database.php';

// Set page title
$page_title = "Order Successful";
$meta_description = "Your order has been successfully placed at CAFFORY. Thank you for your purchase!";

// Include header
include 'includes/header.php';

// Get order ID from URL
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch order details
$order = null;
$order_items = [];
if ($order_id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$order_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($order) {
        $stmt = $pdo->prepare("SELECT oi.*, p.name, p.image FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
        $stmt->execute([$order_id]);
        $order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>

<!-- Page Header -->
<div class="page-header py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="display-4 fw-bold text-dark">Order Successful!</h1>
                <p class="lead">Thank you for your purchase. Your order has been received.</p>
            </div>
        </div>
    </div>
</div>

<!-- Order Success Section -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-body text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                        </div>
                        <h2 class="mb-3">Thank You!</h2>
                        <p class="text-muted mb-4">Your order has been successfully placed and will be delivered soon.</p>
                        
                        <?php if ($order): ?>
                            <div class="alert alert-success text-start">
                                <h5>Order Details</h5>
                                <p><strong>Order ID:</strong> #<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></p>
                                <p><strong>Order Date:</strong> <?php echo date('F j, Y', strtotime($order['created_at'])); ?></p>
                                <p><strong>Total Amount:</strong> ৳<?php echo number_format($order['total_amount'], 2); ?></p>
                                <p><strong>Payment Method:</strong> <?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?></p>
                                <p><strong>Status:</strong> <span class="badge bg-warning">Pending</span></p>
                            </div>
                            
                            <div class="text-start mb-4">
                                <h5>Order Items:</h5>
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
                                            <?php foreach ($order_items as $item): ?>
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <img src="assets/images/products/<?php echo !empty($item['image']) ? $item['image'] : 'default.jpg'; ?>" 
                                                                 alt="<?php echo htmlspecialchars($item['name']); ?>" 
                                                                 class="img-fluid me-3" style="width: 40px; height: 40px; object-fit: cover;">
                                                            <?php echo htmlspecialchars($item['name']); ?>
                                                        </div>
                                                    </td>
                                                    <td><?php echo $item['quantity']; ?></td>
                                                    <td>৳<?php echo number_format($item['price'], 2); ?></td>
                                                    <td>৳<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                            <div class="text-start mb-4">
                                <h5>Delivery Information</h5>
                                <p><strong>Address:</strong> <?php echo htmlspecialchars($order['shipping_address']); ?></p>
                                <p><strong>City:</strong> <?php echo htmlspecialchars($order['city']); ?></p>
                                <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                            </div>
                        <?php endif; ?>
                        
                        <div class="d-flex justify-content-center gap-3">
                            <a href="index.php" class="btn btn-primary">
                                <i class="fas fa-home me-2"></i>Continue Shopping
                            </a>
                            <a href="orders.php" class="btn btn-outline-primary">
                                <i class="fas fa-list me-2"></i>View Orders
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
