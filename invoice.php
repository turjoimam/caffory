<?php
// Start the session
session_start();

// Include database connection
require_once 'config/database.php';

// Set page title
$page_title = "Invoice";
$meta_description = "View your order invoice at CAFFORY";

// Check if order ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: orders.php');
    exit;
}

$order_id = intval($_GET['id']);
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

// Fetch order details
try {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND (user_id = ? OR user_id = 0)");
    $stmt->execute([$order_id, $user_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$order) {
        header('Location: orders.php');
        exit;
    }
    
    // Fetch order items
    $stmt = $pdo->prepare("SELECT oi.*, p.name, p.description, p.image FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
    $stmt->execute([$order_id]);
    $order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Calculate order details
    $subtotal = 0;
    $shipping = 0;
    
    foreach ($order_items as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }
    
    // Calculate shipping based on city
    $city = $order['city'] ?? '';
    $is_dhaka = preg_match('/dhaka/i', $city);
    $shipping = $is_dhaka ? 80 : 150;
    
    // Check if first order
    $is_first_order = false;
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM orders WHERE user_id = ? AND created_at < ? AND status != 'cancelled'");
        $stmt->execute([$order['user_id'], $order['created_at']]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $is_first_order = $result['count'] == 0;
    } catch (Exception $e) {
        $is_first_order = false;
    }
    
    if ($is_first_order) {
        $shipping = 0;
    }
    
    $total = $subtotal + $shipping;
    
} catch (PDOException $e) {
    header('Location: orders.php');
    exit;
}

// Include header
include 'includes/header.php';
?>

<style>
/* Invoice Styles */
.invoice-container {
    background: white;
    max-width: 800px;
    margin: 0 auto;
    padding: 40px;
    box-shadow: 0 0 20px rgba(0,0,0,0.1);
    border-radius: 10px;
    position: relative;
}

.invoice-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #6F4E37 0%, #8B4513 50%, #A67C52 100%);
    border-radius: 10px 10px 0 0;
}

.invoice-header {
    text-align: center;
    margin-bottom: 40px;
    padding-bottom: 20px;
    border-bottom: 2px solid #6F4E37;
}

.invoice-header h1 {
    color: #6F4E37;
    font-size: 2.5rem;
    margin-bottom: 10px;
    font-weight: 700;
}

.invoice-header .company-name {
    font-size: 1.8rem;
    color: #8B4513;
    margin-bottom: 5px;
}

.invoice-header .tagline {
    color: #666;
    font-style: italic;
}

.invoice-details {
    display: flex;
    justify-content: space-between;
    margin-bottom: 30px;
}

.invoice-info {
    flex: 1;
}

.invoice-info h3 {
    color: #6F4E37;
    font-size: 1.2rem;
    margin-bottom: 15px;
    border-bottom: 1px solid #ddd;
    padding-bottom: 5px;
}

.invoice-info p {
    margin-bottom: 8px;
    font-size: 0.95rem;
}

.invoice-info strong {
    color: #333;
    display: inline-block;
    width: 100px;
}

.customer-section, .items-section, .summary-section {
    margin-bottom: 30px;
}

.customer-section h3, .items-section h3, .summary-section h3 {
    color: #6F4E37;
    font-size: 1.2rem;
    margin-bottom: 15px;
    border-bottom: 1px solid #ddd;
    padding-bottom: 5px;
}

.items-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}

