<?php
// Start the session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include database connection
require_once 'config/database.php';

// Set page title
$page_title = "About Us - CAFFORY";
$meta_description = "Learn about CAFFORY - Bangladesh's premium coffee destination. Our story, mission, and commitment to bringing the world's finest coffee to your home.";

// Include header
include 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <meta name="description" content="<?php echo $meta_description; ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    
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
    <!-- Page Header -->
    <div class="page-header py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 text-center">
                    <h1 class="display-4 fw-bold text-dark">About CAFFORY</h1>
                    <nav aria-label="breadcrumb" class="d-flex justify-content-center">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php" class="text-dark">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">About Us</li>
                        </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- About Section -->
    <section class="about-section py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <h2 class="display-5 fw-bold mb-4 text-dark">Our Story</h2>
                    <p class="lead text-muted mb-4">
                        Founded in 2020, CAFFORY emerged from a simple passion: to bring the world's finest coffee beans to every Bangladeshi home. What started as a small coffee roasting operation has grown into Bangladesh's premier premium coffee destination.
                    </p>
                    <p class="mb-4">
                        Our journey began when our founders, coffee enthusiasts themselves, noticed a gap in the local market for truly premium, freshly roasted coffee beans. While many coffee options existed, none captured the complexity and richness of freshly roasted, single-origin beans that coffee connoisseurs around the world enjoy.
                    </p>
                    <p>
                        Today, CAFFORY stands as a testament to our commitment to quality, freshness, and customer satisfaction. We've built relationships with coffee farmers across Colombia, Ethiopia, Brazil, Guatemala, and Sumatra, ensuring that every bean we source meets our exacting standards for quality and sustainability.
                    </p>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="text-center mb-4">
                        <img src="assets/images/about-caffory.jpg" alt="About CAFFORY" class="img-fluid rounded-3 shadow" style="max-height: 400px;">
                    </div>
                    <div class="text-center mt-4">
                        <h3 class="h4">From Bean to Cup</h3>
                        <p class="text-muted">Our journey from farm to your cup</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="mission-section py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <h2 class="display-4 fw-bold text-dark">Our Mission & Vision</h2>
                    <p class="lead text-muted">Bringing world-class coffee to every Bangladeshi home</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="feature-box text-center p-4">
                        <div class="icon-box mb-3">
                            <i class="fas fa-bullseye fa-3x text-primary"></i>
                        </div>
                        <h4>Quality First</h4>
                        <p>We never compromise on quality. Every bean is carefully selected, freshly roasted, and packaged to preserve its unique characteristics and freshness.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-box text-center p-4">
                        <div class="icon-box mb-3">
                            <i class="fas fa-globe fa-3x text-primary"></i>
                        </div>
                        <h4>Global Sourcing</h4>
                        <p>We work directly with coffee farmers worldwide, ensuring fair trade practices and sustainable farming methods that benefit both farmers and consumers.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-box text-center p-4">
                        <div class="icon-box mb-3">
                            <i class="fas fa-heart fa-3x text-primary"></i>
                        </div>
                        <h4>Customer Focus</h4>
                        <p>Our customers are at the heart of everything we do. We're committed to providing exceptional service and creating memorable coffee experiences.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="values-section py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <h2 class="display-4 fw-bold text-dark">Our Values</h2>
                    <p class="lead text-muted">The principles that guide everything we do</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3 mb-4">
                    <div class="value-card text-center p-4">
                        <div class="value-icon mb-3">
                            <i class="fas fa-leaf fa-2x text-success"></i>
                        </div>
                        <h5>Sustainability</h5>
                        <p>We support sustainable farming practices and environmentally friendly packaging.</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="value-card text-center p-4">
                        <div class="value-icon mb-3">
                            <i class="fas fa-award fa-2x text-warning"></i>
                        </div>
                        <h5>Excellence</h5>
                        <p>We strive for perfection in every aspect of our coffee service.</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="value-card text-center p-4">
                        <div class="value-icon mb-3">
                            <i class="fas fa-users fa-2x text-info"></i>
                        </div>
                        <h5>Community</h5>
                        <p>We're building a community of coffee lovers who appreciate quality and craftsmanship.</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="value-card text-center p-4">
                        <div class="value-icon mb-3">
                            <i class="fas fa-leaf fa-2x text-success"></i>
                        </div>
                        <h5>Innovation</h5>
                        <p>We continuously explore new ways to enhance your coffee experience.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <h2 class="display-4 fw-bold text-dark">Meet Our Team</h2>
                    <p class="lead text-muted">The passionate people behind CAFFORY</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3 mb-4">
                    <div class="team-member text-center">
                        <div class="team-image mb-3">
                            <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Team Member" class="rounded-circle" width="150">
                        </div>
                        <h5>MD. Turjo M. Ahmed</h5>
                        <small class="text-muted">Founder & CEO</small>
                        <p class="small text-muted">Coffee enthusiast with over 15 years of experience in the coffee industry.</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="team-member text-center">
                        <div class="team-image mb-3">
                            <img src="https://randomuser.me/api/portraits/women/28.jpg" alt="Team Member" class="rounded-circle" width="150">
                        </div>
                        <h5>Sarah Rahman</h5>
                        <small class="text-muted">Head of Operations</small>
                        <p class="small text-muted">Ensuring smooth operations and exceptional customer service.</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="team-member text-center">
                        <div class="team-image mb-3">
                            <img src="https://randomuser.me/api/portraits/men/45.jpg" alt="Team Member" class="rounded-circle" width="150">
                        </div>
                        <h5>Ahmed Khan</h5>
                        <small class="text-muted">Head Roaster</small>
                        <p class="small text-muted">Master roaster with expertise in bringing out the best in every bean.</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="team-member text-center">
                        <div class="team-image mb-3">
                            <img src="https://randomuser.me/api/portraits/women/32.jpg" alt="Team Member" class="rounded-circle" width="150">
                        </div>
                        <h5>Fatima Begum</h5>
                        <small class="text-muted">Quality Control</small>
                        <p class="small text-muted">Ensuring every batch meets our quality standards.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section py-5">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 mb-4">
                    <div class="stat-box text-center p-4">
                        <h3 class="h1 fw-bold text-primary">50,000+</h3>
                        <p class="text-muted">Happy Customers</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-box text-center p-4">
                        <h3 class="h1 fw-bold text-primary">15+</h3>
                        <p class="text-muted">Coffee Origins</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-box text-center p-4">
                        <h3 class="h1 fw-bold text-primary">25+</h3>
                        <p class="text-muted">Team Members</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-box text-center p-4">
                        <h3 class="h1 fw-bold text-primary">2020</h3>
                        <p class="text-muted">Founded</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section py-5 bg-primary text-white">
        <div class="container text-center">
            <h2 class="display-4 fw-bold mb-4">Ready to Experience Premium Coffee?</h2>
            <p class="lead mb-4">Join thousands of satisfied customers who've discovered the difference that freshly roasted, single-origin coffee makes.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="products.php" class="btn btn-light btn-lg">Shop Now</a>
                <a href="contact.php" class="btn btn-outline-light btn-lg">Contact Us</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
