<?php
// File: order.php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Define image path - SESUAIKAN DENGAN ADMIN PANEL
define('COFFEE_IMAGES_PATH', 'assets/menu/');
define('DEFAULT_COFFEE_IMAGE', 'assets/images/default-coffee.jpg');

$coffee = new Coffee($db);
$order_class = new Order($db);

$categories = $coffee->getAllCategories();
$cart = $_SESSION['cart'] ?? [];

// Add to cart - FIXED VERSION
if (isset($_POST['add_to_cart'])) {
    $coffee_id = $_POST['coffee_id'];
    $quantity = $_POST['quantity'] ?? 1;
    $size = $_POST['size'] ?? 'medium';
    $sugar_level = $_POST['sugar_level'] ?? 'normal';
    $milk_type = $_POST['milk_type'] ?? 'regular';
    $temperature = $_POST['temperature'] ?? 'hot';
    $special_instructions = $_POST['special_instructions'] ?? '';
    
    $coffee_data = $coffee->getCoffeeById($coffee_id);
    
    if ($coffee_data) {
        // PERHITUNGAN HARGA - UKURAN DIKALI, LAINNYA DITAMBAH
        $base_price = $coffee_data['price'];
        
        // Price multiplier for size (DIKALI)
        $size_multiplier = 1;
        if ($size === 'large') $size_multiplier = 1.3; // +30%
        if ($size === 'small') $size_multiplier = 0.8; // -20%
        
        $size_adjusted_price = $base_price * $size_multiplier;
        
        // Additional fixed price for temperature and milk (DITAMBAH)
        $additional_price = 0;
        
        // Additional price for temperature
        if ($temperature === 'iced') $additional_price += 3000; // +3k
        if ($temperature === 'blended') $additional_price += 5000; // +5k
        
        // Additional price for milk type
        if ($milk_type === 'almond') $additional_price += 5000; // +5k
        if ($milk_type === 'soy') $additional_price += 3000; // +3k
        if ($milk_type === 'oat') $additional_price += 4000; // +4k
        if ($milk_type === 'coconut') $additional_price += 3000; // +3k
        
        $unit_price = $size_adjusted_price + $additional_price;
        $subtotal = $unit_price * $quantity;
        
        $cart_item = [
            'coffee_id' => $coffee_id,
            'name' => $coffee_data['name'],
            'quantity' => $quantity,
            'size' => $size,
            'sugar_level' => $sugar_level,
            'milk_type' => $milk_type,
            'temperature' => $temperature,
            'unit_price' => $unit_price,
            'subtotal' => $subtotal,
            'special_instructions' => $special_instructions,
            'category_name' => $coffee_data['category_name'],
            'image_url' => $coffee_data['image_url'] // Tambahkan image_url ke cart
        ];
        
        // Check if cart exists, if not create it
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        // Add item to cart
        $_SESSION['cart'][] = $cart_item;
        
        // Show success message
        $_SESSION['success_message'] = "{$coffee_data['name']} added to cart successfully!";
        
        // Redirect to refresh page and show updated cart
        header("Location: order.php");
        exit;
    } else {
        $_SESSION['error_message'] = "Coffee item not found!";
        header("Location: order.php");
        exit;
    }
}

// Remove from cart - FIXED VERSION
if (isset($_GET['remove_from_cart'])) {
    $index = (int)$_GET['remove_from_cart'];
    if (isset($cart[$index])) {
        $removed_item = $cart[$index];
        unset($cart[$index]);
        $_SESSION['cart'] = array_values($cart); // Reindex array
        $_SESSION['success_message'] = "{$removed_item['name']} removed from cart!";
    } else {
        $_SESSION['error_message'] = "Item not found in cart!";
    }
    header("Location: order.php");
    exit;
}

// Clear cart - FIXED VERSION
if (isset($_POST['clear_cart'])) {
    if (!empty($_SESSION['cart'])) {
        $_SESSION['success_message'] = "Cart cleared successfully!";
    }
    $_SESSION['cart'] = [];
    $cart = [];
    header("Location: order.php");
    exit;
}

