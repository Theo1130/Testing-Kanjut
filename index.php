<?php
// File: index.php
include 'config.php';
$coffee = new Coffee($db);
$categories = $coffee->getAllCategories();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BONGSU - Premium Coffee Experience</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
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
            --light-cream: #F5EDE1;
            --transparent-white: rgba(255, 255, 255, 0.25);
            --transparent-brown: rgba(139, 94, 60, 0.2);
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
            overflow-x: hidden;
        }
        
        /* Header Styles */
        header {
            background: rgba(139, 94, 60, 0.9);
            color: var(--white);
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }
        
        header.scrolled {
            padding: 0.5rem 0;
            background: rgba(139, 94, 60, 0.95);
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
            transition: transform 0.3s ease;
        }
        
        .logo:hover {
            transform: scale(1.05);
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
        
        /* Hero Section */
        .hero {
            height: 100vh;
            background: linear-gradient(rgba(60, 40, 20, 0.4), rgba(25, 18, 10, 0.3)), 
                        url('https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: var(--white);
            margin-top: 80px;
            position: relative;
            overflow: hidden;
        }
        
        .hero::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            backdrop-filter: blur(2px) brightness(1.1);
            z-index: 0;
        }
        
        .hero-content {
            transform: translateY(50px);
            opacity: 0;
            transition: all 1s ease;
            position: relative;
            z-index: 1;
        }
        
        .hero-content.animated {
            transform: translateY(0);
            opacity: 1;
        }
        
        .hero-content h1 {
            font-size: 4rem;
            margin-bottom: 1rem;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            color: var(--cream);
        }
        
        .hero-content p {
            font-size: 1.5rem;
            margin-bottom: 2rem;
            opacity: 0.9;
            color: var(--gold);
        }
        
        .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }
        
        /* Floating elements in hero */
        .floating-element {
            position: absolute;
            background: rgba(230, 200, 156, 0.3);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
            z-index: 1;
        }
        
        .floating-element:nth-child(1) {
            width: 50px;
            height: 50px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }
        
        .floating-element:nth-child(2) {
            width: 30px;
            height: 30px;
            top: 60%;
            right: 15%;
            animation-delay: 2s;
        }
        
        .floating-element:nth-child(3) {
            width: 40px;
            height: 40px;
            bottom: 20%;
            left: 20%;
            animation-delay: 4s;
        }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(180deg);
            }
        }
        
        /* Menu Section */
        .section {
            padding: 5rem 2rem;
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }
        
        /* PERBAIKAN: Section Title - Lebih Terlihat */
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
            background: rgba(255, 255, 255, 0.9);
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(139, 94, 60, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(139, 94, 60, 0.1);
        }
        
        .section-title h2 {
            font-size: 3rem;
            color: var(--dark-brown);
            margin-bottom: 1rem;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(139, 94, 60, 0.1);
        }
        
        .section-title p {
            color: var(--dark-text);
            font-size: 1.3rem;
            font-weight: 500;
            opacity: 0.9;
        }
        
        /* PERBAIKAN: Categories Styles - Lebih Terlihat */
        .categories {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 3rem;
            flex-wrap: wrap;
            background: rgba(255, 255, 255, 0.95);
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(139, 94, 60, 0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(139, 94, 60, 0.1);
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
            font-size: 1rem;
        }
        
        .category-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--brown), var(--light-brown));
            transition: left 0.3s;
            z-index: -1;
        }
        
        .category-btn.active, .category-btn:hover {
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(139, 94, 60, 0.3);
        }
        
        .category-btn.active::before, .category-btn:hover::before {
            left: 0;
        }
        
        /* PERBAIKAN: MULTI-ITEM CAROUSEL STYLES - Fixed Overlapping */
        .carousel-container {
            position: relative;
            width: 100%;
            margin: 0 auto;
            overflow: hidden;
            border-radius: 20px;
            padding: 0 100px;
        }
        
        .carousel-wrapper {
            position: relative;
            width: 100%;
            padding: 3rem 0;
        }
        
        .carousel-track {
            display: flex;
            transition: transform 0.5s ease-in-out;
            gap: 2.5rem;
        }
        
        .carousel-slide {
            display: flex;
            gap: 2.5rem;
            min-width: 100%;
            justify-content: center;
            align-items: stretch;
            flex-shrink: 0;
        }
        
        /* PERBAIKAN: Coffee Card dengan spacing yang lebih baik */
        .coffee-card {
            flex: 0 0 calc(25% - 2rem);
            min-width: 280px;
            max-width: 300px;
            background: var(--white);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(139, 94, 60, 0.15);
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(139, 94, 60, 0.1);
            position: relative;
            overflow: hidden;
            margin: 0.5rem;
        }
        
        .coffee-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.5s;
        }
        
        .coffee-card:hover::before {
            left: 100%;
        }
        
        .coffee-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(139, 94, 60, 0.25);
        }
        
        .coffee-image {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--brown), var(--light-brown));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 2rem;
            margin: 0 auto 1.5rem;
            transition: all 0.3s ease;
        }
        
        .coffee-card:hover .coffee-image {
            transform: scale(1.1) rotate(5deg);
        }
        
        .coffee-info {
            padding: 0;
        }
        
        .coffee-name {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--dark-brown);
        }
        
        .coffee-description {
            color: var(--dark-text);
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            line-height: 1.6;
            height: 60px;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
        }
        
        .coffee-price {
            font-size: 1.3rem;
            font-weight: bold;
            color: var(--brown);
            margin-bottom: 1.5rem;
        }
        
        .order-btn {
            background: linear-gradient(135deg, var(--brown), var(--light-brown));
            color: var(--white);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            width: 100%;
        }
        
        .order-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(139, 94, 60, 0.3);
        }
        
        /* PERBAIKAN: Carousel Navigation - Lebih Besar dan Jauh dari Edge */
        .carousel-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(139, 94, 60, 0.95);
            color: var(--white);
            border: none;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            transition: all 0.3s ease;
            z-index: 10;
            box-shadow: 0 8px 25px rgba(0,0,0,0.4);
            border: 3px solid var(--gold);
        }
        
        .carousel-nav:hover {
            background: var(--dark-brown);
            transform: translateY(-50%) scale(1.15);
            box-shadow: 0 12px 30px rgba(0,0,0,0.5);
        }
        
        .carousel-prev {
            left: 0;
        }
        
        .carousel-next {
            right: 0;
        }
        
        .carousel-dots {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 3rem;
        }
        
        .carousel-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--light-brown);
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .carousel-dot.active {
            background: var(--brown);
            transform: scale(1.2);
        }
        
        /* Promo Section */
        .promo-section {
            text-align: center;
            padding: 4rem 2rem;
            background: linear-gradient(135deg, var(--brown), var(--light-brown));
            color: var(--white);
            border-radius: 20px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(139, 94, 60, 0.3);
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .promo-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            transform: rotate(45deg);
            animation: shine 3s infinite;
        }
        
        @keyframes shine {
            0% {
                transform: rotate(45deg) translateX(-100%);
            }
            100% {
                transform: rotate(45deg) translateX(100%);
            }
        }
        
        /* Footer */
        footer {
            background: var(--dark-brown);
            color: var(--cream);
            padding: 3rem 2rem;
            position: relative;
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
            margin-bottom: 1rem;
        }
        
        .footer-section a {
            color: var(--cream);
            text-decoration: none;
            transition: color 0.3s;
            position: relative;
        }
        
        .footer-section a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 1px;
            bottom: -2px;
            left: 0;
            background: var(--gold);
            transition: width 0.3s;
        }
        
        .footer-section a:hover::after {
            width: 100%;
        }
        
        .footer-section a:hover {
            color: var(--gold);
        }
        
        .copyright {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid var(--light-brown);
            color: var(--light-brown);
        }
        
        /* Scroll to top button */
        .scroll-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: var(--brown);
            color: var(--white);
            border: none;
            border-radius: 50%;
            cursor: pointer;
            display: none;
            justify-content: center;
            align-items: center;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        
        .scroll-to-top:hover {
            background: var(--dark-brown);
            transform: translateY(-3px);
        }
        
        /* Loading animation */
        .loading-bar {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--brown), var(--light-brown));
            width: 0%;
            z-index: 1001;
            transition: width 0.3s ease;
        }
        
        /* PERBAIKAN: Responsive Design untuk Perubahan Baru */
        @media (max-width: 1400px) {
            .section {
                max-width: 1200px;
            }
            
            .coffee-card {
                flex: 0 0 calc(33.333% - 2rem);
                min-width: 250px;
                max-width: 280px;
            }
            
            .carousel-container {
                padding: 0 90px;
            }
            
            .carousel-nav {
                width: 75px;
                height: 75px;
                font-size: 1.8rem;
            }
        }
        
        @media (max-width: 1200px) {
            .carousel-container {
                padding: 0 80px;
            }
            
            .coffee-card {
                flex: 0 0 calc(33.333% - 2rem);
                min-width: 220px;
                max-width: 250px;
            }
            
            .carousel-nav {
                width: 70px;
                height: 70px;
                font-size: 1.6rem;
            }
            
            .section-title h2 {
                font-size: 2.8rem;
            }
            
            .section-title p {
                font-size: 1.2rem;
            }
        }
        
        @media (max-width: 992px) {
            .carousel-container {
                padding: 0 70px;
            }
            
            .coffee-card {
                flex: 0 0 calc(50% - 2rem);
                min-width: 200px;
                max-width: 230px;
                padding: 1.5rem;
            }
            
            .carousel-slide {
                gap: 2rem;
            }
            
            .carousel-nav {
                width: 65px;
                height: 65px;
                font-size: 1.5rem;
            }
            
            .categories {
                padding: 1rem;
            }
            
            .category-btn {
                padding: 0.8rem 1.5rem;
                font-size: 0.9rem;
            }
            
            .section-title {
                padding: 2rem;
            }
            
            .section-title h2 {
                font-size: 2.5rem;
            }
            
            .section-title p {
                font-size: 1.1rem;
            }
        }
        
        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }
            
            .hero-content h1 {
                font-size: 2.5rem;
            }
            
            .hero-content p {
                font-size: 1.2rem;
            }
            
            .floating-element {
                display: none;
            }
            
            .carousel-container {
                padding: 0 60px;
            }
            
            .carousel-slide {
                gap: 1.5rem;
            }
            
            .coffee-card {
                flex: 0 0 calc(50% - 1rem);
                min-width: 180px;
                max-width: 200px;
                padding: 1.2rem;
            }
            
            .carousel-nav {
                width: 60px;
                height: 60px;
                font-size: 1.4rem;
            }
            
            .coffee-image {
                width: 80px;
                height: 80px;
                font-size: 1.5rem;
            }
            
            .coffee-name {
                font-size: 1.1rem;
            }
            
            .coffee-description {
                font-size: 0.8rem;
                height: 50px;
            }
            
            .categories {
                padding: 0.8rem;
                gap: 0.5rem;
            }
            
            .category-btn {
                padding: 0.7rem 1.2rem;
                font-size: 0.85rem;
            }
            
            .section-title {
                padding: 1.5rem;
            }
            
            .section-title h2 {
                font-size: 2.2rem;
            }
            
            .section-title p {
                font-size: 1rem;
            }
        }
        
        @media (max-width: 576px) {
            .carousel-container {
                padding: 0 50px;
            }
            
            .coffee-card {
                flex: 0 0 calc(100% - 1rem);
                min-width: 160px;
                max-width: 180px;
                padding: 1rem;
                margin: 0.3rem;
            }
            
            .carousel-slide {
                gap: 1rem;
            }
            
            .carousel-nav {
                width: 55px;
                height: 55px;
                font-size: 1.3rem;
            }
            
            .categories {
                padding: 0.5rem;
                gap: 0.3rem;
            }
            
            .category-btn {
                padding: 0.6rem 1rem;
                font-size: 0.8rem;
            }
            
            .section-title {
                padding: 1rem;
            }
            
            .section-title h2 {
                font-size: 2rem;
            }
            
            .section-title p {
                font-size: 0.9rem;
            }
        }

        #menu {
            background: url('https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=2000&q=80')
                        center center / cover no-repeat;
            width: 100%;
            position: relative;
            color: var(--white);
            background-attachment: fixed;
            padding: 5rem 2rem;
            overflow: hidden;
        }

        #menu::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(rgba(60, 40, 20, 0.4), rgba(25, 18, 10, 0.3));
            z-index: 0;
        }

        #menu .section-title,
        #menu .categories,
        #menu .carousel-container {
            position: relative;
            z-index: 1;
        }

        /* Particle background for hero */
        .particles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }

        .particle {
            position: absolute;
            background: rgba(230, 200, 156, 0.5);
            border-radius: 50%;
            animation: particle-float 15s infinite linear;
        }

        @keyframes particle-float {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100px) rotate(360deg);
                opacity: 0;
            }
        }

        /* Fade in animation for sections */
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(15px);}
            to {opacity: 1; transform: translateY(0);}
        }

        .fade-in {
            animation: fadeIn 1s ease forwards;
        }

    </style>
