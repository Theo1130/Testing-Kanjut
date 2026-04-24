<?php
// File: faq.php
session_start();
include 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - BONGSU Premium Coffee Experience</title>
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
        
        /* FAQ Hero Section */
        .faq-hero {
            height: 50vh;
            background: linear-gradient(rgba(60, 40, 20, 0.4), rgba(25, 18, 10, 0.3)), 
                        url('https://images.unsplash.com/photo-1509042239860-f550ce710b93?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80');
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
        
        .faq-hero::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            backdrop-filter: blur(2px);
            z-index: 0;
        }
        
        .faq-hero-content {
            position: relative;
            z-index: 1;
        }
        
        .faq-hero-content h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            font-weight: 700;
            color: var(--cream);
        }
        
        .faq-hero-content p {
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
        
        /* FAQ Categories */
        .faq-categories {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 3rem;
            flex-wrap: wrap;
        }
        
        .category-btn {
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
        
        .category-btn::before {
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
        
        .category-btn.active, .category-btn:hover {
            color: var(--white);
        }
        
        .category-btn.active::before, .category-btn:hover::before {
            left: 0;
        }
        
        /* FAQ Accordion */
        .faq-container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .faq-item {
            background: rgba(255, 255, 255, 0.7);
            border-radius: 10px;
            margin-bottom: 1rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(5px);
            transition: all 0.3s ease;
        }
        
        .faq-item:hover {
            box-shadow: 0 5px 20px rgba(139, 94, 60, 0.15);
        }
        
        .faq-question {
            padding: 1.5rem 2rem;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
            color: var(--dark-brown);
            transition: background-color 0.3s;
        }
        
        .faq-question:hover {
            background-color: rgba(139, 94, 60, 0.05);
        }
        
        .faq-question i {
            transition: transform 0.3s;
            color: var(--brown);
        }
        
        .faq-answer {
            padding: 0 2rem;
            max-height: 0;
            overflow: hidden;
            transition: all 0.3s ease;
            color: var(--dark-text);
            line-height: 1.7;
        }
        
        .faq-item.active .faq-answer {
            padding: 0 2rem 1.5rem 2rem;
            max-height: 500px;
        }
        
        .faq-item.active .faq-question i {
            transform: rotate(180deg);
        }
        
        /* Quick Info Cards */
        .info-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 4rem;
        }
        
        .info-card {
            background: rgba(255, 255, 255, 0.7);
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(139, 94, 60, 0.15);
        }
        
        .info-icon {
            font-size: 2.5rem;
            color: var(--brown);
            margin-bottom: 1rem;
        }
        
        .info-card h3 {
            color: var(--dark-brown);
            margin-bottom: 1rem;
            font-weight: 600;
        }
        
        .info-card p {
            color: var(--dark-text);
            font-size: 0.9rem;
            line-height: 1.6;
        }
        
        /* Contact CTA */
        .contact-cta {
            background: linear-gradient(135deg, var(--brown), var(--light-brown));
            color: var(--white);
            text-align: center;
            padding: 4rem 2rem;
            border-radius: 20px;
            margin-top: 4rem;
            box-shadow: 0 15px 35px rgba(139, 94, 60, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .contact-cta::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
        }
        
        .contact-cta h2 {
            font-size: 2.2rem;
            margin-bottom: 1rem;
            font-weight: 600;
            color: var(--cream);
            position: relative;
            z-index: 1;
        }
        
        .contact-cta p {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            opacity: 0.9;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            color: var(--gold);
            position: relative;
            z-index: 1;
        }
        
        .contact-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
            position: relative;
            z-index: 1;
        }
        
        .contact-item {
            text-align: center;
        }
        
        .contact-item i {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: var(--gold);
        }
        
        .contact-item h4 {
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
            color: var(--cream);
        }
        
        .contact-item p {
            opacity: 0.8;
            font-size: 0.9rem;
            color: var(--gold);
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
        
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeIn 0.8s ease forwards;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }
            
            .faq-hero-content h1 {
                font-size: 2.5rem;
            }
            
            .faq-hero-content p {
                font-size: 1.1rem;
            }
            
            .faq-categories {
                gap: 0.5rem;
            }
            
            .category-btn {
                padding: 0.8rem 1.5rem;
                font-size: 0.9rem;
            }
            
            .faq-question {
                padding: 1.2rem 1.5rem;
                font-size: 0.95rem;
            }
            
            .faq-answer {
                padding: 0 1.5rem;
            }
            
            .faq-item.active .faq-answer {
                padding: 0 1.5rem 1.2rem 1.5rem;
            }
            
            .contact-info {
                grid-template-columns: repeat(2, 1fr);
                gap: 1.5rem;
            }
        }
        
        @media (max-width: 480px) {
            .section {
                padding: 3rem 1rem;
            }
            
            .section-title h2 {
                font-size: 2rem;
            }
            
            .info-card {
                padding: 1.5rem;
            }
            
            .contact-cta {
                padding: 3rem 1.5rem;
            }
            
            .contact-cta h2 {
                font-size: 1.8rem;
            }
            
            .contact-info {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            
            .faq-categories {
                flex-direction: column;
                align-items: center;
            }
            
            .category-btn {
                width: 100%;
                max-width: 250px;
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
                <li><a href="promo.php">Promo</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="faq.php" class="active">FAQ</a></li>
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

    <!-- FAQ Hero Section -->
    <section class="faq-hero">
        <div class="faq-hero-content">
            <h1>Frequently Asked Questions</h1>
            <p>Find answers to common questions about BONGSU Coffee</p>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="section">
        <div class="section-title fade-in">
            <h2>How Can We Help You?</h2>
            <p>Browse through our most frequently asked questions</p>
        </div>
        
        <!-- FAQ Categories -->
        <div class="faq-categories fade-in">
            <button class="category-btn active" onclick="showCategory('all')">All Questions</button>
            <button class="category-btn" onclick="showCategory('ordering')">Ordering</button>
            <button class="category-btn" onclick="showCategory('products')">Our Products</button>
            <button class="category-btn" onclick="showCategory('delivery')">Delivery & Pickup</button>
            <button class="category-btn" onclick="showCategory('facilities')">Store Facilities</button>
        </div>
        
        <!-- FAQ Accordion -->
        <div class="faq-container">
            <!-- Ordering Questions -->
            <div class="faq-item fade-in" data-category="ordering">
                <div class="faq-question">
                    <span>How do I place an order online?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>You can place an order online through our website by creating an account, browsing our menu, selecting your items, customizing your order, and proceeding to checkout. We accept various payment methods including e-wallets, and QRIS.</p>
                </div>
            </div>
            
            <div class="faq-item fade-in" data-category="ordering">
                <div class="faq-question">
                    <span>Can I modify or cancel my order after placing it?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Orders can be modified or cancelled within 5 minutes of placement through your account dashboard. After this period, please contact our store directly at +62 21 1234 5678 for assistance. Once preparation has started, modifications may not be possible.</p>
                </div>
            </div>
            
            <div class="faq-item fade-in" data-category="ordering">
                <div class="faq-question">
                    <span>What payment methods do you accept?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>We accept various payment methods including:
                    <br>• QRIS (Quick Response Code Indonesian Standard)
                    <br>• E-Wallets (GoPay, OVO, DANA, LinkAja)</p>
                </div>
            </div>
            
            <!-- Product Questions -->
            <div class="faq-item fade-in" data-category="products">
                <div class="faq-question">
                    <span>Where do you source your coffee beans from?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>We source our premium coffee beans from sustainable farms across Indonesia, including Aceh Gayo, Toraja, Flores, and Bali. We also import specialty beans from Ethiopia, Colombia, and Brazil. All our suppliers are ethically certified and practice sustainable farming methods.</p>
                </div>
            </div>
            
            <div class="faq-item fade-in" data-category="products">
                <div class="faq-question">
                    <span>Do you offer dairy-free or vegan options?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Yes! We offer a variety of plant-based milk alternatives including almond milk, soy milk, oat milk, and coconut milk. We also have vegan pastry options. Just let our barista know your preference when ordering.</p>
                </div>
            </div>
            
            <div class="faq-item fade-in" data-category="products">
                <div class="faq-question">
                    <span>What makes BONGSU coffee different from others?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>BONGSU Coffee stands out through our:
                    <br>• Direct trade relationships with coffee farmers
                    <br>• Artisanal roasting process that brings out unique flavor profiles
                    <br>• Highly trained baristas with international certification
                    <br>• Sustainable and ethical sourcing practices
                    <br>• Innovative coffee creations that blend traditional and modern techniques</p>
                </div>
            </div>
            
            <!-- Delivery Questions -->
            <div class="faq-item fade-in" data-category="delivery">
                <div class="faq-question">
                    <span>What are your delivery areas and fees?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>We deliver within Jakarta and surrounding areas. Delivery fees start from IDR 15,000 and vary based on distance. Free delivery is available for orders above IDR 100,000 within our main delivery zones. Delivery times typically range from 30-45 minutes depending on location and traffic conditions.</p>
                </div>
            </div>
            
            <div class="faq-item fade-in" data-category="delivery">
                <div class="faq-question">
                    <span>Can I schedule an order for later pickup?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Yes! You can schedule orders for pickup up to 24 hours in advance through our website or mobile app. This is perfect for office meetings, events, or when you want to avoid waiting during peak hours.</p>
                </div>
            </div>
            
            <div class="faq-item fade-in" data-category="delivery">
                <div class="faq-question">
                    <span>Do you offer catering for events?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Absolutely! We provide catering services for corporate events, weddings, and private parties. Our catering packages include mobile coffee bars, professional baristas, and a variety of coffee and non-coffee beverages. Contact our events team at events@bongsu.com for customized quotes.</p>
                </div>
            </div>
            
            <!-- Facilities Questions -->
            <div class="faq-item fade-in" data-category="facilities">
                <div class="faq-question">
                    <span>Do you have WiFi and power outlets?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Yes, all BONGSU Coffee locations offer free high-speed WiFi and ample power outlets for our customers. We've designed our spaces to be comfortable for both quick visits and extended work sessions.</p>
                </div>
            </div>
            
            <div class="faq-item fade-in" data-category="facilities">
                <div class="faq-question">
                    <span>Are your stores wheelchair accessible?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>All our stores are wheelchair accessible with ramps, wide aisles, and accessible restrooms. We also have lowered counters for easier ordering. If you need any special assistance, please don't hesitate to ask our staff.</p>
                </div>
            </div>
            
            <div class="faq-item fade-in" data-category="facilities">
                <div class="faq-question">
                    <span>Do you have meeting rooms available?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Our flagship store at Jl. Coffee Excellence No. 123 features private meeting rooms that can be reserved for business meetings or study groups. Rooms accommodate 4-8 people and can be booked through our website or by calling the store directly.</p>
                </div>
            </div>
            
            <div class="faq-item fade-in" data-category="facilities">
                <div class="faq-question">
                    <span>What are your store operating hours?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Our standard operating hours are:
                    <br>• Monday - Friday: 7:00 AM - 10:00 PM
                    <br>• Saturday - Sunday: 8:00 AM - 11:00 PM
                    <br>Holiday hours may vary. Please check our website or social media for specific location hours and holiday schedules.</p>
                </div>
            </div>
        </div>
        
        <!-- Quick Info Cards -->
        <div class="info-cards">
            <div class="info-card fade-in">
                <div class="info-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3>Quick Response</h3>
                <p>We typically respond to customer inquiries within 2 hours during business hours</p>
            </div>
            
            <div class="info-card fade-in">
                <div class="info-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Quality Guarantee</h3>
                <p>Not satisfied with your drink? We'll remake it for you, no questions asked</p>
            </div>
            
            <div class="info-card fade-in">
                <div class="info-icon">
                    <i class="fas fa-award"></i>
                </div>
                <h3>Award Winning</h3>
                <p>Recognized as Best Coffee Shop 2023 by Indonesia Coffee Awards</p>
            </div>
            
            <div class="info-card fade-in">
                <div class="info-icon">
                    <i class="fas fa-leaf"></i>
                </div>
                <h3>Sustainable Practices</h3>
                <p>Committed to eco-friendly packaging and sustainable sourcing</p>
            </div>
        </div>
        
        <!-- Contact CTA -->
        <div class="contact-cta fade-in">
            <h2>Still Have Questions?</h2>
            <p>Our customer service team is here to help you with any additional questions or concerns</p>
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <h4>Call Us</h4>
                    <p>+62 21 1234 5678</p>
                </div>
                
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <h4>Email Us</h4>
                    <p>support@bongsu.com</p>
                </div>
                
                <div class="contact-item">
                    <i class="fas fa-comments"></i>
                    <h4>Live Chat</h4>
                    <p>Available 7:00 AM - 10:00 PM</p>
                </div>
                
                <div class="contact-item">
                    <i class="fas fa-store"></i>
                    <h4>Visit Us</h4>
                    <p>Jl. Coffee Excellence No. 123</p>
                </div>
            </div>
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
        // FAQ Accordion Functionality
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', () => {
                const item = question.parentElement;
                item.classList.toggle('active');
            });
        });

        // FAQ Category Filtering
        function showCategory(category) {
            const faqItems = document.querySelectorAll('.faq-item');
            const categoryButtons = document.querySelectorAll('.category-btn');
            
            faqItems.forEach(item => {
                if (category === 'all' || item.dataset.category === category) {
                    item.style.display = 'block';
                    setTimeout(() => {
                        item.style.animation = 'fadeIn 0.5s ease forwards';
                    }, 10);
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Update active category button
            categoryButtons.forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
        }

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

        // Auto-open first FAQ item
        document.addEventListener('DOMContentLoaded', function() {
            const firstFaqItem = document.querySelector('.faq-item');
            if (firstFaqItem) {
                firstFaqItem.classList.add('active');
            }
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
            el.style.opacity = '0';
            fadeObserver.observe(el);
        });

        // Add hover effects to interactive elements
        document.addEventListener('DOMContentLoaded', function() {
            const interactiveElements = document.querySelectorAll('.info-card, .faq-item');
            
            interactiveElements.forEach(el => {
                el.addEventListener('mouseenter', function() {
                    if (this.classList.contains('info-card')) {
                        this.style.transform = 'translateY(-5px)';
                    }
                });
                
                el.addEventListener('mouseleave', function() {
                    if (this.classList.contains('info-card')) {
                        this.style.transform = 'translateY(0)';
                    }
                });
            });
        });
    </script>
</body>
</html>