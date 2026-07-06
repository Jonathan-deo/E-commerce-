<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShocBridge - Intelligent Shoe Shopping</title>

    <link rel="stylesheet" href="styles.css">

    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/cfe84b9f64.js" crossorigin="anonymous"></script>
</head>
<body>

    <!-- =================== NAVIGATION =================== -->
    <nav class="navbar">
        <div class="container">

            <div class="logo">
                <a href="index.html">
                    Shoc<i class="fa-solid fa-store"></i>Bridge
                </a>
            </div>

            <ul class="nav-links">
    <li><a href="index.php" class="active">Home</a></li>
    <li><a href="products.php">Products</a></li>
    <li><a href="measurement.php">Measure</a></li>
    <li><a href="dashboard.php">Dashboard</a></li>
    <li><a href="checkout.php">Checkout</a></li>
    <li><a href="cart.php" class="cart-link">Cart <span id="cartCount">0</span></a></li>
 
    <?php if (isset($_SESSION['user_id'])): ?>
    <li><a href="logout.php" style="color: #ff8080; font-weight: bold;">Logout</a></li>
<?php else: ?>
    <li><a href="login.php" style="font-weight: bold;">Login</a></li>
<?php endif; ?>
</ul>

        </div>
    </nav>

    <!-- =================== HERO SECTION =================== -->
    <section class="hero">
        <div class="hero-content">

            <h1>Find Your Perfect Shoe Size</h1>

            <p>
                Intelligent foot measurement technology for the perfect fit every time.
            </p>

            <div class="hero-buttons">
                <a href="measurement.html" class="btn btn-primary">
                    Start Measuring
                </a>

                <a href="products.html" class="btn btn-secondary">
                    Browse Shoes
                </a>
            </div>

        </div>
    </section>

    <!-- =================== FEATURES =================== -->
    <section class="features">

        <div class="container">

            <h2>Why Choose ShocBridge?</h2>

            <div class="features-grid">

                <div class="feature-card">
                    <div class="feature-icon">ðŸ¦¶</div>
                    <h3>Accurate Measurements</h3>
                    <p>
                        Get precise foot measurements using our advanced measurement tool.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">ðŸ¤–</div>
                    <h3>AI Recommendations</h3>
                    <p>
                        Smart algorithm recommends the perfect shoe size based on your measurements.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">ðŸ‘Ÿ</div>
                    <h3>Wide Selection</h3>
                    <p>
                        Browse hundreds of shoes from top brands worldwide.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">ðŸ“¦</div>
                    <h3>Easy Returns</h3>
                    <p>
                        Hassle-free returns and exchanges for your peace of mind.
                    </p>
                </div>

            </div>

        </div>

    </section>

    <!-- =================== POPULAR SHOES =================== -->
    <section class="popular-shoes">

        <div class="container">

            <h2>Popular Shoes</h2>

            <div id="popularShoes" class="shoes-grid">

                <!-- Product 1 -->
                <div class="product-card">
                    <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=600&q=80" alt="Nike Air Max">

                    <div class="product-info">
                        <h3>Nike Air Max</h3>
                        <p>Comfortable running shoes for everyday use.</p>

                        <div class="product-meta">
                            <span class="price">TZS90,000</span>
                        </div>

                        <a href="cart.html" class="btn btn-primary">
                            Add to Cart
                        </a>
                    </div>
                </div>

                <!-- Product 2 -->
                <div class="product-card">
                    <img src="https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=600&q=80" alt="Adidas Ultraboost">

                    <div class="product-info">
                        <h3>Adidas Ultraboost</h3>
                        <p>Premium comfort with responsive cushioning.</p>

                        <div class="product-meta">
                            <span class="price">TZS150,000</span>
                        </div>

                        <a href="cart.html" class="btn btn-primary">
                            Add to Cart
                        </a>
                    </div>
                </div>

                <!-- Product 3 -->
                <div class="product-card">
                    <img src="https://images.unsplash.com/photo-1520256862855-398228c41684?auto=format&fit=crop&w=600&q=80" alt="Puma Runner">

                    <div class="product-info">
                        <h3>Puma Runner</h3>
                        <p>Stylish and lightweight sneakers.</p>

                        <div class="product-meta">
                            <span class="price">TZS110,000</span>
                        </div>

                        <a href="cart.html" class="btn btn-primary">
                            Add to Cart
                        </a>
                    </div>
                </div>

            </div>

        </div>

    </section>

    <!-- =================== CALL TO ACTION =================== -->
    <section class="cta">

        <div class="cta-content">

            <h2>Ready to Find Your Perfect Shoe?</h2>

            <p>
                Get started with our intelligent measurement tool today.
            </p>

            <a href="measurement.html" class="btn btn-light">
                Measure Now
            </a>

        </div>

    </section>

    <!-- =================== FOOTER =================== -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 ShocBridge. All rights reserved.</p>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="js/utils.js"></script>
    <script src="js/api.js"></script>
    <script src="js/app.js"></script>

</body>
</html>
