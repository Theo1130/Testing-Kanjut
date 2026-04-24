<?php
// File: receipt.php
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
$order_class = new Order($db);

$order_data = $order_class->getOrderById($order_id);
$order_items = $order_class->getOrderItems($order_id);

if (!$order_data) {
    die("Order not found!");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Receipt - BONGSU Coffee</title>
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
            --success: #28a745;
            --warning: #ffc107;
            --info: #17a2b8;
            --border: #E0E0E0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: var(--light-cream);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 2rem;
            position: relative;
        }

        body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80') no-repeat center center/cover;
            opacity: 0.1;
            z-index: -1;
        }

        .receipt-container {
            background: rgba(255, 255, 255, 0.85);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(139, 94, 60, 0.2);
            max-width: 600px;
            width: 100%;
            overflow: hidden;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .receipt-header {
            background: linear-gradient(135deg, var(--brown), var(--light-brown));
            color: var(--white);
            text-align: center;
            padding: 2.5rem 2rem;
            position: relative;
            overflow: hidden;
        }

        .receipt-header::before {
            content: "";
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
        }

        .receipt-header h2 {
            margin-bottom: 0.5rem;
            font-size: 2.2rem;
            font-weight: 700;
            position: relative;
            z-index: 1;
            color: var(--cream);
        }

        .receipt-header p {
            font-size: 1.1rem;
            opacity: 0.9;
            position: relative;
            z-index: 1;
            color: var(--gold);
            font-weight: 500;
        }

        .receipt-body {
            padding: 2.5rem;
        }

        .receipt-info {
            text-align: center;
            margin-bottom: 2rem;
            background: rgba(255, 255, 255, 0.6);
            padding: 1.5rem;
            border-radius: 15px;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            position: relative;
        }

        .receipt-info::after {
            content: '✦';
            position: absolute;
            bottom: -12px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--white);
            padding: 0 1rem;
            color: var(--brown);
            font-size: 1.2rem;
        }

        .order-number {
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--brown);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .receipt-info p {
            color: var(--dark-text);
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .receipt-info strong {
            color: var(--brown);
            font-weight: 600;
        }

        .receipt-items {
            margin-bottom: 2rem;
        }

        .receipt-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px dashed var(--light-brown);
            transition: transform 0.3s ease;
            background: rgba(255, 255, 255, 0.5);
            padding: 1.2rem;
            border-radius: 12px;
            backdrop-filter: blur(5px);
        }

        .receipt-item:hover {
            transform: translateX(5px);
            background: rgba(255, 255, 255, 0.7);
        }

        .item-details { 
            flex: 2; 
        }
        
        .item-name { 
            font-weight: 600; 
            margin-bottom: 0.5rem; 
            color: var(--dark-brown);
            font-size: 1.1rem;
        }
        
        .item-customization { 
            font-size: 0.85rem; 
            color: var(--dark-text); 
            margin-bottom: 0.25rem; 
            line-height: 1.4;
        }
        
        .item-price { 
            flex: 1; 
            text-align: right; 
            font-weight: 600; 
            color: var(--brown);
            font-size: 1.1rem;
            display: flex;
            align-items: flex-start;
            justify-content: flex-end;
        }

        .receipt-total {
            border-top: 3px double var(--brown);
            padding-top: 1.5rem;
            margin-top: 1rem;
            font-weight: 700;
            text-align: right;
            font-size: 1.4rem;
            color: var(--dark-brown);
            text-transform: uppercase;
            letter-spacing: 1px;
            background: rgba(255, 255, 255, 0.6);
            padding: 1.5rem;
            border-radius: 12px;
            backdrop-filter: blur(5px);
        }

        .receipt-footer {
            text-align: center;
            padding: 2.5rem;
            background: linear-gradient(135deg, var(--light-cream), var(--cream));
            border-top: 3px double var(--light-brown);
            position: relative;
        }

        .btn-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 1rem 2rem;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 1rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            position: relative;
            overflow: hidden;
            min-width: 140px;
            justify-content: center;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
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
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(139, 94, 60, 0.4);
        }

        .btn-secondary {
            background: linear-gradient(135deg, var(--gray), var(--black));
            color: var(--white);
        }

        .btn-secondary:hover { 
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(128, 128, 128, 0.4);
        }

        .btn-track {
            background: linear-gradient(135deg, var(--light-brown), var(--brown));
            color: var(--white);
        }

        .btn-track:hover { 
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(210, 105, 30, 0.4);
        }

        .thank-you {
            font-style: italic;
            margin-top: 1rem;
            color: var(--dark-text);
            font-size: 1.1rem;
        }

        .coffee-bean {
            display: inline-block;
            margin: 0 0.5rem;
            color: var(--brown);
        }

        .notes-box {
            margin-top: 1.5rem;
            padding: 1.5rem;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 12px;
            border-left: 4px solid var(--brown);
            box-shadow: 0 5px 15px rgba(139, 94, 60, 0.1);
            backdrop-filter: blur(5px);
        }

        .notes-box strong {
            color: var(--dark-brown);
            display: block;
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
        }

        .store-info {
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px dashed var(--light-brown);
        }

        .store-info p {
            color: var(--dark-text);
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        @media print {
            .btn-group { display: none; }
            .receipt-container { 
                box-shadow: none; 
                margin: 0;
                border: 1px solid #000;
                background: white;
            }
            body { 
                background: var(--white); 
                padding: 0;
            }
            .receipt-header {
                background: #8B5E3C !important;
                color: #000 !important;
                -webkit-print-color-adjust: exact;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }
            
            .receipt-container {
                max-width: 100%;
            }
            
            .receipt-body {
                padding: 2rem 1.5rem;
            }
            
            .btn-group {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 250px;
            }
            
            .receipt-header h2 {
                font-size: 1.8rem;
            }
            
            .receipt-item {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .item-price {
                text-align: left;
                justify-content: flex-start;
            }
        }

        @media (max-width: 480px) {
            .receipt-body {
                padding: 1.5rem 1rem;
            }
            
            .receipt-header {
                padding: 2rem 1.5rem;
            }
            
            .receipt-footer {
                padding: 2rem 1.5rem;
            }
            
            .order-number {
                font-size: 1.2rem;
            }
        }

        /* Animation for items */
        .receipt-item {
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Hover effects */
        .btn:hover {
            transform: translateY(-3px);
        }

        .receipt-info {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            }
            50% {
                box-shadow: 0 8px 25px rgba(139, 94, 60, 0.15);
            }
            100% {
                box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            }
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <div class="receipt-header">
            <h2>BONGSU COFFEE</h2>
            <p>Premium Coffee Experience</p>
        </div>

        <div class="receipt-body">
            <div class="receipt-info">
                <div class="order-number">ORDER #<?= $order_data['order_number'] ?></div>
                <div><?= date('F d, Y - H:i', strtotime($order_data['created_at'])) ?></div>
                <div><strong><?= $_SESSION['name'] ?></strong></div>
                <div>
                    <?= ucfirst($order_data['order_type']) ?>
                    <?php if ($order_data['table_number']): ?>
                        | Table: <?= $order_data['table_number'] ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="receipt-items">
                <?php foreach ($order_items as $item): ?>
                <div class="receipt-item">
                    <div class="item-details">
                        <div class="item-name"><?= $item['coffee_name'] ?> × <?= $item['quantity'] ?></div>
                        <div class="item-customization">
                            <?= ucfirst($item['size']) ?> |
                            <?= ucfirst($item['sugar_level']) ?> sugar |
                            <?= ucfirst($item['milk_type']) ?> milk |
                            <?= ucfirst($item['temperature']) ?>
                        </div>
                        <?php if ($item['special_instructions']): ?>
                        <div class="item-customization" style="font-style: italic; color: var(--dark-brown);">
                            ✦ Note: <?= $item['special_instructions'] ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="item-price">
                        IDR <?= number_format($item['subtotal'], 0, ',', '.') ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="receipt-total">
                TOTAL: IDR <?= number_format($order_data['total_amount'], 0, ',', '.') ?>
            </div>

            <?php if ($order_data['notes']): ?>
            <div class="notes-box">
                <strong>Order Notes:</strong> <?= $order_data['notes'] ?>
            </div>
            <?php endif; ?>
        </div>

        <div class="receipt-footer">
            <p class="thank-you">
                <span class="coffee-bean">☕</span>
                Thank you for your order!
                <span class="coffee-bean">☕</span>
            </p>
            
            <div class="store-info">
                <p><strong>** BONGSU COFFEE **</strong></p>
                <p style="font-size: 0.9rem; margin-top: 0.5rem; color: var(--dark-text);">
                    Jl. Coffee Excellence No. 123, Jakarta<br>
                    Contact: +62 21 1234 5678
                </p>
            </div>

            <div class="btn-group">
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="fas fa-print"></i> Print Receipt
                </button>
                <a href="order.php" class="btn btn-track">
                    <i class="fas fa-plus"></i> New Order
                </a>
                <a href="track_order.php?order_id=<?= $order_data['id'] ?>" class="btn btn-secondary">
                    <i class="fas fa-location-dot"></i> Track Order
                </a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add animation to receipt items
            const receiptItems = document.querySelectorAll('.receipt-item');
            receiptItems.forEach((item, index) => {
                item.style.animationDelay = `${index * 0.1}s`;
            });

            // Add hover effects to buttons
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px)';
                });
                
                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });

            // Add click animation to receipt items
            receiptItems.forEach(item => {
                item.addEventListener('click', function() {
                    this.style.transform = 'scale(0.98)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 150);
                });
            });

            // Auto-print option (optional)
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('print')) {
                setTimeout(() => {
                    window.print();
                }, 1000);
            }
        });
    </script>
</body>
</html>