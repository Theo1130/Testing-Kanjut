<?php
// File: about.php
session_start();
include 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - BONGSU Premium Coffee Experience</title>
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
        
        /* About Hero Section */
        .about-hero {
            height: 60vh;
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
        
        .about-hero::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            backdrop-filter: blur(2px);
            z-index: 0;
        }
        
        .about-hero-content {
            position: relative;
            z-index: 1;
        }
        
        .about-hero-content h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            font-weight: 700;
            color: var(--cream);
        }
        
        .about-hero-content p {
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
        
        /* Story Section - Updated for Image */
        .story-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }
        
        .story-image {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(139, 94, 60, 0.2);
            height: 400px;
            position: relative;
        }
        
        .story-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .story-image:hover img {
            transform: scale(1.05);
        }
        
        .image-fallback {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--brown), var(--light-brown));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
        }
        
        .image-fallback i {
            font-size: 8rem;
            opacity: 0.8;
        }
        
        .story-content h3 {
            font-size: 2rem;
            color: var(--dark-brown);
            margin-bottom: 1.5rem;
            font-weight: 600;
        }
        
        .story-content p {
            margin-bottom: 1.5rem;
            color: var(--dark-text);
            line-height: 1.8;
        }
        
        /* Values Section */
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }
        
        .value-card {
            background: rgba(255, 255, 255, 0.7);
            padding: 2.5rem 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(5px);
        }
        
        .value-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(139, 94, 60, 0.2);
        }
        
        .value-icon {
            font-size: 3.5rem;
            color: var(--brown);
            margin-bottom: 1.5rem;
        }
        
        .value-card h4 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: var(--dark-brown);
            font-weight: 600;
        }
        
        .value-card p {
            color: var(--dark-text);
            line-height: 1.6;
        }
        
        /* Team Section - Updated for Images */
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }
        
        .team-card {
            background: rgba(255, 255, 255, 0.7);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            text-align: center;
            transition: transform 0.3s;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .team-card:hover {
            transform: translateY(-5px);
        }
        
        .team-image {
            height: 250px;
            position: relative;
            overflow: hidden;
        }
        
        .team-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .team-card:hover .team-image img {
            transform: scale(1.1);
        }
        
        .team-image-fallback {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--brown), var(--light-brown));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
        }
        
        .team-image-fallback i {
            font-size: 5rem;
            opacity: 0.9;
        }
        
        .team-info {
            padding: 1.5rem;
        }
        
        .team-name {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--dark-brown);
        }
        
        .team-role {
            color: var(--brown);
            font-weight: 500;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }
        
        .team-bio {
            color: var(--dark-text);
            font-size: 0.9rem;
            line-height: 1.6;
        }
        
        /* Awards Section */
        .awards-section {
            background: linear-gradient(135deg, var(--brown), var(--light-brown));
            color: var(--white);
            border-radius: 20px;
            padding: 4rem 3rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(139, 94, 60, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .awards-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
        }
        
        .awards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 2.5rem;
            margin-top: 3rem;
            position: relative;
            z-index: 1;
        }
        
        .award-item {
            padding: 1.5rem;
        }
        
        .award-icon {
            font-size: 3rem;
            color: var(--gold);
            margin-bottom: 1.5rem;
        }
        
        .award-item h4 {
            font-size: 1.3rem;
            margin-bottom: 0.8rem;
            font-weight: 600;
            color: var(--cream);
        }
        
        .award-item p {
            opacity: 0.9;
            font-size: 0.95rem;
            color: var(--gold);
        }
        
        /* Stats Section */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
        }
        
        .stat-card {
            text-align: center;
            padding: 2.5rem 1rem;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .stat-card:hover {
            transform: scale(1.05);
        }
        
        .stat-number {
            font-size: 3.5rem;
            font-weight: bold;
            color: var(--brown);
            margin-bottom: 0.5rem;
            line-height: 1;
        }
        
        .stat-label {
            color: var(--dark-text);
            font-size: 1.1rem;
            font-weight: 500;
        }
        
        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, var(--brown), var(--light-brown));
            color: var(--white);
            text-align: center;
            padding: 4rem 2rem;
            border-radius: 20px;
            margin: 2rem auto;
            max-width: 1200px;
            box-shadow: 0 15px 35px rgba(139, 94, 60, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
        }
        
        .cta-section h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            font-weight: 600;
            color: var(--cream);
            position: relative;
            z-index: 1;
        }
        
        .cta-section p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            color: var(--gold);
            position: relative;
            z-index: 1;
        }
        
        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
            position: relative;
            z-index: 1;
        }
        
        .btn-light {
            background: var(--cream);
            color: var(--dark-brown);
        }
        
        .btn-light:hover {
            background: var(--white);
            transform: translateY(-2px);
        }
        
        .btn-outline-light {
            background: transparent;
            color: var(--cream);
            border: 2px solid var(--cream);
        }
        
        .btn-outline-light:hover {
            background: var(--cream);
            color: var(--dark-brown);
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
            
            .about-hero-content h1 {
                font-size: 2.5rem;
            }
            
            .about-hero-content p {
                font-size: 1.1rem;
            }
            
            .story-section {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            
            .story-image {
                height: 300px;
                order: -1;
            }
            
            .story-image i {
                font-size: 6rem;
            }
            
            .awards-section {
                padding: 3rem 1.5rem;
            }
            
            .cta-section {
                padding: 3rem 1.5rem;
            }
            
            .cta-section h2 {
                font-size: 2rem;
            }
        }
        
        @media (max-width: 480px) {
            .section {
                padding: 3rem 1rem;
            }
            
            .section-title h2 {
                font-size: 2rem;
            }
            
            .value-card, .stat-card {
                padding: 1.5rem 1rem;
            }
            
            .stat-number {
                font-size: 2.5rem;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .cta-buttons .btn {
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
                <li><a href="about.php" class="active">About Us</a></li>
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

    <!-- About Hero Section -->
    <section class="about-hero">
        <div class="about-hero-content">
            <h1>Our Story</h1>
            <p>Discover the passion, craftsmanship, and excellence behind every cup of BONGSU coffee</p>
            <a href="#story" class="btn btn-primary">
                <i class="fas fa-chevron-down"></i> Explore Our Journey
            </a>
        </div>
    </section>

    <!-- Story Section - Updated with Image -->
    <section class="section" id="story">
        <div class="story-section">
            <div class="story-image fade-in">
                <img src="images/tempat.jpg" alt="BONGSU Coffee Shop Interior" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div class="image-fallback" style="display: none;">
                    <i class="fas fa-store"></i>
                </div>
            </div>
            <div class="story-content fade-in">
                <h3>Crafting Excellence Since 2015</h3>
                <p>Founded in the heart of Jakarta, BONGSU Coffee began as a small passion project between two coffee enthusiasts who shared a dream of bringing exceptional coffee experiences to Indonesia.</p>
                <p>Our name "BONGSU" means "youngest" in Korean, representing our commitment to innovation and fresh perspectives in the traditional coffee industry. We believe that great coffee should be both an art and a science.</p>
                <p>Today, we've grown into a beloved destination for coffee lovers, known for our meticulous bean selection, artisanal brewing methods, and warm, inviting atmosphere that makes every visit memorable.</p>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="section">
        <div class="section-title">
            <h2>Our Values</h2>
            <p>The principles that guide everything we do</p>
        </div>
        
        <div class="values-grid">
            <div class="value-card fade-in">
                <div class="value-icon">
                    <i class="fas fa-seedling"></i>
                </div>
                <h4>Sustainable Sourcing</h4>
                <p>We partner directly with ethical farms that prioritize environmental stewardship and fair treatment of workers, ensuring every bean tells a story of responsibility.</p>
            </div>
            
            <div class="value-card fade-in">
                <div class="value-icon">
                    <i class="fas fa-mortar-pestle"></i>
                </div>
                <h4>Artisanal Craft</h4>
                <p>Every cup is carefully crafted by our skilled baristas who undergo extensive training in coffee preparation, from bean selection to the perfect pour.</p>
            </div>
            
            <div class="value-card fade-in">
                <div class="value-icon">
                    <i class="fas fa-heart"></i>
                </div>
                <h4>Community Focus</h4>
                <p>We believe in building meaningful connections with our customers and supporting local communities through events, workshops, and partnerships.</p>
            </div>
            
            <div class="value-card fade-in">
                <div class="value-icon">
                    <i class="fas fa-star"></i>
                </div>
                <h4>Excellence</h4>
                <p>We never compromise on quality, from bean selection to the final presentation of your beverage. Every detail matters in creating the perfect coffee experience.</p>
            </div>
        </div>
    </section>

    <!-- Team Section - Updated with Team Images -->
    <section class="section">
        <div class="section-title">
            <h2>Meet Our Team</h2>
            <p>The passionate individuals behind BONGSU Coffee</p>
        </div>
        
        <div class="team-grid">
            <!-- Alexander Tan -->
            <div class="team-card fade-in">
                <div class="team-image">
                    <img src="images/tim1.jpg" alt="Alexander Tan - Founder & CEO" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="team-image-fallback" style="display: none;">
                        <i class="fas fa-user-tie"></i>
                    </div>
                </div>
                <div class="team-info">
                    <div class="team-name">Alexander Tan</div>
                    <div class="team-role">Founder & CEO</div>
                    <div class="team-bio">With over 15 years in the coffee industry, Alexander's vision drives our commitment to excellence and innovation in every cup.</div>
                </div>
            </div>
            
            <!-- Sarah Wijaya -->
            <div class="team-card fade-in">
                <div class="team-image">
                    <img src="images/tim2.jpg" alt="Sarah Wijaya - Head Barista" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="team-image-fallback" style="display: none;">
                        <i class="fas fa-user-tie"></i>
                    </div>
                </div>
                <div class="team-info">
                    <div class="team-name">Sarah Wijaya</div>
                    <div class="team-role">Head Barista</div>
                    <div class="team-bio">Sarah's award-winning latte art and brewing techniques ensure every cup is a masterpiece of flavor and presentation.</div>
                </div>
            </div>
            
            <!-- Michael Chen -->
            <div class="team-card fade-in">
                <div class="team-image">
                    <img src="images/tim3.jpg" alt="Michael Chen - Coffee Roaster" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="team-image-fallback" style="display: none;">
                        <i class="fas fa-user-tie"></i>
                    </div>
                </div>
                <div class="team-info">
                    <div class="team-name">Michael Chen</div>
                    <div class="team-role">Coffee Roaster</div>
                    <div class="team-bio">Michael's expertise in roasting brings out the unique flavor profiles in each bean we source from around the world.</div>
                </div>
            </div>
            
            <!-- Diana Putri -->
            <div class="team-card fade-in">
                <div class="team-image">
                    <img src="images/tim4.jpg" alt="Diana Putri - Customer Experience Manager" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="team-image-fallback" style="display: none;">
                        <i class="fas fa-user-tie"></i>
                    </div>
                </div>
                <div class="team-info">
                    <div class="team-name">Diana Putri</div>
                    <div class="team-role">Customer Experience Manager</div>
                    <div class="team-bio">Diana ensures every visit to BONGSU is memorable with her exceptional service standards and attention to detail.</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Awards Section -->
    <section class="section">
        <div class="awards-section">
            <div class="section-title" style="color: var(--cream);">
                <h2>Awards & Recognition</h2>
                <p>Celebrating excellence in the coffee industry</p>
            </div>
            
            <div class="awards-grid">
                <div class="award-item fade-in">
                    <div class="award-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h4>Best Coffee Shop 2023</h4>
                    <p>Indonesia Coffee Awards</p>
                </div>
                
                <div class="award-item fade-in">
                    <div class="award-icon">
                        <i class="fas fa-medal"></i>
                    </div>
                    <h4>Excellence in Sustainability</h4>
                    <p>Green Business Awards</p>
                </div>
                
                <div class="award-item fade-in">
                    <div class="award-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h4>Customer Choice Award</h4>
                    <p>Jakarta Lifestyle Magazine</p>
                </div>
                
                <div class="award-item fade-in">
                    <div class="award-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>5-Star Hygiene Rating</h4>
                    <p>Department of Health</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="section">
        <div class="section-title">
            <h2>By The Numbers</h2>
            <p>Our journey in figures</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card fade-in">
                <div class="stat-number">8</div>
                <div class="stat-label">Years of Excellence</div>
            </div>
            
            <div class="stat-card fade-in">
                <div class="stat-number">50K+</div>
                <div class="stat-label">Happy Customers</div>
            </div>
            
            <div class="stat-card fade-in">
                <div class="stat-number">26</div>
                <div class="stat-label">Coffee Varieties</div>
            </div>
            
            <div class="stat-card fade-in">
                <div class="stat-number">12</div>
                <div class="stat-label">Awards Won</div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section">
        <div class="cta-section fade-in">
            <h2>Experience the BONGSU Difference</h2>
            <p>Visit us today and discover why we're more than just a coffee shop - we're a destination for coffee lovers.</p>
            <div class="cta-buttons">
                <a href="register.php" class="btn btn-light">Order Now</a>
                <a href="index.php#menu" class="btn btn-outline-light">View Menu</a>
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
            const interactiveElements = document.querySelectorAll('.value-card, .team-card, .stat-card');
            
            interactiveElements.forEach(el => {
                el.addEventListener('mouseenter', function() {
                    this.style.transform = this.classList.contains('stat-card') ? 'scale(1.05)' : 'translateY(-10px)';
                });
                
                el.addEventListener('mouseleave', function() {
                    this.style.transform = this.classList.contains('stat-card') ? 'scale(1)' : 'translateY(0)';
                });
            });

            // Fallback untuk gambar yang tidak ditemukan
            const images = document.querySelectorAll('img');
            images.forEach(img => {
                img.addEventListener('error', function() {
                    this.style.display = 'none';
                    const fallback = this.nextElementSibling;
                    if (fallback && (fallback.classList.contains('image-fallback') || fallback.classList.contains('team-image-fallback'))) {
                        fallback.style.display = 'flex';
                    }
                });
            });
        });
    </script>
</body>
</html>