.items-table th {
    background: linear-gradient(135deg, #6F4E37 0%, #8B4513 100%);
    color: white;
    padding: 12px;
    text-align: left;
    font-weight: 600;
}

.items-table td {
    padding: 12px;
    border-bottom: 1px solid #eee;
}

.items-table tr:hover {
    background-color: #f9f9f9;
}

.product-name {
    font-weight: 600;
    color: #333;
}

.product-desc {
    color: #666;
    font-size: 0.85rem;
    font-style: italic;
}

.quantity-badge {
    background: #6F4E37;
    color: white;
    padding: 4px 8px;
    border-radius: 15px;
    font-weight: 600;
    text-align: center;
    display: inline-block;
    min-width: 30px;
}

.price {
    font-weight: 600;
    color: #6F4E37;
}

.total-price {
    font-weight: 700;
    color: #6F4E37;
    font-size: 1.1rem;
}

.summary-table {
    width: 300px;
    float: right;
    border-collapse: collapse;
}

.summary-table td {
    padding: 8px;
    border-bottom: 1px solid #eee;
}

.summary-table .total-row {
    background: linear-gradient(135deg, #6F4E37 0%, #8B4513 100%);
    color: white;
    font-weight: 700;
    font-size: 1.1rem;
}

.summary-table .total-row td {
    padding: 12px 8px;
    border: none;
}

.free-delivery {
    background: #28a745;
    color: white;
    padding: 4px 8px;
    border-radius: 15px;
    font-weight: 600;
    font-size: 0.85rem;
}

.payment-section {
    margin-top: 30px;
    padding-top: 20px;
    border-top: 2px solid #6F4E37;
}

.payment-section h3 {
    color: #6F4E37;
    font-size: 1.2rem;
    margin-bottom: 15px;
}

.footer-note {
    text-align: center;
    margin-top: 40px;
    padding-top: 20px;
    border-top: 1px solid #ddd;
    color: #666;
    font-size: 0.9rem;
}

.action-buttons {
    text-align: center;
    margin: 30px 0;
}

.btn-print {
    background: linear-gradient(135deg, #6F4E37 0%, #8B4513 100%);
    color: white;
    padding: 12px 30px;
    border: none;
    border-radius: 25px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
    margin: 0 10px;
}

.btn-print:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(111, 78, 55, 0.3);
}

.btn-download {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    padding: 12px 30px;
    border: none;
    border-radius: 25px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
    margin: 0 10px;
}

.btn-download:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
}

@media print {
            body {
                background: white !important;
                margin: 0 !important;
                padding: 0 !important;
                font-size: 12px !important;
                line-height: 1.2 !important;
                -webkit-print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
            
            * {
                -webkit-print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
            
            .action-buttons {
                display: none !important;
            }
            
            .container {
                padding: 0 !important;
                margin: 0 !important;
                max-width: 100% !important;
                width: 100% !important;
            }
            
            .invoice-container {
                box-shadow: none !important;
                margin: 0 !important;
                padding: 20px !important;
                max-width: 100% !important;
                width: 100% !important;
                border: 1px solid #333 !important;
                background: white !important;
                page-break-inside: avoid !important;
                page-break-after: avoid !important;
                orphans: 0 !important;
                widows: 0 !important;
            }
            
            .btn-print, .btn-download {
                display: none !important;
            }
            
            .invoice-header {
                margin-bottom: 20px !important;
                padding-bottom: 10px !important;
                border-bottom: 2px solid #333 !important;
                text-align: center !important;
                background: white !important;
            }
            
            .invoice-header h1 {
                font-size: 24px !important;
                margin-bottom: 5px !important;
                font-weight: bold !important;
                color: #333 !important;
                background: white !important;
            }
            
            .company-name {
                font-size: 20px !important;
                font-weight: bold !important;
                color: #333 !important;
                margin-bottom: 3px !important;
                background: white !important;
            }
            
            .tagline {
                font-size: 14px !important;
                color: #666 !important;
                font-style: normal !important;
                background: white !important;
            }
            
            .invoice-details {
                display: flex !important;
                justify-content: space-between !important;
                margin-bottom: 20px !important;
                gap: 20px !important;
                background: white !important;
            }
            
            .invoice-info {
                flex: 1 !important;
                padding: 0 !important;
                background: transparent !important;
                border: none !important;
            }
            
            .invoice-info h3 {
                color: #333 !important;
                font-size: 14px !important;
                margin-bottom: 10px !important;
                border-bottom: 1px solid #333 !important;
                padding-bottom: 3px !important;
                font-weight: bold !important;
                background: transparent !important;
            }
            
            .invoice-info p {
                margin-bottom: 5px !important;
                font-size: 12px !important;
                display: block !important;
                color: #333 !important;
                background: white !important;
            }
            
            .invoice-info strong {
                color: #333 !important;
                font-weight: bold !important;
                display: inline-block !important;
                margin-right: 5px !important;
                background: white !important;
            }
            
            .section-title {
                color: #333 !important;
                font-size: 14px !important;
                margin-bottom: 10px !important;
                border-bottom: 1px solid #333 !important;
                padding-bottom: 3px !important;
                font-weight: bold !important;
                background: transparent !important;
            }
            
            .items-section {
                margin-bottom: 20px !important;
                page-break-inside: avoid !important;
            }
            
            .items-table {
                width: 100% !important;
                border-collapse: collapse !important;
                margin-bottom: 15px !important;
                font-size: 12px !important;
                border: 1px solid #333 !important;
                background: white !important;
                page-break-inside: avoid !important;
            }
            
            .items-table th {
                background: #f5f5f5 !important;
                color: #333 !important;
                padding: 8px !important;
                text-align: left !important;
                font-weight: bold !important;
                font-size: 12px !important;
                border: 1px solid #333 !important;
            }
            
            .items-table td {
                padding: 8px !important;
                border: 1px solid #333 !important;
                vertical-align: top !important;
                color: #333 !important;
                background: white !important;
            }
            
            .items-table tr:hover {
                background: transparent !important;
            }
            
            .product-name {
                font-weight: bold !important;
                color: #333 !important;
                font-size: 12px !important;
                margin-bottom: 2px !important;
                background: white !important;
            }
            
            .product-desc {
                color: #666 !important;
                font-size: 10px !important;
                font-style: normal !important;
                line-height: 1.2 !important;
                background: white !important;
            }
            
            .quantity-badge {
                background: transparent !important;
                color: #333 !important;
                padding: 0 !important;
                border-radius: 0 !important;
                font-weight: bold !important;
                text-align: center !important;
                display: block !important;
                min-width: auto !important;
                box-shadow: none !important;
                border: none !important;
            }
            
            .price {
                font-weight: bold !important;
                color: #333 !important;
                font-size: 12px !important;
                text-align: right !important;
                background: white !important;
            }
            
            .total-price {
                font-weight: bold !important;
                color: #333 !important;
                font-size: 12px !important;
                text-align: right !important;
                background: white !important;
            }
            
            .summary-section {
                background: transparent !important;
                padding: 0 !important;
                margin-bottom: 20px !important;
                border: none !important;
                page-break-inside: avoid !important;
            }
            
            .summary-table {
                width: 300px !important;
                float: right !important;
                border-collapse: collapse !important;
                font-size: 12px !important;
                border: 1px solid #333 !important;
                background: white !important;
                page-break-inside: avoid !important;
            }
            
            .summary-table td {
                padding: 8px !important;
                border: 1px solid #333 !important;
                font-size: 12px !important;
                color: #333 !important;
                background: white !important;
            }
            
            .summary-table .total-row {
                background: #f5f5f5 !important;
                color: #333 !important;
                font-weight: bold !important;
                font-size: 12px !important;
            }
            
            .summary-table .total-row td {
                padding: 8px !important;
                border: 1px solid #333 !important;
                background: #f5f5f5 !important;
            }
            
            .free-delivery {
                background: transparent !important;
                color: #333 !important;
                padding: 0 !important;
                border-radius: 0 !important;
                font-weight: bold !important;
                font-size: 12px !important;
                display: block !important;
                box-shadow: none !important;
                border: none !important;
            }
            
            .payment-section {
                margin-top: 15px !important;
                padding-top: 10px !important;
                border-top: 1px solid #333 !important;
                page-break-inside: avoid !important;
            }
            
            .payment-section h3 {
                color: #333 !important;
                font-size: 14px !important;
                margin-bottom: 10px !important;
                font-weight: bold !important;
                background: transparent !important;
            }
            
            .payment-info {
                background: transparent !important;
                padding: 0 !important;
                border: none !important;
            }
            
            .payment-info p {
                margin-bottom: 5px !important;
                font-size: 12px !important;
                color: #333 !important;
                background: white !important;
            }
            
            .footer-note {
                text-align: center !important;
                margin-top: 15px !important;
                padding-top: 10px !important;
                border-top: 1px solid #333 !important;
                color: #666 !important;
                font-size: 10px !important;
                background: transparent !important;
                padding: 10px !important;
                page-break-inside: avoid !important;
            }
            
            .footer-note p {
                margin-bottom: 3px !important;
                font-size: 10px !important;
                color: #666 !important;
                background: white !important;
            }
            
            .watermark {
                display: none !important;
            }
            
            /* Force single page */
            html, body {
                height: auto !important;
                overflow: visible !important;
            }
            
            /* Prevent any page breaks */
            * {
                page-break-inside: avoid !important;
                page-break-before: auto !important;
                page-break-after: auto !important;
                orphans: 0 !important;
                widows: 0 !important;
            }
            
            /* Ensure content fits on one page */
            @page {
                size: A4 !important;
                margin: 1cm !important;
            }
            
            @page :left {
                margin: 1cm !important;
            }
            
            @page :right {
                margin: 1cm !important;
            }
            
            @page :first {
                margin: 1cm !important;
            }
        }

@media (max-width: 768px) {
    .invoice-container {
        padding: 20px;
        margin: 10px;
    }
    
    .invoice-details {
        flex-direction: column;
    }
    
    .summary-table {
        width: 100%;
        float: none;
    }
    
    .action-buttons {
        text-align: center;
    }
    
    .btn-print, .btn-download {
        display: block;
        margin: 10px auto;
        width: 200px;
    }
}
</style>

<!-- Invoice Container -->
<div class="container py-5">
    <div class="invoice-container">
        <!-- Invoice Header -->
        <div class="invoice-header">
            <div class="company-name">CAFFORY</div>
            <div class="tagline">Premium Coffee</div>
            <h1>INVOICE</h1>
        </div>
        
        <!-- Invoice Details -->
        <div class="invoice-details">
            <div class="invoice-info">
                <h3>Invoice Details</h3>
                <p><strong>Invoice #:</strong> <?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></p>
                <p><strong>Date:</strong> <?php echo date('F j, Y', strtotime($order['created_at'])); ?></p>
                <p><strong>Status:</strong> <span style="color: <?php echo $order['status'] == 'delivered' ? '#28a745' : ($order['status'] == 'cancelled' ? '#dc3545' : '#ffc107'); ?>; font-weight: 600;"><?php echo ucfirst($order['status']); ?></span></p>
                <p><strong>Payment:</strong> <?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?></p>
            </div>
            
            <div class="invoice-info">
                <h3>Customer Information</h3>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($order['name'] ?? 'Guest Customer'); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($order['email'] ?? 'Not provided'); ?></p>
                <p><strong>Address:</strong> <?php echo htmlspecialchars($order['shipping_address']); ?></p>
                <p><strong>City:</strong> <?php echo htmlspecialchars($order['city']); ?></p>
            </div>
        </div>
        
        <!-- Order Items -->
        <div class="items-section">
            <h3>Order Details</h3>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th style="text-align: center;">Quantity</th>
                        <th style="text-align: right;">Unit Price</th>
                        <th style="text-align: right;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order_items as $item): ?>
                        <tr>
                            <td>
                                <div class="product-name"><?php echo htmlspecialchars($item['name']); ?></div>
                                <?php if (!empty($item['description'])): ?>
                                    <div class="product-desc"><?php echo htmlspecialchars(substr($item['description'], 0, 100)); ?>...</div>
                                <?php endif; ?>
                            </td>
                            <td style="text-align: center;">
                                <span class="quantity-badge"><?php echo $item['quantity']; ?></span>
                            </td>
                            <td style="text-align: right;" class="price">৳<?php echo number_format($item['price'], 2); ?></td>
                            <td style="text-align: right;" class="total-price">৳<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Order Summary -->
        <div class="summary-section">
            <h3>Order Summary</h3>
            <table class="summary-table">
                <tr>
                    <td>Subtotal:</td>
                    <td style="text-align: right;">৳<?php echo number_format($subtotal, 2); ?></td>
                </tr>
                <tr>
                    <td>Delivery Fee:</td>
                    <td style="text-align: right;">
                        <?php if ($shipping === 0): ?>
                            <span class="free-delivery">FREE</span>
                        <?php else: ?>
                            ৳<?php echo number_format($shipping, 2); ?>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php if ($is_first_order): ?>
                    <tr>
                        <td>First Order Discount:</td>
                        <td style="text-align: right;">-৳<?php echo number_format(($is_dhaka ? 80 : 150), 2); ?></td>
                    </tr>
                <?php endif; ?>
                <tr class="total-row">
                    <td>Total Amount:</td>
                    <td style="text-align: right;">৳<?php echo number_format($total, 2); ?></td>
                </tr>
            </table>
            <div style="clear: both;"></div>
        </div>
        
        <!-- Payment Information -->
        <?php if (!empty($order['payment_number']) || !empty($order['transaction_id'])): ?>
        <div class="payment-section">
            <h3>Payment Information</h3>
            <?php if (!empty($order['payment_number'])): ?>
                <p><strong>Payment Number:</strong> <?php echo htmlspecialchars($order['payment_number']); ?></p>
            <?php endif; ?>
            <?php if (!empty($order['transaction_id'])): ?>
                <p><strong>Transaction ID:</strong> <?php echo htmlspecialchars($order['transaction_id']); ?></p>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        
        <!-- Action Buttons -->
        <div class="action-buttons">
            <button class="btn-print" onclick="window.print()">
                <i class="fas fa-print me-2"></i>Print Invoice
            </button>
            <a href="orders.php" class="btn-download">
                <i class="fas fa-arrow-left me-2"></i>Back to Orders
            </a>
        </div>
        
        <!-- Footer Note -->
        <div class="footer-note">
            <p><strong>Thank you for choosing CAFFORY Premium Coffee!</strong></p>
            <p>This is a computer-generated invoice and does not require a signature.</p>
            <p>For any queries, contact us at: +880 1745 96040 | turjoimam200@gmail.com</p>
            <p>Mohammad Housing Society, Khilkhet, Dhaka</p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
