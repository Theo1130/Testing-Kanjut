<?php
// File: track_order.php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$order_class = new Order($db);

// Jika user klik dari order list dan kirim order_id
if (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];
    $order_data = $order_class->getOrderById($order_id);

    if (!$order_data) {
        die("Order not found!");
    }
} else {
    // Ambil order terakhir user yang belum completed
    $order_data = $order_class->getLatestActiveOrderByUser($_SESSION['user_id']);
    if (!$order_data) {
        // Jika tidak ada order aktif, ambil order terakhir saja
        $order_data = $order_class->getLatestOrderByUser($_SESSION['user_id']);
        if (!$order_data) {
            die("You don't have any orders.");
        }
    }
}

$status = ucfirst($order_data['status']); 
$order_number = $order_data['order_number'];
$order_date = date('F d, Y - H:i', strtotime($order_data['created_at']));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Order - BONGSU Coffee</title>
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

        .track-container {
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

        .track-header {
            background: linear-gradient(135deg, var(--brown), var(--light-brown));
            color: var(--white);
            text-align: center;
            padding: 2.5rem 2rem;
            position: relative;
            overflow: hidden;
        }

        .track-header::before {
            content: "";
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
        }

        .track-header h2 {
            margin-bottom: 0.5rem;
            font-size: 2.2rem;
            font-weight: 700;
            position: relative;
            z-index: 1;
            color: var(--cream);
        }

        .track-header p {
            font-size: 1.1rem;
            opacity: 0.9;
            position: relative;
            z-index: 1;
            color: var(--gold);
            font-weight: 500;
        }

        .track-body {
            padding: 2.5rem;
        }

        .order-info {
            text-align: center;
            margin-bottom: 2.5rem;
            background: rgba(255, 255, 255, 0.6);
            padding: 1.5rem;
            border-radius: 15px;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .order-info h3 {
            color: var(--dark-brown);
            margin-bottom: 0.5rem;
            font-size: 1.4rem;
            font-weight: 600;
        }

        .order-info p {
            color: var(--dark-text);
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .order-info strong {
            color: var(--brown);
            font-weight: 600;
        }

        .timeline {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            margin: 2.5rem 0;
            padding: 0 1rem;
        }

        .timeline::before {
            content: "";
            position: absolute;
            top: 50%;
            left: 10%;
            right: 10%;
            height: 4px;
            background: rgba(139, 94, 60, 0.2);
            z-index: 1;
            border-radius: 2px;
            transform: translateY(-50%);
        }

        .timeline-progress {
            position: absolute;
            top: 50%;
            left: 10%;
            height: 4px;
            background: linear-gradient(90deg, var(--brown), var(--light-brown));
            z-index: 2;
            border-radius: 2px;
            transform: translateY(-50%);
            transition: width 0.8s ease;
        }

        .step {
            position: relative;
            z-index: 3;
            text-align: center;
            width: 25%;
        }

        .circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(139, 94, 60, 0.1);
            margin: 0 auto 12px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--dark-text);
            font-size: 1.2rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid transparent;
            position: relative;
        }

        .step.active .circle {
            background: linear-gradient(135deg, var(--brown), var(--light-brown));
            color: var(--white);
            transform: scale(1.1);
            box-shadow: 0 5px 15px rgba(139, 94, 60, 0.3);
            border-color: var(--gold);
        }

        .step.completed .circle {
            background: var(--success);
            color: var(--white);
            transform: scale(1.05);
        }

        .step.pending .circle {
            background: rgba(139, 94, 60, 0.1);
            color: var(--dark-text);
        }

        .status-label {
            font-size: 0.85rem;
            color: var(--dark-text);
            font-weight: 500;
            margin-top: 0.5rem;
            transition: all 0.3s ease;
        }

        .step.active .status-label {
            color: var(--brown);
            font-weight: 600;
            transform: scale(1.05);
        }

        .step.completed .status-label {
            color: var(--success);
            font-weight: 600;
        }

        .status-box {
            text-align: center;
            background: rgba(255, 255, 255, 0.7);
            padding: 1.5rem;
            border-radius: 15px;
            margin-top: 2rem;
            font-weight: 600;
            color: var(--dark-brown);
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            font-size: 1.1rem;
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

        .btn-group {
            text-align: center;
            margin-top: 2.5rem;
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            padding: 1rem 1.75rem;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin: 0;
            gap: 0.5rem;
            min-width: 140px;
            border: 2px solid transparent;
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
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(139, 94, 60, 0.3);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.7);
            color: var(--dark-brown);
            border: 2px solid var(--brown);
            backdrop-filter: blur(5px);
        }

        .btn-secondary:hover {
            background: var(--brown);
            color: var(--white);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(139, 94, 60, 0.2);
        }

        .status-message {
            text-align: center;
            margin-top: 1rem;
            font-size: 0.9rem;
            color: var(--dark-text);
            opacity: 0.8;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }

            .track-container {
                max-width: 100%;
                margin: 1rem;
            }

            .track-body {
                padding: 2rem 1.5rem;
            }

            .timeline {
                padding: 0 0.5rem;
            }

            .timeline::before {
                left: 8%;
                right: 8%;
            }

            .timeline-progress {
                left: 8%;
            }

            .circle {
                width: 40px;
                height: 40px;
                font-size: 1rem;
            }

            .status-label {
                font-size: 0.75rem;
            }

            .btn-group {
                flex-direction: column;
                align-items: center;
            }

            .btn {
                width: 100%;
                max-width: 250px;
            }

            .track-header h2 {
                font-size: 1.8rem;
            }

            .order-info h3 {
                font-size: 1.2rem;
            }
        }

        @media (max-width: 480px) {
            .timeline::before {
                left: 5%;
                right: 5%;
            }

            .timeline-progress {
                left: 5%;
            }

            .circle {
                width: 35px;
                height: 35px;
                font-size: 0.9rem;
            }

            .status-label {
                font-size: 0.7rem;
            }

            .track-body {
                padding: 1.5rem 1rem;
            }

            .track-header {
                padding: 2rem 1.5rem;
            }
        }

        /* Animation for timeline progress */
        .step {
            opacity: 0.6;
            transition: all 0.4s ease;
        }

        .step.active,
        .step.completed {
            opacity: 1;
        }

        .step.active .circle {
            animation: bounce 0.6s ease;
        }

        @keyframes bounce {
            0%, 20%, 53%, 80%, 100% {
                transform: translate3d(0,0,0) scale(1.1);
            }
            40%, 43% {
                transform: translate3d(0,-8px,0) scale(1.1);
            }
            70% {
                transform: translate3d(0,-4px,0) scale(1.1);
            }
            90% {
                transform: translate3d(0,-2px,0) scale(1.1);
            }
        }
    </style>
