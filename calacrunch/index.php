<?php session_start(); 

require_once "db.php";

// Fetch all products
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Pure coconut flour cookies – gluten-free, natural, and delicious. Order online now!">
    <meta property="og:title" content="Cala Crunch - Pure Coconut Cookies">
    <meta property="og:description" content="Gluten-free coconut flour cookies made with natural ingredients.">
    <meta property="og:image" content="https://res.cloudinary.com/df5hzon5m/image/upload/v1758949082/hero_frctri.png">

    <title>Pure Coconut Cookies - Natural & Delicious</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style2.css">
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="container">
            <div class="nav-container">
            <div class="logo">🥥Cala Crunch</div>
            <ul class="nav-links-desktop">
                <li><a href="#home">Home</a></li>
                <li><a href="#benefits">Benefits</a></li>
                <li><a href="#ingredients">Ingredients</a></li>
                <li><a href="#contact">Visit Store</a></li>
            </ul>
                            
                <div class="nav-controls">
                    <button id="theme-toggle" class="theme-toggle" aria-label="Toggle dark mode">
                        <i class="fas fa-moon"></i>
                    </button>
                    
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <!-- User Profile (when logged in) -->
                        <?php
                        // Fetch user data
                        require_once "db.php";
                        $stmt = $pdo->prepare("SELECT name, email FROM users WHERE id = ?");
                        $stmt->execute([$_SESSION['user_id']]);
                        $user = $stmt->fetch(PDO::FETCH_ASSOC);
                        ?>
                       <div class="user-profile-dropdown">
                            <div class="user-avatar" onclick="toggleDropdown(event)">
                                <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                            </div>
                            <div id="user-dropdown" class="dropdown-menu hidden">
                                <a href="user_profile.php" class="dropdown-item">
                                    <i class="fas fa-cog"></i> Settings
                                </a>
                                <a href="super-admin/logout.php" class="dropdown-item logout">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </a>
                            </div>
                        </div>

                    <?php else: ?>
                        <!-- Login Button (when not logged in) -->
                        <a href="super-admin/login.php" class="login-btn">
                            <i class="fas fa-sign-in-alt"></i>
                            Login
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1>Pure Coconut Flour Cookies</h1>
                    <p>
                    Naturally delicious, gluten-free cookies made with premium coconut
                    flour. Experience the perfect blend of taste and nutrition in every
                    bite. Naturally delicious, gluten-free cookies made with premium
                    coconut flour. Experience the perfect blend of taste and nutrition in
                    every bite.
                    </p>
                    <a href="#products" class="cta-button">Order now</a>
                </div>
                <div class="hero-image">
                    <img
                    src="https://res.cloudinary.com/df5hzon5m/image/upload/v1758949082/hero_frctri.png"
                    alt="Delicious Coconut Flour Cookies"
                    class="cookie-image"
                    />
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="products">
        <div class="container">
            <h2 class="section-title">Our Cookies</h2>
            <p class="section-subtitle">Freshly baked, naturally delicious, and ready for you</p>
            
            <?php if (count($products) > 0): ?>
                <?php foreach ($products as $index => $product): ?>
                    <div class="products-content <?php echo $index % 2 === 1 ? 'reverse' : ''; ?>">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>" 
                             class="products-image">
                        
                        <div class="product-details">
                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                            <p class="product-price">₱<?php echo number_format($product['price'], 2); ?></p>
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <a href="order.php?product_id=<?php echo $product['id']; ?>" class="cta-button">Order</a>
                            <?php else: ?>
                                <a href="super-admin/login.php" class="cta-button">Order Now</a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if ($index < count($products) - 1): ?>
                        <div class="product-separator"></div>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="products-content">
                    <div class="no-products">No products available right now. Please check back later!</div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Benefits Section -->
    <section id="benefits" class="benefits">
        <div class="container">
            <h2 class="section-title">Health Benefits</h2>
            <p class="section-subtitle">Discover why coconut flour makes the perfect cookie base</p>
            <div class="benefits-grid">
                <div class="benefit-card">
                    <i class="fas fa-heart benefit-icon"></i>
                    <h3>Heart Healthy</h3>
                    <p>Rich in healthy fats and fiber that support cardiovascular health and help maintain healthy cholesterol levels.</p>
                </div>
                <div class="benefit-card">
                    <i class="fas fa-leaf benefit-icon"></i>
                    <h3>Natural & Pure</h3>
                    <p>Made from 100% natural coconut flour with no artificial additives, preservatives, or processed ingredients.</p>
                </div>
                <div class="benefit-card">
                    <i class="fas fa-bolt benefit-icon"></i>
                    <h3>Sustained Energy</h3>
                    <p>Provides steady energy release thanks to healthy fats and protein, avoiding sugar spikes and crashes.</p>
                </div>
                <div class="benefit-card">
                    <i class="fas fa-apple-alt benefit-icon"></i>
                    <h3>Nutrient Dense</h3>
                    <p>Packed with fiber, protein, and essential minerals including potassium, magnesium, and iron.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Ingredients Section -->
    <section id="ingredients" class="ingredients">
        <div class="container">
            <h2 class="section-title">Premium Ingredients</h2>
            <p class="section-subtitle">Every ingredient is carefully selected for quality and nutrition</p>
            <div class="ingredients-grid">
                <div class="ingredient-card">
                    <i class="fas fa-seedling ingredient-icon"></i>
                    <h4>Organic Coconut Flour</h4>
                    <p>Our primary ingredient - naturally gluten-free and high in fiber and protein.</p>
                </div>
                <div class="ingredient-card">
                    <i class="fas fa-egg ingredient-icon"></i>
                    <h4>Free-Range Eggs</h4>
                    <p>Provide structure and protein while adding richness to every cookie.</p>
                </div>
                <div class="ingredient-card">
                    <i class="fas fa-tint ingredient-icon"></i>
                    <h4>Raw Honey</h4>
                    <p>Natural sweetener that adds depth of flavor and beneficial enzymes.</p>
                </div>
                <div class="ingredient-card">
                    <i class="fas fa-oil-can ingredient-icon"></i>
                    <h4>Coconut Oil</h4>
                    <p>Cold-pressed virgin coconut oil for healthy fats and tropical flavor.</p>
                </div>
                <div class="ingredient-card">
                    <i class="fas fa-mountain ingredient-icon"></i>
                    <h4>Himalayan Salt</h4>
                    <p>Mineral-rich salt that enhances flavors and provides essential minerals.</p>
                </div>
                <div class="ingredient-card">
                    <i class="fas fa-mortar-pestle ingredient-icon"></i>
                    <h4>Pure Vanilla</h4>
                    <p>Real vanilla extract for authentic flavor without artificial additives.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="container">
            <h2 class="section-title">Visit Our Store</h2>
            <p class="section-subtitle">Find us in the heart of Polangui, Albay</p>
            <div class="contact-content">
                <div class="contact-info">
                    <h3>Store Information</h3>
                    <div class="contact-detail">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>7FWM+FVF, Purok Earth, Centro Occidental<br>Buhi - Polangui Rd, Polangui, 4506 Albay</span>
                    </div>
                    <div class="contact-detail">
                        <i class="fas fa-phone"></i>
                        <span>+63 123 456 7890</span>
                    </div>
                    <div class="contact-detail">
                        <i class="fas fa-envelope"></i>
                        <span>hello@calacrunch.com</span>
                    </div>
                    <div class="contact-detail">
                        <i class="fas fa-clock"></i>
                        <span>Mon - Sat: 8:00 AM - 7:00 PM<br>Sunday: 9:00 AM - 5:00 PM</span>
                    </div>
                </div>
                <div class="map-container">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3906.5!2d123.4846!3d13.2969!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTPCsDE3JzQ5LjAiTiAxMjPCsDI5JzA0LjYiRQ!5e0!3m2!1sen!2sph!4v1234567890123!5m2!1sen!2sph" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>🥥 Cala Crunch</h4>
                    <p>We're passionate about creating the finest coconut flour cookies that bring together health and taste. Every batch is made with love and the highest quality natural ingredients.</p>
                    <div class="social-links">
                        <a href="#" aria-label="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" aria-label="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" aria-label="TikTok">
                            <i class="fab fa-tiktok"></i>
                        </a>
                        <a href="#" aria-label="WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#benefits">Health Benefits</a></li>
                        <li><a href="#ingredients">Ingredients</a></li>
                        <li><a href="#contact">Visit Store</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Contact Info</h4>
                    <ul class="footer-links">
                        <li><a href="tel:+631234567890">📞 +63 123 456 7890</a></li>
                        <li><a href="mailto:hello@calacrunch.com">✉️ hello@calacrunch.com</a></li>
                        <li>📍 Polangui, Albay</li>
                        <li>🕒 Mon-Sat: 8AM-7PM</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Cala Crunch. Made with love and natural ingredients. All rights reserved.</p>
            </div>
        </div>
    </footer>
    <script src="script.js"></script>
</body>
</html>