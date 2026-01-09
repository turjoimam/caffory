<?php
// Start session
session_start();

// Include database connection
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CAFFORY - Premium Coffee Shop</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/clean-style.css">
    <link rel="stylesheet" href="assets/css/logo.css">
</head>
<body>
    <!-- Header -->
    <?php include 'includes/header.php'; ?>

<style>
.product-image-container {
    width: 100%;
    height: 280px;
    overflow: hidden;
    position: relative;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 12px 12px 0 0;
    display: flex;
    align-items: center;
    justify-content: center;
}

.product-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.product-card:hover .product-image {
    transform: scale(1.05);
}

.product-card {
    transition: all 0.3s ease, box-shadow 0.3s ease;
    border: none;
    border-radius: 12px;
    overflow: hidden;
}

.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

/* Attractive Hero Section Styles */
.hero-section {
    position: relative;
    min-height: 100vh;
    display: flex;
    align-items: center;
    overflow: hidden;
    background: linear-gradient(135deg, #6F4E37 0%, #8B4513 50%, #A67C52 100%);
}

.hero-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,133.3C960,128,1056,96,1152,90.7C1248,85,1344,107,1392,117.3L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat;
    background-size: cover;
    background-position: bottom;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(111, 78, 55, 0.9) 0%, rgba(139, 69, 19, 0.8) 100%);
    z-index: 1;
}

.hero-content {
    position: relative;
    z-index: 2;
    color: white;
}

.hero-badge {
    margin-bottom: 20px;
}

.hero-badge .badge {
    font-size: 0.9rem;
    padding: 8px 16px;
    border-radius: 25px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.hero-title {
    font-size: 3.5rem;
    font-weight: 700;
    line-height: 1.2;
    margin-bottom: 25px;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.text-highlight {
    color: #FFB347;
    font-weight: 800;
    position: relative;
}

.text-highlight::after {
    content: '';
    position: absolute;
    bottom: -5px;
    left: 0;
    width: 100%;
    height: 3px;
    background: #FFB347;
    border-radius: 2px;
}

.hero-subtitle {
    font-size: 1.2rem;
    line-height: 1.6;
    margin-bottom: 30px;
    opacity: 0.9;
    max-width: 500px;
}

.hero-stats {
    display: flex;
    gap: 40px;
    margin-bottom: 35px;
}

.stat-item {
    text-align: center;
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 700;
    color: #FFB347;
    margin-bottom: 5px;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.stat-label {
    font-size: 0.9rem;
    margin-bottom: 0;
    opacity: 0.8;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.hero-buttons {
    display: flex;
    gap: 20px;
    margin-bottom: 40px;
    flex-wrap: wrap;
}

.hero-btn-primary {
    background: linear-gradient(135deg, #FFB347 0%, #D2B48C 100%);
    border: none;
    color: #3C2415;
    font-weight: 700;
    padding: 15px 30px;
    border-radius: 30px;
    text-transform: uppercase;
    letter-spacing: 1px;
    box-shadow: 0 4px 20px rgba(255, 179, 71, 0.3);
    transition: all 0.3s ease;
}

.hero-btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(255, 179, 71, 0.5);
    color: #3C2415;
}

.hero-btn-secondary {
    background: transparent;
    border: 2px solid white;
    color: white;
    font-weight: 600;
    padding: 15px 30px;
    border-radius: 30px;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: all 0.3s ease;
}

.hero-btn-secondary:hover {
    background: white;
    color: #6F4E37;
    transform: translateY(-3px);
}

.hero-features {
    display: flex;
    gap: 30px;
    flex-wrap: wrap;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.9rem;
    opacity: 0.9;
}

.feature-item i {
    font-size: 1.2rem;
}

.hero-image-container {
    position: relative;
    z-index: 2;
}

.hero-image-wrapper {
    position: relative;
    border-radius: 30px;
    overflow: hidden;
    box-shadow: 0 25px 80px rgba(0, 0, 0, 0.4);
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.15), rgba(255, 255, 255, 0.05));
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.25);
    transform: perspective(1000px) rotateY(-5deg);
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.hero-image-wrapper:hover {
    transform: perspective(1000px) rotateY(0deg) scale(1.02);
    box-shadow: 0 30px 100px rgba(0, 0, 0, 0.5);
}

.hero-image {
    width: 100%;
    height: auto;
    display: block;
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    filter: brightness(1.05) contrast(1.1) saturate(1.2);
    mix-blend-mode: multiply;
}

.hero-image-wrapper:hover .hero-image {
    transform: scale(1.05);
    filter: brightness(1.1) contrast(1.15) saturate(1.3);
}

.hero-image-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, 
        rgba(111, 78, 55, 0.2) 0%, 
        rgba(139, 69, 19, 0.1) 25%,
        rgba(166, 124, 82, 0.05) 50%,
        transparent 100%);
    mix-blend-mode: overlay;
    pointer-events: none;
}

