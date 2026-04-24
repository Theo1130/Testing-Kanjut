<?php
// File: promo.php
session_start();
include 'config.php';

// Ambil data promo dari database
$promos_query = $db->query("
    SELECT p.*, 
           (SELECT COUNT(*) FROM promo_claims pc WHERE pc.promo_id = p.id AND pc.user_id = " . ($_SESSION['user_id'] ?? 0) . ") as is_claimed
    FROM promos p 
    WHERE p.is_active = 1 
    AND p.start_date <= NOW() 
    AND p.end_date >= NOW()
");
$promos = $promos_query->fetchAll(PDO::FETCH_ASSOC);

// Group promo by category untuk filter
$promo_categories = [
    'all' => 'All Promos',
    'discount' => 'Discounts', 
    'student' => 'Student',
    'welcome' => 'Welcome',
    'earlybird' => 'Early Bird'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promotions - BONGSU Premium Coffee Experience</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        :root {
            --brown: #8B5E3C;
            --light-brown: #C8A67A;
            --gold: #E6C89C;
            --cream: #E8D1B5;
            --white: #ffffff;
            --shadow: rgba(0, 0, 0, 0.35);
            --dark-text: #5D4037;
            --dark-gold: #B8860B;
            --dark-brown: #654321;
            --transparent-white: rgba(255, 255, 255, 0.25);
            --transparent-brown: rgba(139, 94, 60, 0.2);
            --light-cream: #F5EDE1;
            --discount: #e74c3c;
            --success: #28a745;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background-color: var(--light-cream);
            color: var(--dark-text);
            line-height: 1.6;
        }
        
        /* Header Styles */
        header {
            background: rgba(139, 94, 60, 0.95);
            color: var(--white);
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
        }
        
        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            color: var(--white);
            text-decoration: none;
        }
        
        .logo span {
            color: var(--gold);
        }
        
        .nav-menu {
            display: flex;
            list-style: none;
            gap: 2rem;
        }
        
        .nav-menu a {
            color: var(--white);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            position: relative;
        }
        
        .nav-menu a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 50%;
            background: var(--gold);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        
        .nav-menu a:hover::after, .nav-menu a.active::after {
            width: 80%;
        }
        
        .nav-menu a:hover, .nav-menu a.active {
            color: var(--gold);
        }
        
        .nav-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        
        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        
        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn:hover::before {
            left: 100%;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--brown), var(--light-brown));
            color: var(--white);
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--light-brown), var(--brown));
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(139, 94, 60, 0.3);
        }
        
        .btn-secondary {
            background: transparent;
            color: var(--white);
            border: 2px solid var(--gold);
        }
        
        .btn-secondary:hover {
            background: var(--gold);
            color: var(--dark-brown);
            transform: translateY(-2px);
        }

        .btn-success {
            background: var(--success);
            color: var(--white);
        }
        
        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        
        /* Alert Messages */
        .alert {
            padding: 1rem;
            margin: 1rem 2rem;
            border-radius: 10px;
            font-weight: 500;
            backdrop-filter: blur(5px);
        }
        
        .alert-success {
            background: rgba(40, 167, 69, 0.2);
            color: #d4edda;
            border: 1px solid rgba(40, 167, 69, 0.3);
        }
        
        .alert-danger {
            background: rgba(220, 53, 69, 0.2);
            color: #ffe1e1;
            border: 1px solid rgba(220, 53, 69, 0.3);
        }
        
        /* Promo Hero Section */
        .promo-hero {
            height: 50vh;
            background: linear-gradient(rgba(60, 40, 20, 0.4), rgba(25, 18, 10, 0.3)), 
                        url('https://images.unsplash.com/photo-1561047029-3000c68339ca?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: var(--white);
            margin-top: 80px;
            position: relative;
        }
        
        .promo-hero::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            backdrop-filter: blur(2px);
            z-index: 0;
        }
        
        .promo-hero-content {
            position: relative;
            z-index: 1;
        }
        
        .promo-hero-content h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            font-weight: 700;
            color: var(--cream);
        }
        
        .promo-hero-content p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
            max-width: 600px;
            color: var(--gold);
        }
        
        /* Section Styles */
        .section {
            padding: 5rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .section-title h2 {
            font-size: 2.5rem;
            color: var(--dark-brown);
            margin-bottom: 1rem;
            font-weight: 600;
        }
        
        .section-title p {
            color: var(--dark-text);
            font-size: 1.1rem;
        }
        
        /* Promo Categories */
        .promo-categories {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 3rem;
            flex-wrap: wrap;
        }
        
        .promo-category-btn {
            padding: 1rem 2rem;
            border: 2px solid var(--brown);
            background: transparent;
            color: var(--brown);
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
            position: relative;
            overflow: hidden;
        }
        
        .promo-category-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: var(--brown);
            transition: left 0.3s;
            z-index: -1;
        }
        
        .promo-category-btn.active, .promo-category-btn:hover {
            color: var(--white);
        }
        
        .promo-category-btn.active::before, .promo-category-btn:hover::before {
            left: 0;
        }
        
        /* Promo Grid */
        .promo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
        }
        
        .promo-card {
            background: rgba(255, 255, 255, 0.7);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            position: relative;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .promo-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(139, 94, 60, 0.2);
        }
        
        .promo-card.claimed .promo-image {
            opacity: 0.7;
            filter: grayscale(30%);
        }
        
        .promo-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: var(--discount);
            color: var(--white);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.9rem;
            z-index: 2;
        }
        
        .claimed-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: var(--success);
            color: var(--white);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.9rem;
            z-index: 2;
        }
        
        .promo-image {
            height: 200px;
            background: linear-gradient(135deg, var(--brown), var(--light-brown));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 4rem;
            position: relative;
            overflow: hidden;
        }
        
        .promo-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 100%);
        }
        
        .promo-content {
            padding: 2rem;
        }
        
        .promo-title {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--dark-brown);
        }
        
        .promo-description {
            color: var(--dark-text);
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }
        
        .promo-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: rgba(255,255,255,0.5);
            border-radius: 10px;
            backdrop-filter: blur(5px);
        }
        
        .promo-price {
            font-size: 1.3rem;
            font-weight: bold;
        }
        
        .original-price {
            text-decoration: line-through;
            color: var(--dark-text);
            margin-right: 0.5rem;
            opacity: 0.7;
        }
        
        .discounted-price {
            color: var(--discount);
        }
        
        .promo-period {
            font-size: 0.9rem;
            color: var(--dark-text);
        }
        
        .promo-terms {
            font-size: 0.8rem;
            color: var(--dark-text);
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(0,0,0,0.1);
        }
        
        /* Additional Promo Cards */
        .promo-card[data-category="student"] .promo-image {
            background: linear-gradient(135deg, #3498db, #2980b9);
        }
        
        .promo-card[data-category="earlybird"] .promo-image {
            background: linear-gradient(135deg, #e67e22, #d35400);
        }
        
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeIn 0.8s ease forwards;
        }
        
        /* Footer */
        footer {
            background: var(--dark-brown);
            color: var(--cream);
            padding: 3rem 2rem;
            margin-top: 4rem;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }
        
        .footer-section h3 {
            color: var(--gold);
            margin-bottom: 1.5rem;
            font-size: 1.3rem;
        }
        
        .footer-section p {
            margin-bottom: 0.8rem;
            color: var(--light-brown);
        }
        
        .footer-section a {
            color: var(--light-brown);
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-section a:hover {
            color: var(--gold);
        }
        
        .copyright {
            text-align: center;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid var(--light-brown);
            color: var(--light-brown);
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }
            
            .promo-hero-content h1 {
                font-size: 2.5rem;
            }
            
            .promo-hero-content p {
                font-size: 1.1rem;
            }
        }
        
        @media (max-width: 480px) {
            .section {
                padding: 3rem 1rem;
            }
            
            .section-title h2 {
                font-size: 2rem;
            }
            
            .promo-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="nav-container">
            <a href="index.php" class="logo">BONG<span>SU</span></a>
            
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php#menu">Menu</a></li>
                <li><a href="promo.php" class="active">Promo</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="faq.php">FAQ</a></li>
            </ul>
            
            <div class="nav-actions">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="login.php" class="btn btn-secondary">Login</a>
                    <a href="register.php" class="btn btn-primary">Order Now</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-secondary">Login</a>
                    <a href="register.php" class="btn btn-primary">Order Now</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Display Messages -->
    <?php
    if (isset($_SESSION['success'])) {
        echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
        unset($_SESSION['success']);
    }
    if (isset($_SESSION['error'])) {
        echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
        unset($_SESSION['error']);
    }
    ?>

    <!-- Promo Hero Section -->
    <section class="promo-hero">
        <div class="promo-hero-content">
            <h1>Special Offers & Promotions</h1>
            <p>Enjoy exclusive deals and discounts on our premium coffee selection</p>
            <?php if (!isset($_SESSION['user_id'])): ?>
                <a href="register.php" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i> Register to Claim Promo
                </a>
            <?php else: ?>
                <a href="#current-promos" class="btn btn-primary">
                    <i class="fas fa-chevron-down"></i> View All Promotions
                </a>
            <?php endif; ?>
        </div>
    </section>

    <!-- Current Promotions -->
    <section class="section" id="current-promos">
        <div class="section-title fade-in">
            <h2>Current Promotions</h2>
            <p>Limited time offers you don't want to miss</p>
        </div>
        
        <!-- Promo Categories -->
        <div class="promo-categories fade-in">
            <?php foreach($promo_categories as $key => $name): ?>
                <button class="promo-category-btn <?= $key === 'all' ? 'active' : '' ?>" data-category="<?= $key ?>">
                    <?= $name ?>
                </button>
            <?php endforeach; ?>
        </div>
        
        <!-- Promo Grid -->
        <div class="promo-grid">
            <?php foreach($promos as $promo): 
                $category_class = '';
                if (stripos($promo['name'], 'student') !== false) $category_class = 'student';
                elseif (stripos($promo['name'], 'welcome') !== false) $category_class = 'welcome';
                elseif (stripos($promo['name'], 'early') !== false) $category_class = 'earlybird';
                else $category_class = 'discount';
            ?>
                <div class="promo-card <?= $promo['is_claimed'] ? 'claimed' : '' ?> fade-in" data-category="<?= $category_class ?>">
                    <?php if($promo['is_claimed']): ?>
                        <div class="claimed-badge">CLAIMED</div>
                    <?php endif; ?>
                    
                    <div class="promo-badge">
                        <?= $promo['discount_type'] == 'percentage' ? $promo['discount_value'] . '% OFF' : 'IDR ' . number_format($promo['discount_value'], 0, ',', '.') ?>
                    </div>
                    
                    <div class="promo-image">
                        <i class="fas fa-tag"></i>
                    </div>
                    
                    <div class="promo-content">
                        <h3 class="promo-title"><?= htmlspecialchars($promo['name']) ?></h3>
                        <p class="promo-description"><?= htmlspecialchars($promo['description']) ?></p>
                        
                        <div class="promo-details">
                            <div class="promo-price">
                                <span class="discounted-price">Code: <strong><?= $promo['promo_code'] ?></strong></span>
                            </div>
                            <div class="promo-period">
                                <i class="fas fa-calendar"></i> 
                                Until <?= date('M d, Y', strtotime($promo['end_date'])) ?>
                            </div>
                        </div>
                        
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <?php if($promo['is_claimed']): ?>
                                <button class="btn btn-success" style="width: 100%;" disabled>
                                    <i class="fas fa-check"></i> Already Claimed
                                </button>
                            <?php else: ?>
                                <a href="claim-promo.php?promo_id=<?= $promo['id'] ?>" class="btn btn-primary" style="width: 100%;">
                                    <i class="fas fa-tag"></i> Claim This Offer
                                </a>
                            <?php endif; ?>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-primary" style="width: 100%;">
                                <i class="fas fa-sign-in-alt"></i> Login to Claim
                            </a>
                        <?php endif; ?>
                        
                        <div class="promo-terms">
                            *Use code <strong><?= $promo['promo_code'] ?></strong> at checkout
                            <?php if($promo['min_purchase'] > 0): ?>
                                | Min. purchase IDR <?= number_format($promo['min_purchase'], 0, ',', '.') ?>
                            <?php endif; ?>
                            <?php if($promo['max_discount']): ?>
                                | Max. discount IDR <?= number_format($promo['max_discount'], 0, ',', '.') ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Contact Info</h3>
                <p><i class="fas fa-phone"></i> +62 21 1234 5678</p>
                <p><i class="fas fa-envelope"></i> hello@bongsu.com</p>
                <p><i class="fas fa-map-marker-alt"></i> Jl. Coffee Excellence No. 123, Jakarta</p>
            </div>
            
            <div class="footer-section">
                <h3>Opening Hours</h3>
                <p>Monday - Friday: 7:00 - 22:00</p>
                <p>Saturday - Sunday: 8:00 - 23:00</p>
            </div>
            
            <div class="footer-section">
                <h3>Quick Links</h3>
                <p><a href="index.php#menu">Menu</a></p>
                <p><a href="promo.php">Promotions</a></p>
                <p><a href="about.php">About Us</a></p>
                <p><a href="faq.php">FAQ</a></p>
            </div>
        </div>
        
        <div class="copyright">
            <p>&copy; 2024 BONGSU COFFEE. All rights reserved. | Crafted with <i class="fas fa-heart" style="color: var(--light-brown);"></i> for coffee lovers</p>
        </div>
    </footer>

    <script>
        // Promo Category Filter
        document.addEventListener('DOMContentLoaded', function() {
            const categoryButtons = document.querySelectorAll('.promo-category-btn');
            const promoCards = document.querySelectorAll('.promo-card');
            
            categoryButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const category = this.getAttribute('data-category');
                    
                    categoryButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    
                    promoCards.forEach(card => {
                        const cardCategory = card.getAttribute('data-category');
                        if (category === 'all' || cardCategory === category) {
                            card.style.display = 'block';
                            setTimeout(() => {
                                card.style.animation = 'fadeIn 0.5s ease-in';
                            }, 10);
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
            });
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add hover effects to promo cards
        document.querySelectorAll('.promo-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                if (!this.classList.contains('claimed')) {
                    this.style.transform = 'translateY(-10px)';
                }
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        // Fade in animation on scroll
        const fadeElements = document.querySelectorAll('.fade-in');
        const fadeObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animation = 'fadeIn 0.8s ease forwards';
                    fadeObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        fadeElements.forEach(el => {
            fadeObserver.observe(el);
        });
    </script>
</body>
</html>