<?php
include 'config.php';

// Cek apakah token ada
if (!isset($_GET['token'])) {
    die("Invalid reset link.");
}

$token = $_GET['token'];

// Cek token valid & belum expired
$stmt = $db->prepare("SELECT * FROM users WHERE reset_token = ? AND reset_expiry > NOW()");
$stmt->execute([$token]);
$user = $stmt->fetch();

if (!$user) {
    die("Reset link expired or invalid. Please request a new one.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_password = $_POST['password'];

    // Hash password baru
    $hashed = password_hash($new_password, PASSWORD_DEFAULT);

    // Update password & hapus token
    $stmt = $db->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expiry = NULL WHERE reset_token = ?");
    $stmt->execute([$hashed, $token]);

    $success = "Your password has been successfully reset! <br><a href='login.php'>Login Now</a>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - BONGSU</title>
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

        .password-container {
            position: relative;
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

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #7E6152;
            cursor: pointer;
            font-size: 1rem;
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

        .success { 
            background: rgba(40, 167, 69, 0.2); 
            color: #d4edda; 
            border: 1px solid rgba(40, 167, 69, 0.3);
        }

        .success a {
            color: var(--gold);
            text-decoration: none;
            font-weight: 600;
            margin-top: 0.5rem;
            display: inline-block;
        }

        .success a:hover {
            text-decoration: underline;
            color: var(--cream);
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

        .password-strength {
            margin-top: 0.5rem;
            font-size: 0.85rem;
            color: var(--dark-text);
        }

        .strength-bar {
            height: 4px;
            background: rgba(255,255,255,0.2);
            border-radius: 2px;
            margin-top: 0.25rem;
            overflow: hidden;
        }

        .strength-fill {
            height: 100%;
            width: 0%;
            border-radius: 2px;
            transition: all 0.3s ease;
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

        <h2>Reset Password</h2>

        <?php if(isset($success)): ?>
            <div class="message success"><?= $success ?></div>
        <?php else: ?>
            <form method="POST">
                <div class="form-group password-container">
                    <label>Enter New Password:</label>
                    <input type="password" name="password" id="password" placeholder="Enter your new password" required>
                    <button type="button" class="password-toggle" id="passwordToggle">
                        <i class="fas fa-eye"></i>
                    </button>
                    <div class="password-strength">
                        <div id="strengthText">Password strength</div>
                        <div class="strength-bar">
                            <div class="strength-fill" id="strengthFill"></div>
                        </div>
                    </div>
                </div>

                <button class="btn" type="submit">Reset Password</button>
            </form>
        <?php endif; ?>
    </div>

    <script>
        // Password toggle functionality
        const passwordToggle = document.getElementById('passwordToggle');
        const passwordInput = document.getElementById('password');
        const passwordIcon = passwordToggle.querySelector('i');
        const strengthText = document.getElementById('strengthText');
        const strengthFill = document.getElementById('strengthFill');

        passwordToggle.addEventListener('click', () => {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordIcon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                passwordIcon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });

        // Password strength indicator
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            let feedback = '';

            // Check password strength
            if (password.length >= 8) strength += 25;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength += 25;
            if (password.match(/\d/)) strength += 25;
            if (password.match(/[^a-zA-Z\d]/)) strength += 25;

            // Update strength bar
            strengthFill.style.width = strength + '%';

            // Update strength text and color
            if (strength === 0) {
                strengthText.textContent = 'Password strength';
                strengthFill.style.background = 'transparent';
            } else if (strength <= 25) {
                strengthText.textContent = 'Weak';
                strengthFill.style.background = '#dc3545';
            } else if (strength <= 50) {
                strengthText.textContent = 'Fair';
                strengthFill.style.background = '#fd7e14';
            } else if (strength <= 75) {
                strengthText.textContent = 'Good';
                strengthFill.style.background = '#ffc107';
            } else {
                strengthText.textContent = 'Strong';
                strengthFill.style.background = '#28a745';
            }
        });
    </script>
</body>
</html>