.floating-coffee-beans {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
}

.coffee-bean {
    position: absolute;
    font-size: 2rem;
    opacity: 0.6;
    animation: float 6s ease-in-out infinite;
}

.bean-1 {
    top: 10%;
    left: 10%;
    animation-delay: 0s;
}

.bean-2 {
    top: 20%;
    right: 15%;
    animation-delay: 2s;
}

.bean-3 {
    bottom: 20%;
    left: 20%;
    animation-delay: 4s;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(10deg); }
}

.hero-scroll-indicator {
    position: absolute;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 2;
}

.scroll-arrow {
    width: 40px;
    height: 40px;
    border: 2px solid rgba(255, 255, 255, 0.5);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
    animation: bounce 2s infinite;
    cursor: pointer;
    transition: all 0.3s ease;
}

.scroll-arrow:hover {
    border-color: white;
    background: rgba(255, 255, 255, 0.1);
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% { transform: translateX(-50%) translateY(0); }
    40% { transform: translateX(-50%) translateY(-10px); }
    60% { transform: translateX(-50%) translateY(-5px); }
}

/* Responsive Hero Section */
@media (max-width: 768px) {
    .hero-title {
        font-size: 2.5rem;
    }
    
    .hero-subtitle {
        font-size: 1rem;
    }
    
    .hero-stats {
        gap: 20px;
    }
    
    .stat-number {
        font-size: 2rem;
    }
    
    .hero-buttons {
        flex-direction: column;
        align-items: center;
        gap: 15px;
    }
    
    .hero-btn-primary,
    .hero-btn-secondary {
        width: 100%;
        max-width: 300px;
    }
    
    .hero-features {
        justify-content: center;
        gap: 20px;
    }
    
    .coffee-bean {
        font-size: 1.5rem;
    }
}
</style>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-background">
            <div class="hero-overlay"></div>
        </div>
        <div class="container">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <div class="hero-badge">
                            <span class="badge bg-warning text-dark">☕ Premium Quality Coffee</span>
                        </div>
                        <h1 class="hero-title">
                            Experience the <span class="text-highlight">Finest Coffee</span> in Bangladesh
                        </h1>
                        <p class="hero-subtitle">
                            Discover our premium selection of imported coffee beans, carefully sourced from the best coffee-growing regions around the world. From Colombian Supremo to Ethiopian Yirgacheffe, we bring the world's finest coffee to your cup.
                        </p>
                        <div class="hero-stats mb-4">
                            <div class="stat-item">
                                <h3 class="stat-number">10K+</h3>
                                <p class="stat-label">Happy Customers</p>
                            </div>
                            <div class="stat-item">
                                <h3 class="stat-number">50+</h3>
                                <p class="stat-label">Coffee Varieties</p>
                            </div>
                            <div class="stat-item">
                                <h3 class="stat-number">5★</h3>
                                <p class="stat-label">Average Rating</p>
                            </div>
                        </div>
                        <div class="hero-buttons">
                            <a href="products.php" class="btn btn-primary btn-lg hero-btn-primary">
                                <i class="fas fa-coffee me-2"></i>Shop Now
                            </a>
                            <a href="#featured" class="btn btn-outline-light btn-lg hero-btn-secondary">
                                <i class="fas fa-play-circle me-2"></i>Watch Story
                            </a>
                        </div>
                        <div class="hero-features">
                            <div class="feature-item">
                                <i class="fas fa-shipping-fast text-warning"></i>
                                <span>Free Shipping</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-certificate text-warning"></i>
                                <span>Premium Quality</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-award text-warning"></i>
                                <span>Award Winning</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image-container">
                        <div class="hero-image-wrapper">
                            <img src="assets/images/side hero section.jpeg" alt="Premium Coffee" class="hero-image">
                            <div class="hero-image-overlay"></div>
                        </div>
                        <div class="floating-coffee-beans">
                            <div class="coffee-bean bean-1">☕</div>
                            <div class="coffee-bean bean-2">☕</div>
                            <div class="coffee-bean bean-3">☕</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero-scroll-indicator">
            <div class="scroll-arrow">
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section id="featured" class="featured-products py-5">
        <div class="container">
            <div class="section-header">
                <h2>Featured Products</h2>
                <p class="lead">Discover our handpicked selection of premium coffee beans</p>
            </div>
            <div class="row">
                <?php
                // Fetch featured products
                $query = "SELECT * FROM products WHERE discount_price IS NOT NULL ORDER BY RAND() LIMIT 6";
                $stmt = $pdo->query($query);
                
                while ($product = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $discount = (($product['selling_price'] - $product['discount_price']) / $product['selling_price']) * 100;
                    echo '<div class="col-lg-4 col-md-6 mb-4">
                            <div class="card product-card h-100 shadow-sm">
                                <div class="badge bg-danger position-absolute" style="top: 10px; right: 10px; z-index: 10;">' . round($discount) . '% OFF</div>
                                <div class="product-image-container">
                                    <img src="assets/images/products/' . $product['image'] . '" 
                                         class="product-image" 
                                         alt="' . htmlspecialchars($product['name']) . '"
                                         onerror="this.src=\'assets/images/products/default.jpg\'">
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title fw-bold">' . htmlspecialchars($product['name']) . '</h5>
                                    <p class="card-text text-muted small">' . substr($product['description'], 0, 60) . '...</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="text-decoration-line-through text-muted me-2 small">৳' . number_format($product['selling_price'], 2) . '</span>
                                            <span class="fw-bold text-primary fs-5">৳' . number_format($product['discount_price'], 2) . '</span>
                                        </div>
                                        <button class="btn btn-sm btn-primary add-to-cart" 
                                                data-id="' . $product['id'] . '"
                                                data-name="' . htmlspecialchars($product['name']) . '"
                                                data-price="' . $product['selling_price'] . '"
                                                data-image="' . $product['image'] . '">
                                            <i class="fas fa-shopping-cart"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>';
                }
                ?>
            </div>
            <div class="text-center mt-4">
                <a href="products.php" class="btn btn-primary btn-lg hover-lift">
                    <i class="fas fa-th-large me-2"></i>View All Products
                </a>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="why-choose-us py-5">
        <div class="container">
            <div class="section-header">
                <h2>Why Choose CAFFORY?</h2>
                <p class="lead">We're committed to bringing you the best coffee experience</p>
            </div>
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <div class="feature-box p-4 card chocolate-gradient">
                        <div class="icon-box mb-3">
                            <i class="fas fa-coffee fa-3x text-white"></i>
                        </div>
                        <h4 class="text-white">Premium Quality</h4>
                        <p class="text-white">We source only the finest coffee beans from around the world, ensuring exceptional quality in every cup.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-box p-4 card chocolate-gradient">
                        <div class="icon-box mb-3">
                            <i class="fas fa-truck fa-3x text-white"></i>
                        </div>
                        <h4 class="text-white">Fast Delivery</h4>
                        <p class="text-white">Enjoy quick and reliable delivery right to your doorstep across Bangladesh.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-box p-4 card chocolate-gradient">
                        <div class="icon-box mb-3">
                            <i class="fas fa-headset fa-3x text-white"></i>
                        </div>
                        <h4 class="text-white">24/7 Support</h4>
                        <p class="text-white">Our customer support team is always ready to assist you with any questions or concerns.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Custom CSS for Chocolate Feature Boxes -->
    <style>
        .chocolate-gradient {
            background: linear-gradient(135deg, #6F4E37 0%, #8B4513 50%, #A67C52 100%) !important;
            border: none !important;
            box-shadow: 0 8px 25px rgba(111, 78, 55, 0.3) !important;
            transition: all 0.3s ease !important;
            border-radius: 12px !important;
        }
        
        .chocolate-gradient:hover {
            transform: translateY(-8px) !important;
            box-shadow: 0 12px 35px rgba(111, 78, 55, 0.4) !important;
            background: linear-gradient(135deg, #8B4513 0%, #A67C52 50%, #6F4E37 100%) !important;
        }
        
        .chocolate-gradient h4 {
            font-weight: 600 !important;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3) !important;
        }
        
        .chocolate-gradient p {
            font-weight: 400 !important;
            opacity: 0.95 !important;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2) !important;
        }
        
        .chocolate-gradient .icon-box {
            background: rgba(255, 255, 255, 0.1) !important;
            border-radius: 50% !important;
            width: 80px !important;
            height: 80px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            margin: 0 auto 1rem !important;
            backdrop-filter: blur(10px) !important;
            border: 2px solid rgba(255, 255, 255, 0.2) !important;
        }
        
        .chocolate-gradient .icon-box i {
            font-size: 2.5rem !important;
        }
        
        @media (max-width: 768px) {
            .chocolate-gradient {
                margin-bottom: 1.5rem !important;
            }
            
            .chocolate-gradient:hover {
                transform: translateY(-5px) !important;
            }
        }
    </style>

    <!-- Testimonials -->
    <section class="testimonials py-5 bg-light">
        <div class="container">
            <div class="section-header">
                <h2>What Our Customers Say</h2>
                <p class="lead">Real reviews from coffee lovers like you</p>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card p-4 card chocolate-gradient">
                        <div class="d-flex align-items-center mb-3">
                            <img src="https://randomuser.me/api/portraits/women/32.jpg" alt="Customer" class="rounded-circle me-3" width="60">
                            <div>
                                <h5 class="mb-0 text-white">Ayesha Rahman</h5>
                                <div class="text-warning">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <p class="mb-0 text-white">"The Colombian Supremo is absolutely amazing! The flavor is rich and smooth, just like the coffee I had in Bogotá. Will definitely order again!"</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card p-4 card chocolate-gradient">
                        <div class="d-flex align-items-center mb-3">
                            <img src="https://randomuser.me/api/portraits/men/45.jpg" alt="Customer" class="rounded-circle me-3" width="60">
                            <div>
                                <h5 class="mb-0 text-white">Rahim Khan</h5>
                                <div class="text-warning">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <p class="mb-0 text-white">"CAFFORY has completely changed my morning routine! The Ethiopian Yirgacheffe has such a unique flavor profile. Highly recommend!"</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card p-4 card chocolate-gradient">
                        <div class="d-flex align-items-center mb-3">
                            <img src="https://randomuser.me/api/portraits/women/28.jpg" alt="Customer" class="rounded-circle me-3" width="60">
                            <div>
                                <h5 class="mb-0 text-white">Fatima Ahmed</h5>
                                <div class="text-warning">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <p class="mb-0 text-white">"Fast delivery and excellent packaging! The Espresso Blend is perfect for my home espresso machine. Thank you CAFFORY!"</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter -->
    <section class="newsletter py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 text-center">
                    <div class="section-header">
                        <h3>Subscribe to Our Newsletter</h3>
                        <p class="lead">Get the latest updates on new products and upcoming sales</p>
                    </div>
                    <form class="row g-3 justify-content-center">
                        <div class="col-md-8">
                            <input type="email" class="form-control form-control-lg" placeholder="Enter your email">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="fas fa-envelope me-2"></i>Subscribe
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/cart.js"></script>
</body>
</html>