// Process order - FIXED VERSION dengan DEBUGGING
if (isset($_POST['process_order'])) {
    if (empty($cart)) {
        $_SESSION['error_message'] = "Your cart is empty!";
        header("Location: order.php");
        exit;
    }
    
    $order_data = [
        'user_id' => $_SESSION['user_id'],
        'order_type' => $_POST['order_type'],
        'table_number' => $_POST['table_number'] ?? null,
        'notes' => $_POST['notes'] ?? '',
        'total_amount' => array_sum(array_column($cart, 'subtotal'))
    ];
    
    try {
        // DEBUG: Log data sebelum create order
        error_log("=== ORDER CREATION DEBUG ===");
        error_log("User ID: " . $order_data['user_id']);
        error_log("Order Type: " . $order_data['order_type']);
        error_log("Total Amount: " . $order_data['total_amount']);
        error_log("Cart Items Count: " . count($cart));
        
        $order_id = $order_class->createOrder($order_data, $cart);
        
        // DEBUG: Cek status order yang baru dibuat
        $new_order = $order_class->getOrderById($order_id);
        error_log("New Order Created - ID: " . $order_id . ", Status: " . $new_order['status']);
        
        $_SESSION['cart'] = [];
        $_SESSION['success_message'] = "Order created successfully! Order ID: #" . $order_id;
        header("Location: payment.php?order_id=" . $order_id);
        exit;
    } catch (Exception $e) {
        error_log("Order Creation Failed: " . $e->getMessage());
        $_SESSION['error_message'] = "Failed to create order: " . $e->getMessage();
        header("Location: order.php");
        exit;
    }
}

// Calculate total amount - FIXED VERSION
$total_amount = 0;
if (!empty($cart)) {
    $total_amount = array_sum(array_column($cart, 'subtotal'));
}

