<?php
// File: payment.php

include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['order_id'])) {
    header("Location: order.php");
    exit;
}

$order_id = $_GET['order_id'];
$user_id = $_SESSION['user_id'];

// Ambil data order dari database
$order_query = $db->prepare("
    SELECT o.*, u.name as customer_name 
    FROM orders o 
    LEFT JOIN users u ON o.user_id = u.id 
    WHERE o.id = ? AND o.user_id = ?
");
$order_query->execute([$order_id, $user_id]);
$order_data = $order_query->fetch(PDO::FETCH_ASSOC);

if (!$order_data) {
    header("Location: order.php");
    exit;
}

// Ambil items order
$items_query = $db->prepare("
    SELECT oi.*, cm.name as coffee_name 
    FROM order_items oi 
    LEFT JOIN coffee_menu cm ON oi.coffee_id = cm.id 
    WHERE oi.order_id = ?
");
$items_query->execute([$order_id]);
$order_items = $items_query->fetchAll(PDO::FETCH_ASSOC);

// Ambil promo yang sudah di-claim oleh user
$claimed_promos_query = $db->prepare("
    SELECT p.* 
    FROM promo_claims pc 
    LEFT JOIN promos p ON pc.promo_id = p.id 
    WHERE pc.user_id = ? 
    AND p.is_active = 1 
    AND p.start_date <= NOW() 
    AND p.end_date >= NOW()
");
$claimed_promos_query->execute([$user_id]);
$available_promos = $claimed_promos_query->fetchAll(PDO::FETCH_ASSOC);

// Convert ke format yang mudah digunakan
$promo_codes = [];
foreach ($available_promos as $promo) {
    $promo_codes[$promo['promo_code']] = $promo;
}

// Initialize variables
$applied_promo = null;
$discounted_amount = $order_data['total_amount'];
$discount_amount = 0;
$applied_promo_code = '';

// Check if promo is already applied from session
if (isset($_SESSION['applied_promo']) && isset($_SESSION['applied_promo_code'])) {
    $applied_promo_code = $_SESSION['applied_promo_code'];
    if (isset($promo_codes[$applied_promo_code])) {
        $applied_promo = $promo_codes[$applied_promo_code];
        $discount_amount = $_SESSION['discount_amount'] ?? 0;
        $discounted_amount = $_SESSION['discounted_amount'] ?? $order_data['total_amount'];
    }
}

// Apply promo jika ada
if (isset($_POST['apply_promo'])) {
    $promo_code = strtoupper(trim($_POST['promo_code']));
    
    if (isset($promo_codes[$promo_code])) {
        $applied_promo = $promo_codes[$promo_code];
        
        // Calculate discount
        if ($applied_promo['discount_type'] == 'percentage') {
            $discount_amount = $order_data['total_amount'] * ($applied_promo['discount_value'] / 100);
            
            // Apply max discount if exists
            if ($applied_promo['max_discount'] && $discount_amount > $applied_promo['max_discount']) {
                $discount_amount = $applied_promo['max_discount'];
            }
        } else {
            $discount_amount = $applied_promo['discount_value'];
        }
        
        // Check minimum purchase
        if ($applied_promo['min_purchase'] > 0 && $order_data['total_amount'] < $applied_promo['min_purchase']) {
            $_SESSION['promo_error'] = "Minimum purchase IDR " . number_format($applied_promo['min_purchase'], 0, ',', '.') . " required for this promo.";
            $applied_promo = null;
            $discount_amount = 0;
            $discounted_amount = $order_data['total_amount'];
            $applied_promo_code = '';
        } else {
            // Ensure discount doesn't exceed order total
            if ($discount_amount > $order_data['total_amount']) {
                $discount_amount = $order_data['total_amount'];
            }
            
            $discounted_amount = $order_data['total_amount'] - $discount_amount;
            
            // Save to session
            $_SESSION['applied_promo'] = $applied_promo;
            $_SESSION['discount_amount'] = $discount_amount;
            $_SESSION['discounted_amount'] = $discounted_amount;
            $_SESSION['applied_promo_code'] = $promo_code;
            $applied_promo_code = $promo_code;
            
            $_SESSION['promo_success'] = "Promo successfully applied!";
        }
        
    } else {
        $_SESSION['promo_error'] = "Invalid promo code or promo has expired.";
    }
    
    // Redirect to prevent form resubmission
    header("Location: payment.php?order_id=" . $order_id);
    exit;
}

// Remove promo jika requested
if (isset($_POST['remove_promo'])) {
    unset($_SESSION['applied_promo']);
    unset($_SESSION['discount_amount']);
    unset($_SESSION['discounted_amount']);
    unset($_SESSION['applied_promo_code']);
    unset($_SESSION['promo_error']);
    unset($_SESSION['promo_success']);
    
    $applied_promo = null;
    $discount_amount = 0;
    $discounted_amount = $order_data['total_amount'];
    $applied_promo_code = '';
    
    // Redirect to prevent form resubmission
    header("Location: payment.php?order_id=" . $order_id);
    exit;
}

// Generate transaction ID untuk pembayaran
$transaction_id = 'TRX' . date('YmdHis') . rand(100, 999);

// Process payment - SIMPLIFIED VERSION
if (isset($_POST['process_payment'])) {
    $payment_method = $_POST['payment_method'];
    
    try {
        $db->beginTransaction();
        
        // Update order dengan discount
        $update_order = $db->prepare("UPDATE orders SET total_amount = ? WHERE id = ?");
        $update_order->execute([$discounted_amount, $order_id]);
        
        // Simpan data payment
        $insert_payment = $db->prepare("
            INSERT INTO payments (order_id, amount, payment_method, payment_status, transaction_id, paid_at) 
            VALUES (?, ?, ?, 'paid', ?, NOW())
        ");
        $insert_payment->execute([$order_id, $discounted_amount, $payment_method, $transaction_id]);
        
        // Update order status
        $update_status = $db->prepare("UPDATE orders SET status = 'pending' WHERE id = ?");
        $update_status->execute([$order_id]);
        
        // Hapus promo claim jika digunakan
        if ($applied_promo) {
            $delete_claim = $db->prepare("DELETE FROM promo_claims WHERE user_id = ? AND promo_id = ?");
            $delete_claim->execute([$user_id, $applied_promo['id']]);
        }
        
        $db->commit();
        
        // Clear session data
        unset($_SESSION['applied_promo']);
        unset($_SESSION['discount_amount']);
        unset($_SESSION['discounted_amount']);
        unset($_SESSION['applied_promo_code']);
        
        $_SESSION['payment_success'] = true;
        header("Location: receipt.php?order_id=" . $order_id . "&transaction_id=" . $transaction_id);
        exit;
        
    } catch (Exception $e) {
        $db->rollBack();
        $_SESSION['payment_error'] = "Terjadi kesalahan saat memproses pembayaran. Silakan coba lagi.";
        error_log("Payment error: " . $e->getMessage());
    }
}

// Set default payment method
$selected_payment_method = isset($_POST['payment_method']) ? $_POST['payment_method'] : 'qris';
$selected_ewallet = isset($_POST['selected_ewallet']) ? $_POST['selected_ewallet'] : 'gopay';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - BONGSU</title>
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
            --dark-text: #5D4037;
            --dark-brown: #654321;
            --light-cream: #F5EDE1;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --border: #E0E0E0;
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
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
            margin-top: 80px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--dark-brown);
            margin-bottom: 0.5rem;
        }
        
        .header p {
            font-size: 1.1rem;
            color: var(--dark-text);
        }
        
        .payment-container {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 2.5rem;
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .order-summary, .payment-methods {
            background: rgba(255, 255, 255, 0.7);
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            overflow: hidden;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .section-header {
            padding: 1.5rem 2rem;
            background: rgba(139, 94, 60, 0.1);
            border-bottom: 1px solid var(--border);
            font-weight: 600;
            color: var(--dark-brown);
            font-size: 1.25rem;
        }
        
        .section-body {
            padding: 2rem;
        }
        
        .promo-section {
            margin-bottom: 1.5rem;
            padding: 1.5rem;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 12px;
            backdrop-filter: blur(5px);
        }
        
        .promo-form {
            display: flex;
            gap: 0.75rem;
        }
        
        .promo-input {
            flex: 1;
            padding: 0.875rem 1rem;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
            background: rgba(255, 255, 255, 0.8);
        }
        
        .promo-input:focus {
            outline: none;
            border-color: var(--brown);
            box-shadow: 0 0 0 3px rgba(139, 94, 60, 0.1);
            background: rgba(255, 255, 255, 0.9);
        }
        
        .btn {
            padding: 0.875rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--brown), var(--light-brown));
            color: white;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--light-brown), var(--brown));
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(139, 94, 60, 0.3);
        }
        
        .btn-secondary {
            background: var(--dark-text);
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .btn-success {
            background: var(--success);
            color: white;
        }
        
        .btn-success:hover {
            background: #218838;
        }
        
        .btn:disabled {
            background: #6c757d;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        
        .promo-success {
            margin-top: 1rem;
            padding: 0.75rem 1rem;
            background: rgba(40, 167, 69, 0.2);
            color: #155724;
            border-radius: 8px;
            border: 1px solid rgba(40, 167, 69, 0.3);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            backdrop-filter: blur(5px);
        }
        
        .available-promos {
            margin-top: 1rem;
            font-size: 0.9rem;
            color: var(--dark-text);
        }
        
        .available-promos strong {
            color: var(--brown);
        }
        
        .order-details {
            background: rgba(255, 255, 255, 0.5);
            padding: 1.25rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
            backdrop-filter: blur(5px);
        }
        
        .order-item {
            display: flex;
            justify-content: space-between;
            padding: 1.25rem 0;
            border-bottom: 1px solid var(--border);
        }
        
        .order-item:last-child {
            border-bottom: none;
        }
        
        .order-total {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--brown);
            text-align: right;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 2px solid var(--border);
        }
        
        .discount-item {
            color: var(--success);
            font-weight: 600;
        }
        
        .payment-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .payment-option {
            border: 2px solid var(--border);
            border-radius: 12px;
            padding: 1.5rem;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(5px);
        }
        
        .payment-option:hover {
            border-color: var(--brown);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(139, 94, 60, 0.15);
        }
        
        .payment-option.selected {
            border-color: var(--brown);
            background: rgba(139, 94, 60, 0.05);
        }
        
        .payment-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--brown);
        }
        
        .payment-option strong {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
            color: var(--dark-brown);
        }
        
        .payment-option small {
            color: var(--dark-text);
        }
        
        .payment-details {
            margin-top: 1.5rem;
            padding: 1.5rem;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 12px;
            border-left: 4px solid var(--brown);
            backdrop-filter: blur(5px);
        }
        
        .qris-container {
            text-align: center;
            padding: 1.5rem;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            margin: 1rem 0;
            backdrop-filter: blur(5px);
        }
        
        .qris-code {
            width: 200px;
            height: 200px;
            margin: 0 auto 1rem;
            border: 1px solid var(--border);
            padding: 10px;
            background: white;
            border-radius: 8px;
        }
        
        .qris-code img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 8px;
        }
        
        .countdown {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark-brown);
            text-align: center;
            margin: 1rem 0;
            padding: 0.75rem;
            background: rgba(255, 243, 205, 0.7);
            border-radius: 8px;
            border: 1px solid rgba(255, 234, 167, 0.5);
            backdrop-filter: blur(5px);
        }
        
        .ewallet-selection {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.75rem;
            margin: 1rem 0;
        }
        
        .ewallet-option {
            padding: 1rem 0.5rem;
            border: 1px solid var(--border);
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(5px);
        }
        
        .ewallet-option:hover {
            border-color: var(--brown);
            background: rgba(139, 94, 60, 0.05);
        }
        
        .ewallet-option.selected {
            border-color: var(--brown);
            background: rgba(139, 94, 60, 0.05);
        }
        
        .ewallet-logo {
            width: 50px;
            height: 50px;
            margin: 0 auto 0.5rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1rem;
            color: white;
        }
        
        .payment-instructions {
            background: rgba(231, 243, 255, 0.7);
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
            font-size: 0.9rem;
            backdrop-filter: blur(5px);
        }
        
        .payment-submit-btn {
            margin-top: 2rem;
        }
        
        .hidden {
            display: none;
        }
        
        .alert {
            padding: 1rem 1.25rem;
            margin: 1rem 0;
            border-radius: 8px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            backdrop-filter: blur(5px);
        }
        
        .alert-success {
            background: rgba(40, 167, 69, 0.2);
            color: #155724;
            border: 1px solid rgba(40, 167, 69, 0.3);
        }
        
        .alert-danger {
            background: rgba(220, 53, 69, 0.2);
            color: #721c24;
            border: 1px solid rgba(220, 53, 69, 0.3);
        }
        
        .cancelled-notification {
            background: rgba(220, 53, 69, 0.2);
            color: #721c24;
            padding: 1.5rem;
            border-radius: 12px;
            text-align: center;
            margin: 2rem 0;
            border: 1px solid rgba(220, 53, 69, 0.3);
            backdrop-filter: blur(5px);
        }
        
        .cancelled-notification i {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--danger);
        }
        
        .cancelled-notification h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }
        
        .cancelled-notification p {
            font-size: 1rem;
            margin-bottom: 1rem;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in {
            animation: fadeIn 0.6s ease forwards;
        }
        
        @media (max-width: 768px) {
            .payment-container {
                grid-template-columns: 1fr;
            }
            
            .container {
                padding: 1rem;
                margin-top: 60px;
            }
            
            .payment-options {
                grid-template-columns: 1fr;
            }
            
            .ewallet-selection {
                grid-template-columns: repeat(2, 1fr);
            }

            .promo-form {
                flex-direction: column;
            }

            .header h1 {
                font-size: 2rem;
            }
        }

        @media (max-width: 480px) {
            .ewallet-selection {
                grid-template-columns: 1fr;
            }

            .section-body {
                padding: 1.5rem;
            }

            .qris-code {
                width: 150px;
                height: 150px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header fade-in">
            <h1>Payment</h1>
            <p>Complete your order #<?= $order_data['order_number'] ?></p>
        </div>

        <!-- Display Messages -->
        <?php if (isset($_SESSION['promo_success'])): ?>
            <div class="alert alert-success fade-in">
                <i class="fas fa-check-circle"></i> <?= $_SESSION['promo_success'] ?>
                <?php unset($_SESSION['promo_success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['promo_error'])): ?>
            <div class="alert alert-danger fade-in">
                <i class="fas fa-exclamation-circle"></i> <?= $_SESSION['promo_error'] ?>
                <?php unset($_SESSION['promo_error']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['payment_error'])): ?>
            <div class="alert alert-danger fade-in">
                <i class="fas fa-exclamation-circle"></i> <?= $_SESSION['payment_error'] ?>
                <?php unset($_SESSION['payment_error']); ?>
            </div>
        <?php endif; ?>
        
        <div class="payment-container">
            <!-- Order Summary -->
            <div class="order-summary fade-in">
                <div class="section-header">
                    <i class="fas fa-receipt"></i> Order Summary
                </div>
                <div class="section-body">
                    <!-- Promo Code Section -->
                    <div class="promo-section">
                        <form method="POST" class="promo-form">
                            <input type="text" name="promo_code" class="promo-input" placeholder="Enter promo code" 
                                   value="<?= htmlspecialchars($applied_promo_code) ?>" 
                                   <?= $applied_promo ? 'disabled' : '' ?>>
                            
                            <?php if ($applied_promo): ?>
                                <button type="submit" name="remove_promo" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Remove
                                </button>
                            <?php else: ?>
                                <button type="submit" name="apply_promo" class="btn btn-primary">
                                    <i class="fas fa-tag"></i> Apply
                                </button>
                            <?php endif; ?>
                        </form>
                        
                        <?php if ($applied_promo): ?>
                        <div class="promo-success">
                            <i class="fas fa-check-circle"></i> 
                            Promo applied: <?= htmlspecialchars($applied_promo['name']) ?> 
                            (-<?= $applied_promo['discount_type'] == 'percentage' ? $applied_promo['discount_value'] . '%' : 'IDR ' . number_format($applied_promo['discount_value'], 0, ',', '.') ?>)
                        </div>
                        <?php endif; ?>
                        
                        <!-- Tampilkan available promo codes -->
                        <?php if (!$applied_promo && count($available_promos) > 0): ?>
                        <div class="available-promos">
                            <strong><i class="fas fa-gift"></i> Available promo codes:</strong> 
                            <?php 
                            $promo_list = [];
                            foreach($available_promos as $promo) {
                                $promo_list[] = $promo['promo_code'] . ' (' . ($promo['discount_type'] == 'percentage' ? $promo['discount_value'] . '%' : 'IDR ' . number_format($promo['discount_value'], 0, ',', '.')) . ')';
                            }
                            echo implode(', ', $promo_list);
                            ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="order-details">
                        <strong><i class="fas fa-user"></i> Customer:</strong> <?= htmlspecialchars($order_data['customer_name']) ?><br>
                        <strong><i class="fas fa-shopping-bag"></i> Order Type:</strong> <?= ucfirst(str_replace('_', ' ', $order_data['order_type'])) ?><br>
                        <?php if ($order_data['table_number']): ?>
                        <strong><i class="fas fa-chair"></i> Table:</strong> <?= $order_data['table_number'] ?><br>
                        <?php endif; ?>
                        <strong><i class="fas fa-calendar"></i> Order Date:</strong> <?= date('M d, Y H:i', strtotime($order_data['created_at'])) ?>
                    </div>
                    
                    <?php foreach ($order_items as $item): ?>
                    <div class="order-item">
                        <div>
                            <strong><?= htmlspecialchars($item['coffee_name']) ?></strong><br>
                            <small>
                                <i class="fas fa-cube"></i> Size: <?= ucfirst($item['size']) ?> | 
                                <i class="fas fa-cube"></i> Sugar: <?= ucfirst($item['sugar_level']) ?> | 
                                <i class="fas fa-cube"></i> Milk: <?= ucfirst($item['milk_type']) ?> | 
                                <i class="fas fa-thermometer-half"></i> Temp: <?= ucfirst($item['temperature']) ?>
                            </small>
                        </div>
                        <div>
                            <?= $item['quantity'] ?> × IDR <?= number_format($item['unit_price'], 0, ',', '.') ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <!-- Discount Display -->
                    <?php if ($applied_promo): ?>
                    <div class="order-item" style="border-bottom: none;">
                        <div>
                            <strong>Subtotal</strong>
                        </div>
                        <div>
                            IDR <?= number_format($order_data['total_amount'], 0, ',', '.') ?>
                        </div>
                    </div>
                    
                    <div class="order-item discount-item" style="border-bottom: none;">
                        <div>
                            <strong><i class="fas fa-tag"></i> Discount (<?= htmlspecialchars($applied_promo['name']) ?>)</strong>
                        </div>
                        <div>
                            - IDR <?= number_format($discount_amount, 0, ',', '.') ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="order-total">
                        <i class="fas fa-coins"></i> Total: IDR <?= number_format($discounted_amount, 0, ',', '.') ?>
                    </div>
                </div>
            </div>
            
            <!-- Payment Methods -->
            <div class="payment-methods fade-in">
                <div class="section-header">
                    <i class="fas fa-credit-card"></i> Payment Methods
                </div>
                <div class="section-body">
                    <form method="POST" id="paymentForm">
                        <input type="hidden" name="selected_ewallet" id="selected_ewallet_input" value="<?= $selected_ewallet ?>">
                        
                        <div class="payment-options">
                            <div class="payment-option <?= $selected_payment_method == 'qris' ? 'selected' : '' ?>" 
                                 onclick="document.getElementById('payment_method_qris').checked = true; showPaymentDetails('qris');">
                                <div class="payment-icon">
                                    <i class="fas fa-qrcode"></i>
                                </div>
                                <div>
                                    <strong>QRIS</strong><br>
                                    <small>Scan QR Code</small>
                                </div>
                                <input type="radio" name="payment_method" id="payment_method_qris" value="qris" 
                                       <?= $selected_payment_method == 'qris' ? 'checked' : '' ?> style="display: none;" required>
                            </div>
                            
                            <div class="payment-option <?= $selected_payment_method == 'ewallet' ? 'selected' : '' ?>" 
                                 onclick="document.getElementById('payment_method_ewallet').checked = true; showPaymentDetails('ewallet');">
                                <div class="payment-icon">
                                    <i class="fas fa-mobile-alt"></i>
                                </div>
                                <div>
                                    <strong>E-Wallet</strong><br>
                                    <small>Gopay, OVO, Dana</small>
                                </div>
                                <input type="radio" name="payment_method" id="payment_method_ewallet" value="ewallet" 
                                       <?= $selected_payment_method == 'ewallet' ? 'checked' : '' ?> style="display: none;">
                            </div>
                        </div>
                        
                        <!-- QRIS Payment Details -->
                        <div id="qris_details" class="payment-details <?= $selected_payment_method == 'qris' ? '' : 'hidden' ?>">
                            <h4><i class="fas fa-qrcode"></i> QRIS Payment</h4>
                            <div class="qris-container">
                                <div class="qris-code">
                                    <img src="assets/qrcodefeb.jpeg" alt="QR Code Payment">
                                </div>
                                <p><strong>Scan QR Code dengan Aplikasi Bank/E-Wallet</strong></p>
                                <p style="font-size: 0.9rem; color: var(--dark-text); margin: 0.5rem 0;">
                                    <i class="fas fa-info-circle"></i> Complete payment within 1 minute
                                </p>
                                <div class="countdown">
                                    <i class="fas fa-clock"></i> Please complete payment promptly
                                </div>
                                <p style="font-size: 0.8rem; color: var(--dark-text);">
                                    <i class="fas fa-lightbulb"></i> Pastikan saldo/cukup untuk pembayaran IDR <?= number_format($discounted_amount, 0, ',', '.') ?>
                                </p>
                            </div>
                        </div>
                        
                        <!-- E-Wallet Payment Details -->
                        <div id="ewallet_details" class="payment-details <?= $selected_payment_method == 'ewallet' ? '' : 'hidden' ?>">
                            <h4><i class="fas fa-mobile-alt"></i> E-Wallet Payment</h4>
                            <div class="ewallet-selection">
                                <?php
                                $ewallets = [
                                    'gopay' => ['color' => '#00AA13', 'icon' => 'fab fa-google-pay', 'name' => 'Gopay'],
                                    'ovo' => ['color' => '#4C2A86', 'icon' => 'fas fa-o', 'name' => 'OVO'],
                                    'dana' => ['color' => '#108EE9', 'icon' => 'fas fa-d', 'name' => 'Dana']
                                ];
                                ?>
                                <?php foreach ($ewallets as $key => $wallet): ?>
                                <div class="ewallet-option <?= $selected_ewallet == $key ? 'selected' : '' ?>" 
                                     onclick="selectEWallet('<?= $key ?>', '<?= $wallet['name'] ?>')">
                                    <div class="ewallet-logo" style="background: <?= $wallet['color'] ?>;">
                                        <i class="<?= $wallet['icon'] ?>"></i>
                                    </div>
                                    <small><?= $wallet['name'] ?></small>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="payment-instructions">
                                <h5><i class="fas fa-info-circle"></i> Cara Pembayaran:</h5>
                                <ol style="margin-left: 1.5rem; margin-top: 0.5rem; font-size: 0.85rem;">
                                    <li>Buka aplikasi <strong id="selected_ewallet_display"><?= $ewallets[$selected_ewallet]['name'] ?></strong> di smartphone Anda</li>
                                    <li>Pilih menu <strong>Bayar</strong> atau <strong>Scan QR</strong></li>
                                    <li>Arahkan kamera ke QR Code yang tersedia</li>
                                    <li>Konfirmasi pembayaran sebesar <strong>IDR <?= number_format($discounted_amount, 0, ',', '.') ?></strong></li>
                                    <li>Tunggu hingga notifikasi pembayaran berhasil</li>
                                </ol>
                            </div>
                            <div style="background: rgba(255, 243, 205, 0.7); padding: 1rem; border-radius: 8px; margin-top: 1rem;">
                                <i class="fas fa-exclamation-triangle" style="color: var(--warning);"></i>
                                <strong>Penting:</strong> Pastikan aplikasi e-wallet sudah terinstall dan saldo mencukupi.
                            </div>
                        </div>
                        
                        <!-- Tombol Complete Payment -->
                        <div class="payment-submit-btn">
                            <button type="submit" name="process_payment" class="btn btn-success" id="completePaymentBtn" style="width: 100%; padding: 1.25rem;">
                                <i class="fas fa-check-circle"></i> Complete Payment - IDR <?= number_format($discounted_amount, 0, ',', '.') ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showPaymentDetails(method) {
            // Remove selected class from all options
            document.querySelectorAll('.payment-option').forEach(option => {
                option.classList.remove('selected');
            });
            
            // Add selected class to clicked option
            event.currentTarget.classList.add('selected');
            
            // Hide all payment details
            document.querySelectorAll('.payment-details').forEach(detail => {
                detail.classList.add('hidden');
            });
            
            // Show selected payment details
            const selectedDetails = document.getElementById(method + '_details');
            if (selectedDetails) {
                selectedDetails.classList.remove('hidden');
            }
        }
        
        function selectEWallet(ewallet, name) {
            // Remove selected class from all ewallet options
            document.querySelectorAll('.ewallet-option').forEach(option => {
                option.classList.remove('selected');
            });
            
            // Add selected class to clicked option
            event.currentTarget.classList.add('selected');
            
            // Update hidden input and display
            document.getElementById('selected_ewallet_input').value = ewallet;
            document.getElementById('selected_ewallet_display').textContent = name;
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Payment page loaded');
            
            // Ensure a payment method is selected by default
            if (!document.querySelector('input[name="payment_method"]:checked')) {
                document.getElementById('payment_method_qris').checked = true;
                document.querySelector('.payment-option').classList.add('selected');
            }
        });
    </script>
</body>
</html>