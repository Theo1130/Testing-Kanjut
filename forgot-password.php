<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];

    $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        // Simulasi link reset password
        $reset_token = bin2hex(random_bytes(16));
        $stmt = $db->prepare("UPDATE users SET reset_token = ?, reset_expiry = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE email = ?");
        $stmt->execute([$reset_token, $email]);

        // Nanti link ini dikirim via email (sementara kita tampilkan)
        $reset_link = "http://localhost/bongsu_signature/reset-password.php?token=" . $reset_token;

        $success = "Reset link successfully generated!<br><small>Copy this link for testing:</small><br><a href='$reset_link'>$reset_link</a>";
    } else {
        $error = "Email not found in database!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - BONGSU</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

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
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: url('assets/images/coffee-bg.jpg') no-repeat center center/cover;
            position: relative;
            overflow: hidden;
        }

        /* overlay lembut tapi hangat */
        body::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                rgba(60, 40, 20, 0.4),
                rgba(25, 18, 10, 0.3)
            );
            backdrop-filter: blur(6px) brightness(1.1);
        }

        .container {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.22);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 20px;
            padding: 3rem 2.5rem;
            color: var(--dark-text);
            box-shadow: 0 10px 35px var(--shadow);
            backdrop-filter: blur(12px) saturate(130%);
            animation: fadeIn 0.8s ease;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(15px);}
            to {opacity: 1; transform: translateY(0);}
        }

        .logo {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .logo h1 {
            font-size: 2.7rem;
            color: var(--dark-brown);
            letter-spacing: 2px;
            text-shadow: 0 0 5px rgba(140, 100, 60, 0.3);
            font-weight: 700;
        }

        .logo p {
            color: #8B7355;
            font-size: 1rem;
            opacity: 0.95;
            font-weight: 600;
            margin-top: 0.5rem;
        }

        h2 {
            text-align: center;
            color: var(--dark-brown);
            margin-bottom: 1.5rem;
            font-weight: 600;
            font-size: 1.8rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--dark-text);
            font-weight: 500;
        }

        input {
            width: 100%;
            padding: 0.9rem 1rem;
            border-radius: 10px;
            border: none;
            background: rgba(255,255,255,0.25);
            color: var(--dark-text);
            font-size: 1rem;
            font-weight: 500;
            transition: 0.3s;
        }

        input::placeholder {
            color: #8D6E63;
            font-weight: 400;
        }

        input:focus {
            outline: none;
            background: rgba(255,255,255,0.35);
            box-shadow: 0 0 8px var(--gold);
            color: var(--dark-text);
        }

        .btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, var(--brown), var(--light-brown));
            color: var(--white);
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(218,183,133,0.3);
        }

        .message {
            padding: 1rem;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 1.5rem;
            font-weight: 500;
            backdrop-filter: blur(5px);
        }

        .error { 
            background: rgba(220, 53, 69, 0.2); 
            color: #ffe1e1; 
            border: 1px solid rgba(220, 53, 69, 0.3);
        }
        
        .success { 
            background: rgba(40, 167, 69, 0.2); 
            color: #d4edda; 
            border: 1px solid rgba(40, 167, 69, 0.3);
        }

        .success a {
            color: var(--gold);
            text-decoration: none;
            word-break: break-all;
            display: inline-block;
            margin-top: 0.5rem;
            font-weight: 500;
        }

        .success a:hover {
            text-decoration: underline;
            color: var(--cream);
        }

        .back {
            margin-top: 1.5rem;
            text-align: center;
        }

        .back a {
            color: var(--brown);
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .back a:hover {
            text-decoration: underline;
            color: var(--dark-brown);
            transform: translateX(-3px);
        }

        .back-btn {
            position: absolute;
            top: 1.5rem;
            left: 1.5rem;
            color: var(--brown);
            text-decoration: none;
            font-size: 1.2rem;
            transition: 0.3s;
            z-index: 3;
        }

        .back-btn:hover {
            transform: translateX(-3px);
            color: var(--dark-brown);
        }

        @media (max-width: 480px) {
            .container {
                padding: 2rem 1.5rem;
                margin: 1rem;
            }
            
            .logo h1 {
                font-size: 2.2rem;
            }
            
            h2 {
                font-size: 1.5rem;
            }
        }
    </style>

</head>
<body>
    <a href="login.php" class="back-btn"><i class="fas fa-arrow-left"></i></a>
    
    <div class="container">
        <div class="logo">
            <h1>BONGSU</h1>
            <p>Reset Your Password</p>
        </div>

        <h2>Forgot Password</h2>

        <?php if (isset($error)): ?>
            <div class="message error"><?= $error ?></div>
        <?php endif; ?>

        <?php if (isset($success)): ?>
            <div class="message success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Enter Your Registered Email:</label>
                <input type="email" name="email" placeholder="example@mail.com" required>
            </div>

            <button class="btn" type="submit">Send Reset Link</button>
        </form>

        <div class="back">
            <a href="login.php"><i class="fas fa-arrow-left"></i> Back to Login</a>
        </div>
    </div>
</body>
</html>