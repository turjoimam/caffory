<?php
// Start the session
session_start();

// Include database connection
require_once 'config/database.php';

// Set page title
$page_title = "Shopping Cart";
$meta_description = "Review your shopping cart at CAFFORY. Update quantities or proceed to checkout.";

// Include header
include 'includes/header.php';

// Initialize variables
$cart_items = [];
$subtotal = 0;
$shipping = 0;
$total = 0;

// Get cart items from session
if (isset($_SESSION['cart']) && !empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    // Debug: Show what's in the session
    error_log("Cart session data: " . print_r($_SESSION['cart'], true));
    
    // Get product details for items in cart
    $product_ids = array_column($_SESSION['cart'], 'id');
    if (!empty($product_ids)) {
        error_log("Product IDs from cart: " . print_r($product_ids, true));
        
        $placeholders = rtrim(str_repeat('?,', count($product_ids)), ',');
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
        $stmt->execute($product_ids);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        error_log("Products from DB: " . print_r($products, true));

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
                
                $cart_items[] = [
                    'id' => $item['id'],
                    'name' => $product['name'],
                    'price' => $item['price'],
                    'original_price' => $product['selling_price'],
                    'quantity' => $item['quantity'],
                    'image' => $product['image'],
                    'total' => $item_total,
                    'stock' => $product['stock']
                ];
            } else {
                error_log("Product not found for ID: " . $item['id']);
            }
        }
        
        error_log("Final cart items: " . print_r($cart_items, true));
        
        // Calculate shipping (example: free shipping over 1000, otherwise 100)
        $shipping = ($subtotal >= 1000 || $subtotal == 0) ? 0 : 100;
        $total = $subtotal + $shipping;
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
                        <i class="fas fa-shopping-cart me-3"></i>Your Shopping Cart
                    </h1>
                    <p class="lead mb-4">Review your premium coffee selection and proceed to checkout for fresh delivery.</p>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb bg-transparent">
                            <li class="breadcrumb-item"><a href="index.php" class="text-white">Home</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">Shopping Cart</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="col-lg-4 text-center">
                <div class="coffee-bean-animation">
                    <i class="fas fa-shopping-basket fa-5x text-white opacity-50"></i>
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
/* Coffee-themed cart styles */
.cart-section {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    min-height: 100vh;
}

.cart-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(111, 78, 55, 0.1);
    overflow: hidden;
}