</head>
<body>
    <div class="track-container">
        <div class="track-header">
            <h2>Track Your Order</h2>
            <p>BONGSU COFFEE</p>
        </div>

        <div class="track-body">
            <div class="order-info">
                <h3>ORDER #<?= $order_number ?></h3>
                <p><?= $order_date ?></p>
                <p><strong>Status:</strong> <?= $status ?></p>
            </div>

            <?php
            // Tentukan step yang aktif berdasarkan status
            $steps = ['pending', 'processing', 'ready', 'completed'];
            $current_status = strtolower($order_data['status']);
            $active_index = array_search($current_status, $steps);
            
            // Jika status tidak ditemukan, default ke pending
            if ($active_index === false) {
                $active_index = 0;
            }
            
            $progress_width = (($active_index + 1) / count($steps)) * 80;
            ?>

            <div class="timeline">
                <div class="timeline-progress" style="width: <?= $progress_width ?>%"></div>
                
                <div class="step <?= $active_index >= 0 ? ($active_index == 0 ? 'active' : 'completed') : 'pending' ?>">
                    <div class="circle"><i class="fas fa-hourglass-start"></i></div>
                    <div class="status-label">Pending</div>
                </div>

                <div class="step <?= $active_index >= 1 ? ($active_index == 1 ? 'active' : 'completed') : 'pending' ?>">
                    <div class="circle"><i class="fas fa-blender"></i></div>
                    <div class="status-label">Processing</div>
                </div>

                <div class="step <?= $active_index >= 2 ? ($active_index == 2 ? 'active' : 'completed') : 'pending' ?>">
                    <div class="circle"><i class="fas fa-mug-hot"></i></div>
                    <div class="status-label">Ready</div>
                </div>

                <div class="step <?= $active_index >= 3 ? ($active_index == 3 ? 'active' : 'completed') : 'pending' ?>">
                    <div class="circle"><i class="fas fa-check"></i></div>
                    <div class="status-label">Completed</div>
                </div>
            </div>

            <div class="status-box">
                <?php 
                    if ($current_status == 'completed') {
                        echo "✅ Your coffee is ready! Enjoy your drink.";
                    } elseif ($current_status == 'ready') {
                        echo "☕ Your order is ready for pickup!";
                    } elseif ($current_status == 'processing') {
                        echo "🧑‍🍳 Your coffee is being prepared.";
                    } else {
                        echo "⌛ Your order is waiting to be processed.";
                    }
                ?>
            </div>

            <div class="status-message">
                <i class="fas fa-info-circle"></i> Order status updates in real-time
            </div>

            <div class="btn-group">
                <a href="order.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> New Order
                </a>
                <a href="receipt.php?order_id=<?= $order_data['id'] ?>" class="btn btn-secondary">
                    <i class="fas fa-receipt"></i> View Receipt
                </a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animate timeline progress
            const progressBar = document.querySelector('.timeline-progress');
            const steps = document.querySelectorAll('.step');
            
            // Add animation delay to each step
            steps.forEach((step, index) => {
                step.style.animationDelay = `${index * 0.2}s`;
            });

            // Auto-refresh every 10 seconds untuk update status
            setInterval(() => {
                // Refresh halaman untuk mendapatkan status terbaru
                window.location.reload();
            }, 10000);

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

            // Add click animation to timeline steps
            steps.forEach(step => {
                step.addEventListener('click', function() {
                    if (this.classList.contains('active') || this.classList.contains('completed')) {
                        this.style.transform = 'scale(0.95)';
                        setTimeout(() => {
                            this.style.transform = '';
                        }, 150);
                    }
                });
            });
        });
    </script>
</body>
</html>