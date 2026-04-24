<?php
include 'config.php';

if (isset($_GET['logout'])) {
    $user = new User($db);
    $user->logout();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $user = new User($db);
    if ($user->login($email, $password)) {
        if ($user->isAdmin()) {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: order.php");
        }
        exit;
    } else {
        $error = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - BONGSU</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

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
        --dark-gold: #B8860B; /* Emas yang lebih gelap */
        --dark-brown: #654321; /* Coklat tua untuk teks */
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

    .login-container {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 420px;
        background: rgba(255, 255, 255, 0.22);
        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 20px;
        padding: 3rem 2.5rem;
        color: var(--cream);
        box-shadow: 0 10px 35px var(--shadow);
        backdrop-filter: blur(12px) saturate(130%);
        animation: fadeIn 1s ease;
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(15px);}
        to {opacity: 1; transform: translateY(0);}
    }

    .logo {
        text-align: center;
        margin-bottom: 2rem;
    }

    .logo h1 {
        font-size: 2.7rem;
        color: var(--dark-brown); /* Sekarang pakai coklat tua */
        letter-spacing: 2px;
        text-shadow: 0 0 5px rgba(140, 100, 60, 0.3); /* Shadow lebih gelap */
        font-weight: 700; /* Lebih tebal */
    }

    .logo p {
        color: #8B7355; /* Warna coklat medium yang gelap */
        font-size: 1rem;
        opacity: 0.95;
        font-weight: 600; /* Lebih tebal */
        margin-top: 0.5rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-control {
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

    .form-control::placeholder {
        color: #8D6E63;
        font-weight: 400;
    }

    .form-control:focus {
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

    .remember-forgot {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        font-size: 0.85rem;
        color: var(--dark-text);
        font-weight: 500;
    }

    .remember-me input {
        accent-color: var(--brown);
    }

    .remember-me {
        color: var(--dark-text);
    }

    .forgot-password {
        color: var(--brown);
        text-decoration: none;
        transition: 0.3s;
        font-weight: 500;
    }

    .forgot-password:hover {
        text-decoration: underline;
        color: #6D4C41;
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

    .register-link {
        text-align: center;
        margin-top: 1.5rem;
        color: var(--dark-text);
        font-weight: 500;
    }

    .register-link a {
        color: var(--brown);
        text-decoration: none;
        font-weight: 600;
    }

    .register-link a:hover {
        text-decoration: underline;
        color: #6D4C41;
    }

    .error {
        background: rgba(255,0,0,0.2);
        color: #ffe1e1;
        padding: 0.8rem;
        border-radius: 8px;
        margin-bottom: 1rem;
        text-align: center;
        font-weight: 500;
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
        color: #6D4C41;
    }

    @media (max-width: 480px) {
        .login-container {
            padding: 2rem 1.5rem;
            margin: 1rem;
        }
        .logo h1 {
            font-size: 2.2rem;
        }
    }
</style>
</head>
<body>
    <a href="index.php" class="back-btn"><i class="fas fa-arrow-left"></i></a>
    <div class="login-container">
        <div class="logo">
            <h1>BONGSU</h1>
            <p>Welcome Back, Coffee Lover</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group" style="position:relative;">
                <input type="email" name="email" class="form-control" placeholder="Email Address" required>
            </div>

            <div class="form-group" style="position:relative;">
                <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
                <button type="button" class="password-toggle" id="passwordToggle">
                    <i class="fas fa-eye"></i>
                </button>
            </div>

            <div class="remember-forgot">
                <label class="remember-me">
                    <input type="checkbox" name="remember"> Remember me
                </label>
                <a href="forgot-password.php" class="forgot-password">Forgot password?</a>
            </div>

            <button type="submit" class="btn">Login</button>
        </form>

        <div class="register-link">
            Don't have an account? <a href="register.php">Register here</a>
        </div>
    </div>

<script>
const toggle = document.getElementById('passwordToggle');
const input = document.getElementById('password');
const icon = toggle.querySelector('i');

toggle.addEventListener('click', () => {
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
});
</script>
</body>
</html>