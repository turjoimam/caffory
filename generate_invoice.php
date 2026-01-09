<?php
// Start the session
session_start();

// Include database connection
require_once 'config/database.php';

// Check if order ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('HTTP/1.1 400 Bad Request');
    exit('Order ID is required');
}

$order_id = intval($_GET['id']);
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

// Fetch order details
try {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND (user_id = ? OR user_id = 0)");
    $stmt->execute([$order_id, $user_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$order) {
        header('HTTP/1.1 404 Not Found');
        exit('Order not found');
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
    header('HTTP/1.1 500 Internal Server Error');
    exit('Database error: ' . $e->getMessage());
}

// Create PDF using TCPDF
require_once 'vendor/autoload.php';

use TCPDF;

// Create new PDF document
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document information
$pdf->SetCreator('CAFFORY - Premium Coffee');
$pdf->SetAuthor('CAFFORY');
$pdf->SetTitle('Invoice #' . str_pad($order_id, 6, '0', STR_PAD_LEFT));
$pdf->SetSubject('Invoice for Order #' . str_pad($order_id, 6, '0', STR_PAD_LEFT));

// Set margins
$pdf->SetMargins(15, 25, 15);
$pdf->SetHeaderMargin(10);
$pdf->SetFooterMargin(15);

// Set auto page breaks
$pdf->SetAutoPageBreak(TRUE, 25);

// Set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// Add a page
$pdf->AddPage();

// Set font
$pdf->SetFont('helvetica', '', 10);

// Define coffee-themed colors
$primary_color = array(111, 78, 55); // #6F4E37
$secondary_color = array(139, 69, 19); // #8B4513
$accent_color = array(166, 124, 82); // #A67C52

// Header Section
$pdf->SetFillColor($primary_color[0], $primary_color[1], $primary_color[2]);
$pdf->Rect(15, 20, 180, 40, 'F');
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('helvetica', 'B', 24);
$pdf->Cell(100, 20, 'CAFFORY', 0, 0, 'L');
$pdf->SetFont('helvetica', '', 12);
$pdf->Cell(80, 20, 'Premium Coffee', 0, 1, 'R');
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(180, 20, 'INVOICE', 0, 1, 'C');

// Reset colors
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('helvetica', '', 10);

// Invoice Details
$pdf->Ln(10);
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(30, 8, 'Invoice #:', 0, 0, 'L');
$pdf->SetFont('helvetica', '', 12);
$pdf->Cell(50, 8, str_pad($order_id, 6, '0', STR_PAD_LEFT), 0, 0, 'L');
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(30, 8, 'Date:', 0, 0, 'L');
$pdf->SetFont('helvetica', '', 12);
$pdf->Cell(70, 8, date('F j, Y', strtotime($order['created_at'])), 0, 1, 'L');

$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(30, 8, 'Status:', 0, 0, 'L');
$pdf->SetFont('helvetica', '', 12);
$pdf->Cell(50, 8, ucfirst($order['status']), 0, 0, 'L');
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(30, 8, 'Payment:', 0, 0, 'L');
$pdf->SetFont('helvetica', '', 12);
$pdf->Cell(70, 8, ucfirst(str_replace('_', ' ', $order['payment_method'])), 0, 1, 'L');

// Customer Information
$pdf->Ln(15);
$pdf->SetFont('helvetica', 'B', 14);
$pdf->Cell(180, 10, 'Customer Information', 0, 1, 'L');
$pdf->Ln(5);

$pdf->SetFont('helvetica', 'B', 10);
$pdf->Cell(40, 8, 'Name:', 0, 0, 'L');
$pdf->SetFont('helvetica', '', 10);
$pdf->Cell(140, 8, $order['name'] ?? 'Guest Customer', 0, 1, 'L');

$pdf->SetFont('helvetica', 'B', 10);
$pdf->Cell(40, 8, 'Phone:', 0, 0, 'L');
$pdf->SetFont('helvetica', '', 10);
$pdf->Cell(140, 8, $order['phone'], 0, 1, 'L');

$pdf->SetFont('helvetica', 'B', 10);
$pdf->Cell(40, 8, 'Email:', 0, 0, 'L');
$pdf->SetFont('helvetica', '', 10);
$pdf->Cell(140, 8, $order['email'] ?? 'Not provided', 0, 1, 'L');

$pdf->SetFont('helvetica', 'B', 10);
$pdf->Cell(40, 8, 'Address:', 0, 0, 'L');
$pdf->SetFont('helvetica', '', 10);
$pdf->Cell(140, 8, $order['shipping_address'], 0, 1, 'L');

$pdf->SetFont('helvetica', 'B', 10);
$pdf->Cell(40, 8, 'City:', 0, 0, 'L');
$pdf->SetFont('helvetica', '', 10);
$pdf->Cell(140, 8, $order['city'], 0, 1, 'L');

// Order Items Table
$pdf->Ln(15);
$pdf->SetFont('helvetica', 'B', 14);
$pdf->Cell(180, 10, 'Order Details', 0, 1, 'L');
$pdf->Ln(5);

// Table header
$pdf->SetFillColor($primary_color[0], $primary_color[1], $primary_color[2]);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('helvetica', 'B', 10);
$pdf->Cell(80, 10, 'Product', 1, 0, 'C', true);
$pdf->Cell(25, 10, 'Qty', 1, 0, 'C', true);
$pdf->Cell(37.5, 10, 'Price', 1, 0, 'C', true);
$pdf->Cell(37.5, 10, 'Total', 1, 1, 'C', true);

// Table content
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('helvetica', '', 9);

foreach ($order_items as $item) {
    $pdf->Ln(2);
    
    // Product name (multi-line if needed)
    $product_name = $item['name'];
    $pdf->MultiCell(80, 8, $product_name, 1, 'L', false, 0);
    
    // Get current Y position for alignment
    $y = $pdf->GetY();
    
    // Go back to row start for other columns
    $pdf->SetY($y - 8);
    
    // Quantity
    $pdf->Cell(80, 8, '', 0, 0, 'L');
    $pdf->Cell(25, 8, $item['quantity'], 1, 0, 'C');
    
    // Price
    $pdf->Cell(37.5, 8, '৳' . number_format($item['price'], 2), 1, 0, 'C');
    
    // Total
    $pdf->Cell(37.5, 8, '৳' . number_format($item['price'] * $item['quantity'], 2), 1, 1, 'C');
}

// Order Summary
$pdf->Ln(15);
$pdf->SetFont('helvetica', 'B', 14);
$pdf->Cell(180, 10, 'Order Summary', 0, 1, 'L');
$pdf->Ln(5);

$pdf->SetFont('helvetica', '', 10);
$pdf->Cell(142.5, 8, 'Subtotal:', 0, 0, 'R');
$pdf->Cell(37.5, 8, '৳' . number_format($subtotal, 2), 0, 1, 'R');

$pdf->Cell(142.5, 8, 'Delivery Fee:', 0, 0, 'R');
if ($shipping === 0) {
    $pdf->Cell(37.5, 8, 'FREE', 0, 1, 'R');
} else {
    $pdf->Cell(37.5, 8, '৳' . number_format($shipping, 2), 0, 1, 'R');
}

if ($is_first_order) {
    $pdf->SetFont('helvetica', 'I', 8);
    $pdf->Cell(142.5, 8, 'First Order Discount:', 0, 0, 'R');
    $pdf->Cell(37.5, 8, '-৳' . number_format(($is_dhaka ? 80 : 150), 2), 0, 1, 'R');
    $pdf->SetFont('helvetica', '', 10);
}

// Total line
$pdf->Ln(5);
$pdf->SetFillColor($primary_color[0], $primary_color[1], $primary_color[2]);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(142.5, 10, 'Total Amount:', 0, 0, 'R', true);
$pdf->Cell(37.5, 10, '৳' . number_format($total, 2), 0, 1, 'R', true);

// Payment Details
if (!empty($order['payment_number']) || !empty($order['transaction_id'])) {
    $pdf->Ln(15);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->Cell(180, 10, 'Payment Information', 0, 1, 'L');
    $pdf->Ln(5);
    
    $pdf->SetFont('helvetica', '', 10);
    
    if (!empty($order['payment_number'])) {
        $pdf->Cell(40, 8, 'Payment Number:', 0, 0, 'L');
        $pdf->Cell(140, 8, $order['payment_number'], 0, 1, 'L');
    }
    
    if (!empty($order['transaction_id'])) {
        $pdf->Cell(40, 8, 'Transaction ID:', 0, 0, 'L');
        $pdf->Cell(140, 8, $order['transaction_id'], 0, 1, 'L');
    }
}

// Footer
$pdf->Ln(20);
$pdf->SetFont('helvetica', 'I', 8);
$pdf->SetTextColor(128, 128, 128);
$pdf->Cell(180, 8, 'Thank you for choosing CAFFORY Premium Coffee!', 0, 1, 'C');
$pdf->Cell(180, 8, 'This is a computer-generated invoice and does not require a signature.', 0, 1, 'C');
$pdf->Cell(180, 8, 'For any queries, contact us at: +880 1745 96040 | turjoimam200@gmail.com', 0, 1, 'C');

// Output the PDF
$pdf->Output('Invoice_' . str_pad($order_id, 6, '0', STR_PAD_LEFT) . '.pdf', 'D');

?>