.cart-card .card-header {
    background: linear-gradient(135deg, #6F4E37 0%, #8B4513 100%);
    color: white;
    border: none;
    padding: 20px;
}

.cart-table {
    background: white;
    border-radius: 10px;
    overflow: hidden;
}

.cart-table thead {
    background: linear-gradient(135deg, rgba(111, 78, 55, 0.1) 0%, rgba(139, 69, 19, 0.1) 100%);
}

.cart-table thead th {
    color: #6F4E37;
    font-weight: 600;
    border: none;
    padding: 15px;
}

.cart-item {
    border-bottom: 1px solid #f0f0f0;
    transition: all 0.3s ease;
}

.cart-item:hover {
    background-color: rgba(111, 78, 55, 0.02);
}

.cart-item-image {
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.cart-item-image:hover {
    transform: scale(1.05);
}

.quantity-controls {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    background: #f8f9fa;
    border-radius: 25px;
    padding: 5px;
    border: 2px solid #e9ecef;
}

.quantity-btn {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    border: none;
    background: linear-gradient(135deg, #6F4E37 0%, #8B4513 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
}

.quantity-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 2px 10px rgba(111, 78, 55, 0.3);
}

.quantity-input {
    width: 50px;
    text-align: center;
    border: none;
    background: transparent;
    font-weight: 600;
    color: #6F4E37;
}

.remove-btn {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    border: none;
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
}

.remove-btn:hover {
    transform: scale(1.1) rotate(90deg);
    box-shadow: 0 2px 10px rgba(220, 53, 69, 0.3);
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

.btn-outline-primary {
    border: 2px solid #6F4E37;
    color: #6F4E37;
    border-radius: 25px;
    padding: 12px 30px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-outline-primary:hover {
    background: linear-gradient(135deg, #6F4E37 0%, #8B4513 100%);
    border-color: #6F4E37;
    transform: translateY(-2px);
}

.empty-cart {
    text-align: center;
    padding: 60px 20px;
}

.empty-cart-icon {
    font-size: 100px;
    color: #6F4E37;
    opacity: 0.3;
    margin-bottom: 30px;
}

.coffee-bean-animation {
    animation: float 3s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

.cart-item-name {
    color: #6F4E37;
    font-weight: 600;
    margin-bottom: 5px;
}

.cart-item-price {
    color: #6F4E37;
    font-weight: 500;
}

.cart-item-total {
    color: #6F4E37;
    font-weight: 600;
    font-size: 1.1rem;
}

.discount-badge {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 600;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .cart-table {
        font-size: 0.9rem;
    }
    
    .cart-item-image {
        max-width: 40px;
        max-height: 40px;
    }
    
    .order-summary-card {
        position: relative;
        margin-top: 20px;
    }
    
    .quantity-controls {
        transform: scale(0.9);
    }
}
</style>

<!-- Cart Section -->
<section class="cart-section py-5">
    <div class="container">
        <?php if (!empty($cart_items)): ?>
            <div class="row">
                <div class="col-lg-8 mb-4 mb-lg-0">
                    <div class="cart-card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-shopping-basket me-2"></i>
                                Your Coffee Selection
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table cart-table align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width: 5%;"></th>
                                            <th style="width: 45%;">Product</th>
                                            <th class="text-center" style="width: 15%;">Price</th>
                                            <th class="text-center" style="width: 20%;">Quantity</th>
                                            <th class="text-end" style="width: 15%;">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        error_log("Cart display - cart_items array: " . print_r($cart_items, true));
                                        foreach ($cart_items as $index => $item): 
                                            error_log("Cart display - Item $index: " . print_r($item, true));
                                        ?>
                                            <tr class="cart-item" data-id="<?php echo $item['id']; ?>">
                                                <td>
                                                    <button class="remove-btn remove-from-cart" data-id="<?php echo $item['id']; ?>" title="Remove item">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="assets/images/products/<?php echo !empty($item['image']) ? $item['image'] : 'default.jpg'; ?>" 
                                                             alt="<?php echo htmlspecialchars($item['name']); ?>" 
                                                             class="cart-item-image me-3">
                                                        <div>
                                                            <h6 class="cart-item-name mb-1"><?php echo htmlspecialchars($item['name']); ?></h6>
                                                            <small class="text-muted">Premium Coffee</small>
                                                            <?php if ($item['price'] < $item['original_price']): ?>
                                                                <div class="mt-1">
                                                                    <span class="discount-badge">Save ৳<?php echo number_format($item['original_price'] - $item['price'], 2); ?></span>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <div class="cart-item-price">
                                                        ৳<?php echo number_format($item['price'], 2); ?>
                                                        <?php if ($item['price'] < $item['original_price']): ?>
                                                            <br><small class="text-muted"><s>৳<?php echo number_format($item['original_price'], 2); ?></s></small>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <div class="quantity-controls">
                                                        <button class="quantity-btn decrease-qty" data-id="<?php echo $item['id']; ?>">
                                                            <i class="fas fa-minus"></i>
                                                        </button>
                                                        <input type="number" class="quantity-input" value="<?php echo $item['quantity']; ?>" 
                                                               min="1" max="99" data-id="<?php echo $item['id']; ?>" readonly>
                                                        <button class="quantity-btn increase-qty" data-id="<?php echo $item['id']; ?>">
                                                            <i class="fas fa-plus"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                                <td class="text-end">
                                                    <div class="cart-item-total">
                                                        ৳<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="d-flex justify-content-between mt-4">
                                <a href="products.php" class="btn btn-outline-primary">
                                    <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                                </a>
                                <button class="btn btn-outline-secondary update-cart" type="button">
                                    <i class="fas fa-sync-alt me-2"></i>Update Cart
                                </button>
                            </div>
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
                            <!-- Cart Summary -->
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted">Subtotal</span>
                                    <span>৳<span id="subtotal-amount"><?php echo number_format($subtotal, 2); ?></span></span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted">Shipping</span>
                                    <span id="shipping-amount">
                                        <?php if ($shipping > 0): ?>
                                            ৳<?php echo number_format($shipping, 2); ?>
                                        <?php else: ?>
                                            <span class="text-success"><i class="fas fa-check-circle me-1"></i>Free</span>
                                        <?php endif; ?>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="coffee-divider"></div>
                            
                            <!-- Shipping Promotion -->
                            <?php if ($shipping == 0 && $subtotal > 0): ?>
                                <div class="alert alert-success py-2 mb-3">
                                    <i class="fas fa-truck me-2"></i>
                                    <strong>Free Shipping!</strong> You've qualified for free delivery.
                                </div>
                            <?php elseif ($subtotal > 0): ?>
                                <div class="alert alert-info py-2 mb-3">
                                    <i class="fas fa-gift me-2"></i>
                                    Add ৳<?php echo number_format(1000 - $subtotal, 2); ?> more for free shipping!
                                </div>
                            <?php endif; ?>
                            
                            <!-- Total -->
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div>
                                    <h5 class="mb-0">Total</h5>
                                    <small class="text-muted">Including VAT</small>
                                </div>
                                <div>
                                    <h4 class="mb-0 text-primary">৳<span id="total-amount"><?php echo number_format($total, 2); ?></span></h4>
                                </div>
                            </div>
                            
                            <!-- Checkout Button -->
                            <div class="d-grid mb-3">
                                <a href="checkout.php" class="btn btn-primary btn-lg">
                                    <i class="fas fa-shopping-cart me-2"></i>
                                    Proceed to Checkout
                                </a>
                            </div>
                            
                            <!-- Security Badge -->
                            <div class="text-center mb-3">
                                <div class="d-flex justify-content-center align-items-center mb-2">
                                    <i class="fas fa-shield-alt text-success me-2"></i>
                                    <small class="text-muted">Secure Checkout</small>
                                </div>
                                <div class="payment-icons">
                                    <i class="fas fa-credit-card text-muted me-2"></i>
                                    <i class="fas fa-mobile-alt text-muted me-2"></i>
                                    <i class="fas fa-hand-holding-usd text-muted"></i>
                                </div>
                            </div>
                            
                            <div class="coffee-divider"></div>
                            
                            <!-- Continue Shopping -->
                            <div class="text-center">
                                <a href="products.php" class="btn btn-outline-primary">
                                    <i class="fas fa-arrow-left me-2"></i>
                                    Continue Shopping
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-cart">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-6">
                            <div class="empty-cart-icon">
                                <i class="fas fa-shopping-basket"></i>
                            </div>
                            <h2 class="mb-3">Your Cart is Empty</h2>
                            <p class="text-muted mb-4">Looks like you haven't added any premium coffee to your cart yet. Start exploring our amazing collection!</p>
                            
                            <div class="d-flex justify-content-center gap-3 mb-4">
                                <a href="products.php" class="btn btn-primary btn-lg">
                                    <i class="fas fa-coffee me-2"></i>
                                    Browse Coffee
                                </a>
                                <a href="index.php" class="btn btn-outline-primary btn-lg">
                                    <i class="fas fa-home me-2"></i>
                                    Go Home
                                </a>
                            </div>
                            
                            <!-- Featured Products Preview -->
                            <div class="mt-5">
                                <h4 class="mb-3">Popular Choices</h4>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <div class="card border-0 shadow-sm">
                                            <img src="assets/images/products/colombian.jpg" class="card-img-top" alt="Colombian Coffee">
                                            <div class="card-body text-center">
                                                <h6 class="card-title">Colombian Supremo</h6>
                                                <p class="text-primary fw-bold">৳850</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="card border-0 shadow-sm">
                                            <img src="assets/images/products/ethiopian.jpg" class="card-img-top" alt="Ethiopian Coffee">
                                            <div class="card-body text-center">
                                                <h6 class="card-title">Ethiopian Yirgacheffe</h6>
                                                <p class="text-primary fw-bold">৳920</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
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
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Cart JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Update quantity when clicking + or - buttons
    document.querySelectorAll('.increase-qty, .decrease-qty').forEach(button => {
        button.addEventListener('click', function() {
            const input = this.closest('.quantity-controls').querySelector('.quantity-input');
            const currentValue = parseInt(input.value);
            const max = parseInt(input.max);
            
            if (this.classList.contains('increase-qty') && currentValue < max) {
                input.value = currentValue + 1;
                updateItemTotal(this.closest('.cart-item'));
            } else if (this.classList.contains('decrease-qty') && currentValue > 1) {
                input.value = currentValue - 1;
                updateItemTotal(this.closest('.cart-item'));
            }
        });
    });
    
    // Update quantity when input changes
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', function() {
            const value = parseInt(this.value);
            const min = parseInt(this.min);
            const max = parseInt(this.max);
            
            if (value < min) this.value = min;
            if (value > max) this.value = max;
            
            updateItemTotal(this.closest('.cart-item'));
        });
    });
    
    // Update item total
    function updateItemTotal(row) {
        const quantity = parseInt(row.querySelector('.quantity-input').value);
        const priceElement = row.querySelector('.cart-item-price');
        const priceText = priceElement.textContent.replace('৳', '').replace(/,/g, '').trim();
        const price = parseFloat(priceText);
        const total = price * quantity;
        
        const totalElement = row.querySelector('.cart-item-total');
        if (totalElement) {
            totalElement.textContent = '৳' + total.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }
        
        // Update summary
        updateSummary();
    }
    
    // Update summary
    function updateSummary() {
        let subtotal = 0;
        document.querySelectorAll('.cart-item').forEach(row => {
            const totalElement = row.querySelector('.cart-item-total');
            if (totalElement) {
                const totalText = totalElement.textContent.replace('৳', '').replace(/,/g, '').trim();
                const total = parseFloat(totalText);
                subtotal += total;
            }
        });
        
        // Update subtotal
        const subtotalElement = document.getElementById('subtotal-amount');
        if (subtotalElement) {
            subtotalElement.textContent = subtotal.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }
        
        // Calculate shipping
        const shipping = (subtotal >= 1000 || subtotal == 0) ? 0 : 100;
        const shippingElement = document.getElementById('shipping-amount');
        if (shippingElement) {
            if (shipping > 0) {
                shippingElement.innerHTML = '৳' + shipping.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            } else {
                shippingElement.innerHTML = '<span class="text-success"><i class="fas fa-check-circle me-1"></i>Free</span>';
            }
        }
        
        // Update total
        const total = subtotal + shipping;
        const totalElement = document.getElementById('total-amount');
        if (totalElement) {
            totalElement.textContent = total.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }
    }
    
    // Update cart when clicking Update Cart button
    document.querySelector('.update-cart')?.addEventListener('click', function() {
        updateCart();
    });
    
    // Remove item from cart
    document.querySelectorAll('.remove-from-cart').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.dataset.id;
            removeFromCart(productId);
        });
    });
    
    // Update cart function
    function updateCart() {
        const items = [];
        document.querySelectorAll('.cart-item').forEach(row => {
            const id = row.dataset.id;
            const quantity = parseInt(row.querySelector('.quantity-input').value);
            items.push({ id, quantity });
        });
        
        // Send AJAX request to update cart
        fetch('includes/update_cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ items })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.reload(); // Refresh to show updated cart
            } else {
                alert('Failed to update cart. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        });
    }
    
    // Remove from cart function
    function removeFromCart(productId) {
        if (confirm('Are you sure you want to remove this item from your cart?')) {
            fetch('includes/remove_from_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `product_id=${productId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.reload(); // Refresh to show updated cart
                } else {
                    alert('Failed to remove item. Please try again.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            });
        }
    }
    
    // Initialize summary on page load
    updateSummary();
});
</script>

<?php include 'includes/footer.php'; ?>