// Get success/error messages
$success_message = $_SESSION['success_message'] ?? '';
$error_message = $_SESSION['error_message'] ?? '';
unset($_SESSION['success_message'], $_SESSION['error_message']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Coffee - BONGSU</title>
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
            --light-silver: #F8F9FA;
            --border: #E5E5E5;
            --success: #28a745;
            --danger: #dc3545;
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

        /* Popup Overlay */
        .popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 2000;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .popup-overlay.active {
            display: flex;
            opacity: 1;
        }

        .popup-content {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            transform: scale(0.7);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .popup-overlay.active .popup-content {
            transform: scale(1);
        }

        .popup-header {
            background: linear-gradient(135deg, var(--brown), var(--light-brown));
            color: var(--white);
            padding: 2rem;
            border-radius: 20px 20px 0 0;
            position: relative;
        }

        .popup-close {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: var(--white);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            transition: all 0.3s ease;
        }

        .popup-close:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: rotate(90deg);
        }

        .popup-body {
            padding: 2rem;
        }

        /* Coffee Image Styles */
        .coffee-image {
            width: 100%;
            height: 180px;
            border-radius: 8px;
            margin-bottom: 1rem;
            overflow: hidden;
            position: relative;
            background: linear-gradient(135deg, var(--brown), var(--light-brown));
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .coffee-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .coffee-card:hover .coffee-image img {
            transform: scale(1.1);
        }

        .coffee-image .image-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 3rem;
            background: linear-gradient(135deg, var(--brown), var(--light-brown));
        }

        .popup-coffee-image {
            width: 100%;
            height: 200px;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, var(--brown), var(--light-brown));
        }

        .popup-coffee-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .popup-coffee-image .image-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 4rem;
            background: linear-gradient(135deg, var(--brown), var(--light-brown));
        }

        .cart-item-image {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            overflow: hidden;
            margin-right: 1rem;
            flex-shrink: 0;
            background: linear-gradient(135deg, var(--brown), var(--light-brown));
        }

        .cart-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .cart-item-image .image-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 1.2rem;
            background: linear-gradient(135deg, var(--brown), var(--light-brown));
        }

        .popup-coffee-name {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--dark-brown);
            margin-bottom: 0.5rem;
        }

        .popup-coffee-category {
            display: inline-block;
            background: var(--gold);
            color: var(--dark-brown);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .popup-coffee-description {
            color: var(--dark-text);
            line-height: 1.6;
            margin-bottom: 1.5rem;
            font-size: 1rem;
        }

        .popup-coffee-details {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 10px;
            backdrop-filter: blur(5px);
        }

        .popup-detail-item {
            text-align: center;
            flex: 1;
        }

        .popup-detail-item i {
            font-size: 1.5rem;
            color: var(--brown);
            margin-bottom: 0.5rem;
        }

        .popup-detail-label {
            font-size: 0.8rem;
            color: var(--dark-text);
            margin-bottom: 0.25rem;
        }

        .popup-detail-value {
            font-weight: 600;
            color: var(--dark-brown);
        }

        .popup-price {
            font-size: 2rem;
            font-weight: bold;
            color: var(--brown);
            text-align: center;
            margin-bottom: 2rem;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 10px;
            backdrop-filter: blur(5px);
        }
        
        /* Success Message */
        .alert-message {
            position: fixed;
            top: 100px;
            right: 20px;
            padding: 1rem 1.5rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            z-index: 3000;
            transform: translateX(400px);
            transition: transform 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            backdrop-filter: blur(5px);
        }

        .alert-message.show {
            transform: translateX(0);
        }

        .alert-success {
            background: rgba(40, 167, 69, 0.9);
            color: white;
            border: 1px solid rgba(40, 167, 69, 0.3);
        }

        .alert-error {
            background: rgba(220, 53, 69, 0.9);
            color: white;
            border: 1px solid rgba(220, 53, 69, 0.3);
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
            max-width: 1400px;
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
        
        /* Main Container - Lebih Lebar */
        .main-container {
            max-width: 1400px;
            margin: 100px auto 2rem;
            padding: 0 1rem;
        }
        
        .page-header {
            background: linear-gradient(135deg, var(--brown), var(--light-brown));
            color: var(--white);
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(139, 94, 60, 0.3);
        }
        
        .page-header h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            font-weight: 700;
            color: var(--cream);
        }
        
        .page-header p {
            opacity: 0.9;
            font-size: 1.1rem;
            color: var(--gold);
        }
        
        .back-link {
            display: inline-block;
            margin-top: 1rem;
            color: var(--cream);
            text-decoration: none;
            font-weight: 500;
        }
        
        .back-link:hover {
            text-decoration: underline;
            color: var(--gold);
        }
        
        /* Order Layout - Menu Full Height dengan Scroll External */
        .order-layout {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 2rem;
            align-items: start;
        }
        
        /* Menu Section - Tanpa Scroll Internal */
        .menu-section {
            background: rgba(255, 255, 255, 0.7);
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            overflow: visible;
            display: flex;
            flex-direction: column;
            height: auto;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .section-header {
            padding: 1.5rem;
            background: rgba(139, 94, 60, 0.1);
            border-bottom: 1px solid var(--border);
            font-weight: 600;
            color: var(--dark-brown);
            font-size: 1.2rem;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        
        .section-body {
            padding: 1.5rem;
            flex: 1;
            overflow: visible;
        }
        
        .categories {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            position: sticky;
            top: 80px;
            background: rgba(255, 255, 255, 0.7);
            padding: 1rem 0;
            z-index: 5;
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(5px);
        }
        
        .category-btn {
            padding: 0.75rem 1.25rem;
            border: 1px solid var(--border);
            background: rgba(255, 255, 255, 0.7);
            color: var(--dark-text);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 500;
            font-size: 0.9rem;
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
        
        /* Coffee Grid - Lebih Banyak Kolom */
        .coffee-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }
        
        .coffee-card {
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 12px;
            padding: 1.5rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: rgba(255, 255, 255, 0.7);
            position: relative;
            display: flex;
            flex-direction: column;
            min-height: 450px;
            cursor: pointer;
            backdrop-filter: blur(5px);
        }
        
        .coffee-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 12px 25px rgba(139, 94, 60, 0.15);
            border-color: var(--brown);
        }
        
        .coffee-category {
            position: absolute;
            top: -10px;
            left: 1rem;
            background: var(--gold);
            color: var(--dark-brown);
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 600;
        }
        
        .coffee-name {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--dark-brown);
        }
        
        .coffee-description {
            color: var(--dark-text);
            font-size: 0.9rem;
            margin-bottom: 1rem;
            line-height: 1.5;
            flex: 1;
        }
        
        .coffee-price {
            font-size: 1.1rem;
            font-weight: bold;
            color: var(--brown);
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }
        
        .coffee-details {
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            color: var(--dark-text);
            margin-bottom: 1rem;
        }
        
        .caffeine-level {
            padding: 0.3rem 0.6rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.75rem;
        }
        
        .caffeine-high { background: #ff6b6b; color: white; }
        .caffeine-medium { background: #ffd93d; color: black; }
        .caffeine-low { background: #6bcf7f; color: white; }
        
        .customization-form {
            margin-top: auto;
        }
        
        .form-group {
            margin-bottom: 0.75rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.25rem;
            font-weight: 500;
            color: var(--dark-brown);
            font-size: 0.85rem;
        }
        
        .form-control {
            width: 100%;
            padding: 0.7rem;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 0.85rem;
            background: rgba(255, 255, 255, 0.5);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(5px);
        }
        
        .form-control:focus {
            border-color: var(--brown);
            box-shadow: 0 0 0 2px rgba(139, 94, 60, 0.1);
            transform: scale(1.02);
            background: rgba(255, 255, 255, 0.8);
        }
        
        .btn {
            padding: 0.85rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            display: inline-block;
            text-align: center;
            font-size: 0.95rem;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--brown), var(--light-brown));
            color: var(--white);
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--light-brown), var(--brown));
        }
        
        .btn-success {
            background: var(--success);
            color: var(--white);
        }
        
        .btn-success:hover {
            background: #218838;
            box-shadow: 0 8px 20px rgba(40, 167, 69, 0.3);
        }
        
        .btn-danger {
            background: var(--danger);
            color: var(--white);
        }
        
        .btn-danger:hover {
            background: #c82333;
        }
        
        .btn-small {
            padding: 0.6rem 1rem;
            font-size: 0.85rem;
        }
        
        /* Cart Section - Sticky Position */
        .cart-section {
            background: rgba(255, 255, 255, 0.7);
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 120px;
            height: auto;
            max-height: calc(100vh - 140px);
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .cart-section .section-body {
            overflow-y: auto;
            flex: 1;
        }
        
        .cart-items {
            margin-bottom: 1rem;
        }
        
        .cart-item {
            display: flex;
            align-items: start;
            padding: 1rem;
            border-bottom: 1px solid var(--border);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: rgba(255, 255, 255, 0.5);
            margin-bottom: 0.5rem;
            border-radius: 8px;
        }
        
        .cart-item-info {
            flex: 1;
        }
        
        .cart-item-name {
            font-weight: 600;
            margin-bottom: 0.25rem;
            font-size: 0.95rem;
            color: var(--dark-brown);
        }
        
        .cart-item-category {
            font-size: 0.7rem;
            color: var(--dark-brown);
            background: rgba(230, 200, 156, 0.3);
            padding: 0.2rem 0.5rem;
            border-radius: 8px;
            display: inline-block;
            margin-bottom: 0.4rem;
        }
        
        .cart-item-details {
            font-size: 0.8rem;
            color: var(--dark-text);
            margin-bottom: 0.4rem;
            line-height: 1.4;
        }
        
        .cart-item-price {
            color: var(--brown);
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .cart-total {
            font-size: 1.3rem;
            font-weight: bold;
            color: var(--brown);
            text-align: right;
            margin: 1rem 0;
            padding-top: 1rem;
            border-top: 2px solid var(--border);
        }
        
        .order-info {
            background: rgba(255, 255, 255, 0.5);
            padding: 1.25rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            backdrop-filter: blur(5px);
        }
        
        .order-info h4 {
            margin-bottom: 0.75rem;
            color: var(--dark-brown);
            font-size: 1.1rem;
        }
        
        .empty-cart {
            text-align: center;
            padding: 2rem;
            color: var(--dark-text);
        }
        
        .empty-cart i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
            color: var(--brown);
        }
        
        .empty-cart p {
            font-size: 1.1rem;
        }
        
        .preparation-time {
            font-size: 0.8rem;
            color: var(--dark-text);
            margin-top: 0.4rem;
        }
        
        .cart-actions {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }
        
        .checkout-btn {
            width: 100%;
            padding: 1.1rem;
            font-size: 1.1rem;
            font-weight: 600;
        }
        
        /* Loading animation */
        .fa-spin {
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Animation classes */
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        @keyframes bounce {
            0%, 20%, 53%, 80%, 100% {
                transform: translate3d(0,0,0);
            }
            40%, 43% {
                transform: translate3d(0,-8px,0);
            }
            70% {
                transform: translate3d(0,-4px,0);
            }
            90% {
                transform: translate3d(0,-2px,0);
            }
        }
        
        @keyframes slideInUp {
            from {
                transform: translate3d(0, 40px, 0);
                opacity: 0;
            }
            to {
                transform: translate3d(0, 0, 0);
                opacity: 1;
            }
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        
        .bounce {
            animation: bounce 1s ease infinite;
        }
        
        .slide-in-up {
            animation: slideInUp 0.6s ease forwards;
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease forwards;
        }
        
        /* Smooth Scrolling */
        html {
            scroll-behavior: smooth;
        }
        
        /* Responsive Design */
        @media (max-width: 1200px) {
            .main-container {
                max-width: 1200px;
            }
            
            .coffee-grid {
                grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            }
        }
        
        @media (max-width: 1024px) {
            .order-layout {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .cart-section {
                position: relative;
                top: 0;
                max-height: none;
                order: -1;
            }
            
            .coffee-grid {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            }
            
            .main-container {
                max-width: 1000px;
            }
            
            .categories {
                position: relative;
                top: 0;
            }
        }
        
        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }
            
            .coffee-grid {
                grid-template-columns: 1fr;
            }
            
            .categories {
                overflow-x: auto;
                padding-bottom: 0.5rem;
            }
            
            .main-container {
                margin: 90px auto 1rem;
                padding: 0 0.5rem;
            }
            
            .coffee-card {
                min-height: auto;
                padding: 1.25rem;
            }
            
            .page-header {
                padding: 1.5rem;
            }
            
            .page-header h1 {
                font-size: 2rem;
            }

            .popup-content {
                width: 95%;
                margin: 1rem;
            }

            .popup-header {
                padding: 1.5rem;
            }

            .popup-body {
                padding: 1.5rem;
            }

            .alert-message {
                top: 80px;
                right: 10px;
                left: 10px;
            }
        }
        
        @media (max-width: 480px) {
            .nav-container {
                padding: 0 1rem;
            }
            
            .coffee-grid {
                grid-template-columns: 1fr;
            }
            
            .categories {
                flex-wrap: nowrap;
                overflow-x: auto;
            }

            .popup-coffee-details {
                flex-direction: column;
                gap: 1rem;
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
                <li><a href="#menu">Menu</a></li>
                <li><a href="promo.php">Promo</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="faq.php">FAQ</a></li>
            </ul>
            
            <div class="nav-actions">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="index.php" class="btn btn-primary">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-secondary">Login</a>
                    <a href="register.php" class="btn btn-primary">Order Now</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Alert Messages -->
    <?php if ($success_message): ?>
    <div class="alert-message alert-success show" id="successMessage">
        <i class="fas fa-check-circle"></i> <?= $success_message ?>
    </div>
    <?php endif; ?>

    <?php if ($error_message): ?>
    <div class="alert-message alert-error show" id="errorMessage">
        <i class="fas fa-exclamation-circle"></i> <?= $error_message ?>
    </div>
    <?php endif; ?>

    <!-- Popup Modal -->
    <div class="popup-overlay" id="coffeePopup">
        <div class="popup-content">
            <div class="popup-header">
                <button class="popup-close" onclick="closePopup()">
                    <i class="fas fa-times"></i>
                </button>
                <div class="popup-coffee-image">
                    <div id="popupCoffeeImage">
                        <div class="image-placeholder">
                            <i class="fas fa-coffee"></i>
                        </div>
                    </div>
                </div>
                <h2 class="popup-coffee-name" id="popupCoffeeName"></h2>
                <span class="popup-coffee-category" id="popupCoffeeCategory"></span>
            </div>
            <div class="popup-body">
                <p class="popup-coffee-description" id="popupCoffeeDescription"></p>
                
                <div class="popup-coffee-details">
                    <div class="popup-detail-item">
                        <i class="fas fa-clock"></i>
                        <div class="popup-detail-label">Preparation</div>
                        <div class="popup-detail-value" id="popupPreparationTime"></div>
                    </div>
                    <div class="popup-detail-item">
                        <i class="fas fa-bolt"></i>
                        <div class="popup-detail-label">Caffeine</div>
                        <div class="popup-detail-value" id="popupCaffeineLevel"></div>
                    </div>
                    <div class="popup-detail-item">
                        <i class="fas fa-fire"></i>
                        <div class="popup-detail-label">Temperature</div>
                        <div class="popup-detail-value">Hot/Iced</div>
                    </div>
                </div>
                
                <div class="popup-price" id="popupPrice"></div>
                
                <form method="POST" class="customization-form" id="popupOrderForm">
                    <input type="hidden" name="coffee_id" id="popupCoffeeId">
                    
                    <div class="form-group">
                        <label>Size</label>
                        <select name="size" class="form-control" required>
                            <option value="small">Small (-20%)</option>
                            <option value="medium" selected>Medium</option>
                            <option value="large">Large (+30%)</option>
                        </select>
                    </div>
                    
                    <div class="form-group" id="milkTypeGroup" style="display: none;">
                        <label>Milk Type</label>
                        <select name="milk_type" class="form-control">
                            <option value="regular" selected>Regular Milk</option>
                            <option value="almond">Almond Milk (+5k)</option>
                            <option value="soy">Soy Milk (+3k)</option>
                            <option value="oat">Oat Milk (+4k)</option>
                            <option value="coconut">Coconut Milk (+3k)</option>
                        </select>
                    </div>
                    
                    <div class="form-group" id="sugarLevelGroup" style="display: none;">
                        <label>Sugar Level</label>
                        <select name="sugar_level" class="form-control">
                            <option value="less">Less Sugar</option>
                            <option value="normal" selected>Normal</option>
                            <option value="extra">Extra Sugar</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Temperature</label>
                        <select name="temperature" class="form-control" required>
                            <option value="hot" selected>Hot</option>
                            <option value="iced">Iced (+3k)</option>
                            <option value="blended">Blended (+5k)</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Special Instructions</label>
                        <textarea name="special_instructions" class="form-control" rows="2" placeholder="Any special requests..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Quantity</label>
                        <input type="number" name="quantity" value="1" min="1" max="10" class="form-control" required>
                    </div>
                    
                    <button type="submit" name="add_to_cart" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="main-container">
        <div class="page-header">
            <h1><i class="fas fa-coffee"></i> Order Your Premium Coffee</h1>
            <p>Discover our specialty coffee selection from Indonesian single-origin beans</p>
            <a href="index.php" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
        </div>
        
        <div class="order-layout">
            <!-- Menu Section - Tanpa Scroll Internal -->
            <div class="menu-section">
                <div class="section-header">
                    <i class="fas fa-mug-hot"></i> Premium Coffee Menu
                </div>
                <div class="section-body">
                    <div class="categories">
                        <button class="category-btn active" onclick="showCategory('all')">All Coffees</button>
                        <?php foreach ($categories as $category): ?>
                        <button class="category-btn" onclick="showCategory(<?= $category['id'] ?>)">
                            <?= $category['name'] ?>
                        </button>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="coffee-grid">
                        <?php foreach ($categories as $category): ?>
                            <?php $coffees = $coffee->getCoffeesByCategory($category['id']); ?>
                            <?php foreach ($coffees as $coffee_item): ?>
                            <div class="coffee-card" data-category="<?= $category['id'] ?>" 
                                 onclick="showCoffeePopup(<?= htmlspecialchars(json_encode($coffee_item), ENT_QUOTES, 'UTF-8') ?>, '<?= $category['name'] ?>')">
                                <div class="coffee-category"><?= $category['name'] ?></div>
                                <div class="coffee-image">
                                    <?php if (!empty($coffee_item['image_url']) && file_exists('assets/menu/' . $coffee_item['image_url'])): ?>
                                        <img src="assets/menu/<?= $coffee_item['image_url'] ?>" alt="<?= $coffee_item['name'] ?>" 
                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div class="image-placeholder" style="display: none;">
                                            <i class="fas fa-coffee"></i>
                                        </div>
                                    <?php else: ?>
                                        <div class="image-placeholder">
                                            <i class="fas fa-coffee"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="coffee-name"><?= $coffee_item['name'] ?></div>
                                <div class="coffee-description"><?= $coffee_item['description'] ?></div>
                                
                                <div class="coffee-details">
                                    <div class="preparation-time">
                                        <i class="fas fa-clock"></i> <?= $coffee_item['preparation_time'] ?> mins
                                    </div>
                                    <div class="caffeine-level caffeine-<?= $coffee_item['caffeine_level'] ?>">
                                        <?= ucfirst($coffee_item['caffeine_level']) ?>
                                    </div>
                                </div>
                                
                                <div class="coffee-price">
                                    IDR <?= number_format($coffee_item['price'], 0, ',', '.') ?>
                                </div>
                                
                                <button type="button" class="btn btn-primary" style="width: 100%; margin-top: auto;">
                                    <i class="fas fa-eye"></i> View Details
                                </button>
                            </div>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <!-- Cart Section - Sticky -->
            <div class="cart-section">
                <div class="section-header">
                    <i class="fas fa-shopping-cart"></i> Your Coffee Order
                    <?php if (!empty($cart)): ?>
                    <span style="float: right; font-size: 0.9rem;">
                        <?= count($cart) ?> items
                    </span>
                    <?php endif; ?>
                </div>
                <div class="section-body">
                    <?php if (empty($cart)): ?>
                        <div class="empty-cart">
                            <i class="fas fa-shopping-cart"></i>
                            <p>Your cart is empty</p>
                            <p style="font-size: 0.9rem; margin-top: 0.5rem;">Add some premium coffee to get started!</p>
                        </div>
                    <?php else: ?>
                        <div class="cart-items">
                            <?php foreach ($cart as $index => $item): ?>
                            <div class="cart-item">
                                <div class="cart-item-image">
                                    <?php if (!empty($item['image_url']) && file_exists('assets/menu/' . $item['image_url'])): ?>
                                        <img src="assets/menu/<?= $item['image_url'] ?>" alt="<?= $item['name'] ?>"
                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div class="image-placeholder" style="display: none;">
                                            <i class="fas fa-coffee"></i>
                                        </div>
                                    <?php else: ?>
                                        <div class="image-placeholder">
                                            <i class="fas fa-coffee"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="cart-item-info">
                                    <div class="cart-item-name"><?= $item['name'] ?></div>
                                    <div class="cart-item-category"><?= $item['category_name'] ?? 'Coffee' ?></div>
                                    <div class="cart-item-details">
                                        Size: <?= ucfirst($item['size']) ?> | 
                                        <?php if (isset($item['sugar_level'])): ?>
                                        Sugar: <?= ucfirst($item['sugar_level']) ?> | 
                                        <?php endif; ?>
                                        <?php if (isset($item['milk_type'])): ?>
                                        Milk: <?= ucfirst($item['milk_type']) ?> | 
                                        <?php endif; ?>
                                        Temp: <?= ucfirst($item['temperature']) ?>
                                        <?php if ($item['special_instructions']): ?>
                                        <br>Note: <?= $item['special_instructions'] ?>
                                        <?php endif; ?>
                                    </div>
                                    <div class="cart-item-price">
                                        <?= $item['quantity'] ?> × IDR <?= number_format($item['unit_price'], 0, ',', '.') ?>
                                    </div>
                                </div>
                                <div>
                                    <a href="?remove_from_cart=<?= $index ?>" class="btn btn-danger btn-small remove-cart-item">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="cart-total">
                            Total: IDR <?= number_format($total_amount, 0, ',', '.') ?>
                        </div>
                        
                        <form method="POST">
                            <div class="order-info">
                                <h4><i class="fas fa-info-circle"></i> Order Details</h4>
                                
                                <div class="form-group">
                                    <label>Order Type</label>
                                    <select name="order_type" class="form-control" required>
                                        <option value="dine_in">Dine In</option>
                                        <option value="takeaway">Takeaway</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>Table Number (for Dine In)</label>
                                    <input type="text" name="table_number" class="form-control" placeholder="e.g., T01">
                                </div>
                                
                                <div class="form-group">
                                    <label>Additional Notes</label>
                                    <textarea name="notes" class="form-control" rows="2" placeholder="Any special requests for your order..."></textarea>
                                </div>
                            </div>
                            
                            <div class="cart-actions">
                                <button type="submit" name="clear_cart" class="btn btn-danger" style="flex: 1;">
                                    <i class="fas fa-trash"></i> Clear Cart
                                </button>
                            </div>
                            
                            <button type="submit" name="process_order" class="btn btn-success checkout-btn">
                                <i class="fas fa-credit-card"></i> Checkout - IDR <?= number_format($total_amount, 0, ',', '.') ?>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Popup functions
        function showCoffeePopup(coffee, categoryName) {
            const popup = document.getElementById('coffeePopup');
            const form = document.getElementById('popupOrderForm');
            
            // Fill popup content
            document.getElementById('popupCoffeeName').textContent = coffee.name;
            document.getElementById('popupCoffeeCategory').textContent = categoryName;
            document.getElementById('popupCoffeeDescription').textContent = coffee.description;
            document.getElementById('popupPreparationTime').textContent = coffee.preparation_time + ' mins';
            document.getElementById('popupCaffeineLevel').textContent = coffee.caffeine_level.charAt(0).toUpperCase() + coffee.caffeine_level.slice(1);
            document.getElementById('popupPrice').textContent = 'IDR ' + Number(coffee.price).toLocaleString('id-ID');
            document.getElementById('popupCoffeeId').value = coffee.id;
            
            // Set coffee image in popup
            const popupImage = document.getElementById('popupCoffeeImage');
            if (coffee.image_url) {
                popupImage.innerHTML = `<img src="assets/menu/${coffee.image_url}" alt="${coffee.name}" 
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="image-placeholder" style="display: none;"><i class="fas fa-coffee"></i></div>`;
            } else {
                popupImage.innerHTML = '<div class="image-placeholder"><i class="fas fa-coffee"></i></div>';
            }
            
            // Show/hide milk and sugar options based on category
            const milkTypeGroup = document.getElementById('milkTypeGroup');
            const sugarLevelGroup = document.getElementById('sugarLevelGroup');
            
            // Show milk and sugar for espresso-based drinks (categories 1 and 4)
            if ([1, 4].includes(coffee.category_id)) {
                milkTypeGroup.style.display = 'block';
                sugarLevelGroup.style.display = 'block';
            } else {
                milkTypeGroup.style.display = 'none';
                sugarLevelGroup.style.display = 'none';
            }
            
            // Reset form
            form.reset();
            form.querySelector('input[name="quantity"]').value = 1;
            
            // Show popup
            popup.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closePopup() {
            const popup = document.getElementById('coffeePopup');
            popup.classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        // Close popup when clicking outside
        document.getElementById('coffeePopup').addEventListener('click', function(e) {
            if (e.target === this) {
                closePopup();
            }
        });

        // Close popup with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closePopup();
            }
        });

        // Category filtering with smooth animation
        function showCategory(categoryId) {
            const coffeeCards = document.querySelectorAll('.coffee-card');
            const categoryBtns = document.querySelectorAll('.category-btn');
            
            // Update active category button with animation
            categoryBtns.forEach(btn => {
                btn.classList.remove('active');
                btn.style.transform = 'scale(1)';
            });
            event.target.classList.add('active');
            event.target.style.transform = 'scale(1.05)';
            
            // Animate cards
            coffeeCards.forEach((card, index) => {
                const isVisible = categoryId === 'all' || card.dataset.category == categoryId;
                
                if (isVisible) {
                    // Hide first, then show with animation
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    card.style.display = 'flex';
                    
                    setTimeout(() => {
                        card.style.transition = 'all 0.4s ease';
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 50 + index * 50); // Stagger animation
                } else {
                    // Hide with animation
                    card.style.transition = 'all 0.3s ease';
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(-10px)';
                    
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 300);
                }
            });
        }

        // Simple form submission - let PHP handle everything
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-hide success messages
            setTimeout(() => {
                const successMessage = document.getElementById('successMessage');
                const errorMessage = document.getElementById('errorMessage');
                
                if (successMessage) {
                    successMessage.classList.remove('show');
                }
                if (errorMessage) {
                    errorMessage.classList.remove('show');
                }
            }, 5000);
            
            // Coffee card hover effects
            const coffeeCards = document.querySelectorAll('.coffee-card');
            coffeeCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-8px) scale(1.02)';
                    this.style.boxShadow = '0 12px 25px rgba(139, 94, 60, 0.15)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                    this.style.boxShadow = '0 5px 15px rgba(0,0,0,0.08)';
                });
            });
            
            // Remove from cart animation
            const removeButtons = document.querySelectorAll('.remove-cart-item');
            removeButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const cartItem = this.closest('.cart-item');
                    
                    // Animate removal
                    cartItem.style.transition = 'all 0.3s ease';
                    cartItem.style.opacity = '0';
                    cartItem.style.transform = 'translateX(100%)';
                    cartItem.style.height = '0';
                    cartItem.style.margin = '0';
                    cartItem.style.padding = '0';
                    
                    setTimeout(() => {
                        window.location.href = this.href;
                    }, 300);
                });
            });
            
            // Clear cart confirmation with animation
            const clearCartBtn = document.querySelector('button[name="clear_cart"]');
            if (clearCartBtn) {
                clearCartBtn.addEventListener('click', function(e) {
                    if (!confirm('Are you sure you want to clear your cart?')) {
                        e.preventDefault();
                        return;
                    }
                    
                    // Animation for clearing cart
                    const cartItems = document.querySelectorAll('.cart-item');
                    cartItems.forEach((item, index) => {
                        setTimeout(() => {
                            item.style.transition = 'all 0.3s ease';
                            item.style.opacity = '0';
                            item.style.transform = 'translateX(-100%)';
                        }, index * 100);
                    });
                });
            }
            
            // Checkout button animation
            const checkoutBtn = document.querySelector('.checkout-btn');
            if (checkoutBtn) {
                checkoutBtn.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px) scale(1.02)';
                    this.style.boxShadow = '0 8px 20px rgba(40, 167, 69, 0.3)';
                });
                
                checkoutBtn.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                    this.style.boxShadow = '';
                });
            }
            
            // Add pulse animation to category buttons
            setTimeout(() => {
                const categoryBtns = document.querySelectorAll('.category-btn');
                categoryBtns.forEach((btn, index) => {
                    setTimeout(() => {
                        btn.style.animation = 'pulse 2s infinite';
                    }, index * 200);
                });
            }, 1000);
        });
    </script>
</body>
</html>