</head>
<body>
    <!-- Loading Bar -->
    <div class="loading-bar" id="loadingBar"></div>
    
    <!-- Scroll to Top Button -->
    <button class="scroll-to-top" id="scrollToTop">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- Header -->
    <header id="mainHeader">
        <div class="nav-container">
            <a href="index.php" class="logo">BONG<span>SU</span></a>
            
            <ul class="nav-menu">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="#menu">Menu</a></li>
                <li><a href="promo.php">Promo</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="faq.php">FAQ</a></li>
            </ul>
            
            <div class="nav-actions">
                <a href="login.php" class="btn btn-secondary">Login</a>
                <a href="order.php" class="btn btn-primary">Order Now</a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="particles" id="particlesContainer"></div>
        <div class="floating-element"></div>
        <div class="floating-element"></div>
        <div class="floating-element"></div>
        
        <div class="hero-content" id="heroContent">
            <h1>BONGSU COFFEE</h1>
            <p>Where Every Cup Tells a Story</p>
            <div class="hero-buttons">
                <a href="order.php" class="btn btn-primary">Order Now</a>
                <a href="#menu" class="btn btn-secondary">View Menu</a>
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    <section class="section" id="menu">
        <div class="section-title fade-in">
            <h2>Our Coffee Selection</h2>
            <p>Discover the perfect blend for your taste</p>
        </div>
        
        <div class="categories fade-in">
            <button class="category-btn active" onclick="filterCarousel('all')">All</button>
            <?php foreach ($categories as $category): ?>
            <button class="category-btn" onclick="filterCarousel(<?= $category['id'] ?>)">
                <?= $category['name'] ?>
            </button>
            <?php endforeach; ?>
        </div>
        
        <!-- Carousel Container -->
        <div class="carousel-container fade-in">
            <div class="carousel-wrapper">
                <button class="carousel-nav carousel-prev" onclick="prevSlide()">
                    <i class="fas fa-chevron-left"></i>
                </button>
                
                <div class="carousel-track" id="carouselTrack">
                    <!-- Slides will be generated by JavaScript -->
                </div>
                
                <button class="carousel-nav carousel-next" onclick="nextSlide()">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
            
            <div class="carousel-dots" id="carouselDots">
                <!-- Dots will be generated by JavaScript -->
            </div>
        </div>
    </section>

    <!-- Promo Section -->
    <section class="section">
        <div class="promo-section fade-in">
            <h2>Special Offers</h2>
            <p>Discover amazing discounts and exclusive promotions on our premium coffee selection</p>
            <div class="hero-buttons">
                <a href="promo.php" class="btn" style="background: var(--cream); color: var(--brown);">View All Promos</a>
                <a href="register.php" class="btn" style="border: 2px solid var(--cream); color: var(--cream); background: transparent;">Get Discount</a>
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
                <p><a href="#menu">Menu</a></p>
                <p><a href="promo.php">Promotions</a></p>
                <p><a href="about.php">About Us</a></p>
                <p><a href="faq.php">FAQ</a></p>
            </div>
        </div>
        
        <div class="copyright">
            <p>&copy; 2024 BONGSU COFFEE. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Carousel functionality
        let currentSlide = 0;
        let itemsPerSlide = 4;
        let allCoffeeItems = <?php echo json_encode($coffee->getAllCoffees()); ?>;
        let filteredItems = [...allCoffeeItems];
        let slides = [];
        let track = document.getElementById('carouselTrack');
        let dotsContainer = document.getElementById('carouselDots');
        let autoSlideInterval;

        // Update items per slide based on screen size
        function updateItemsPerSlide() {
            if (window.innerWidth < 576) {
                itemsPerSlide = 1;
            } else if (window.innerWidth < 768) {
                itemsPerSlide = 2;
            } else if (window.innerWidth < 992) {
                itemsPerSlide = 2;
            } else if (window.innerWidth < 1200) {
                itemsPerSlide = 3;
            } else {
                itemsPerSlide = 4;
            }
        }

        // Create slides from items
        function createSlides(items) {
            const slides = [];
            for (let i = 0; i < items.length; i += itemsPerSlide) {
                const slideItems = items.slice(i, i + itemsPerSlide);
                slides.push(slideItems);
            }
            return slides;
        }

        // Render carousel
        function renderCarousel() {
            updateItemsPerSlide();
            slides = createSlides(filteredItems);
            track.innerHTML = '';
            
            if (slides.length === 0) {
                track.innerHTML = '<div class="carousel-slide"><div class="coffee-card" style="visibility: hidden;"></div></div>';
                createDots();
                updateCarousel();
                return;
            }
            
            slides.forEach((slideItems, slideIndex) => {
                const slide = document.createElement('div');
                slide.className = 'carousel-slide';
                
                slideItems.forEach(item => {
                    // PERBAIKAN: Format harga dalam IDR dengan pemisah ribuan
                    const formattedPrice = new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR',
                        minimumFractionDigits: 0,
                        maximumFractionDigits: 0
                    }).format(item.price);
                    
                    const coffeeCard = `
                        <div class="coffee-card" data-category="${item.category_id}">
                            <div class="coffee-image">
                                <i class="fas fa-coffee"></i>
                            </div>
                            <div class="coffee-info">
                                <div class="coffee-name">${item.name}</div>
                                <div class="coffee-description">${item.description}</div>
                                <div class="coffee-price">${formattedPrice}</div>
                                <a href="order.php?coffee=${item.id}" class="order-btn">
                                    Order Now
                                </a>
                            </div>
                        </div>
                    `;
                    slide.innerHTML += coffeeCard;
                });
                
                // Fill empty slots if needed
                while (slide.children.length < itemsPerSlide) {
                    slide.innerHTML += '<div class="coffee-card" style="visibility: hidden;"></div>';
                }
                
                track.appendChild(slide);
            });
            
            createDots();
            updateCarousel();
        }

        // Create dots for carousel
        function createDots() {
            dotsContainer.innerHTML = '';
            if (slides.length <= 1) return;
            
            slides.forEach((_, index) => {
                const dot = document.createElement('button');
                dot.className = 'carousel-dot' + (index === currentSlide ? ' active' : '');
                dot.onclick = () => goToSlide(index);
                dotsContainer.appendChild(dot);
            });
        }

        // Update carousel position
        function updateCarousel() {
            if (slides.length > 0) {
                track.style.transform = `translateX(-${currentSlide * 100}%)`;
                
                // Update dots
                document.querySelectorAll('.carousel-dot').forEach((dot, index) => {
                    dot.classList.toggle('active', index === currentSlide);
                });
            }
        }

        // Next slide
        function nextSlide() {
            if (slides.length > 1) {
                currentSlide = (currentSlide + 1) % slides.length;
                updateCarousel();
                resetAutoSlide();
            }
        }

        // Previous slide
        function prevSlide() {
            if (slides.length > 1) {
                currentSlide = (currentSlide - 1 + slides.length) % slides.length;
                updateCarousel();
                resetAutoSlide();
            }
        }

        // Go to specific slide
        function goToSlide(index) {
            currentSlide = index;
            updateCarousel();
            resetAutoSlide();
        }

        // Filter carousel by category
        function filterCarousel(categoryId) {
            if (categoryId === 'all') {
                filteredItems = [...allCoffeeItems];
            } else {
                filteredItems = allCoffeeItems.filter(item => 
                    item.category_id == categoryId
                );
            }
            
            currentSlide = 0;
            renderCarousel();
            resetAutoSlide();
            
            // Update active category button
            document.querySelectorAll('.category-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
        }

        // Auto slide functionality
        function startAutoSlide() {
            if (slides.length > 1) {
                autoSlideInterval = setInterval(nextSlide, 5000);
            }
        }

        function resetAutoSlide() {
            clearInterval(autoSlideInterval);
            startAutoSlide();
        }

        // Pause auto slide on hover
        document.querySelector('.carousel-container').addEventListener('mouseenter', () => {
            clearInterval(autoSlideInterval);
        });

        document.querySelector('.carousel-container').addEventListener('mouseleave', () => {
            startAutoSlide();
        });

        // Initialize carousel
        function initCarousel() {
            updateItemsPerSlide();
            renderCarousel();
            startAutoSlide();
        }

        // Loading animation
        window.addEventListener('load', function() {
            const loadingBar = document.getElementById('loadingBar');
            loadingBar.style.width = '100%';
            setTimeout(() => {
                loadingBar.style.opacity = '0';
                setTimeout(() => {
                    loadingBar.remove();
                }, 300);
            }, 500);
            
            // Initialize carousel after page load
            initCarousel();
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            renderCarousel();
        });

        // Scroll progress
        window.addEventListener('scroll', function() {
            const scrollTop = document.documentElement.scrollTop;
            const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const scrollProgress = (scrollTop / scrollHeight) * 100;
            
            if (document.getElementById('loadingBar')) {
                document.getElementById('loadingBar').style.width = scrollProgress + '%';
            }
        });

        // Header scroll effect
        const header = document.getElementById('mainHeader');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 100) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Scroll to top button
        const scrollToTopBtn = document.getElementById('scrollToTop');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                scrollToTopBtn.style.display = 'flex';
            } else {
                scrollToTopBtn.style.display = 'none';
            }
        });

        scrollToTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Hero content animation
        const heroContent = document.getElementById('heroContent');
        window.addEventListener('load', function() {
            setTimeout(() => {
                heroContent.classList.add('animated');
            }, 500);
        });

        // Particle background
        function createParticles() {
            const container = document.getElementById('particlesContainer');
            const particleCount = 30;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                
                // Random properties
                const size = Math.random() * 5 + 2;
                const left = Math.random() * 100;
                const animationDuration = Math.random() * 20 + 10;
                const animationDelay = Math.random() * 5;
                
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                particle.style.left = `${left}%`;
                particle.style.animationDuration = `${animationDuration}s`;
                particle.style.animationDelay = `${animationDelay}s`;
                
                container.appendChild(particle);
            }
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

        // Initialize particles when page loads
        window.addEventListener('load', createParticles);

        // Parallax effect for menu section
        window.addEventListener('scroll', function() {
            const scrolled = window.pageYOffset;
            const menuSection = document.getElementById('menu');
            if (menuSection) {
                const rate = scrolled * -0.5;
                menuSection.style.backgroundPosition = `center ${rate}px`;
            }
        });

        // Fade in animation for sections on scroll
        const fadeElements = document.querySelectorAll('.fade-in');
        const fadeObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animation = 'fadeIn 1s ease forwards';
                    fadeObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        fadeElements.forEach(el => {
            fadeObserver.observe(el);
        });

        // Keyboard navigation for carousel
        document.addEventListener('keydown', function(e) {
            if (e.key === 'ArrowLeft') {
                prevSlide();
            } else if (e.key === 'ArrowRight') {
                nextSlide();
            }
        });

    </script>
</body>
</html>