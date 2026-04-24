<?php
// File: register.php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $alamat = $_POST['alamat'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    $user = new User($db);
    
    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } elseif ($user->register($name, $email, $phone, $password, $alamat)) {
        $_SESSION['success'] = "Registration successful! Please login.";
        header("Location: login.php");
        exit;
    } else {
        $error = "Registration failed! Email might be already taken.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - BONGSU</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --brown: #8B5E3C;
            --light-brown: #C8A67A;
            --gold: #E6C89C;
            --white: #ffffff;
            --shadow: rgba(0, 0, 0, 0.35);
            --dark-text: #4B2E05;
            --dark-brown: #5C3A1E;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url('assets/images/coffee-bg.jpg') no-repeat center/cover;
            position: relative;
            padding: 2rem 1rem;
            overflow-y: auto;
        }

        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(40, 26, 13, 0.4);
            backdrop-filter: blur(6px);
        }

        .register-container {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 450px;
            background: rgba(255, 255, 255, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 10px 35px var(--shadow);
            backdrop-filter: blur(10px);
            animation: fadeIn 0.8s ease;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(15px);}
            to {opacity: 1; transform: translateY(0);}
        }

        .logo {
            text-align: center;
            margin-bottom: 1.8rem;
        }

        .logo h1 {
            font-size: 2.5rem;
            color: var(--dark-brown);
            font-weight: 700;
            letter-spacing: 1px;
        }

        .logo p {
            font-size: 1rem;
            color: #7C5E42;
        }

        .form-group {
            margin-bottom: 1.2rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--dark-text);
            font-weight: 500;
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 0.9rem 1rem;
            border-radius: 10px;
            border: none;
            background: rgba(255,255,255,0.35);
            color: var(--dark-text);
            font-size: 1rem;
            transition: 0.3s;
        }

        .form-control::placeholder {
            color: #7D6B5B;
        }

        .form-control:focus {
            outline: none;
            box-shadow: 0 0 8px var(--gold);
            background: rgba(255,255,255,0.45);
        }

        .password-container {
            position: relative;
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
            transition: 0.3s;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(139,94,60,0.4);
        }

        .login-link {
            text-align: center;
            margin-top: 1.5rem;
            color: var(--dark-text);
            font-weight: 500;
        }

        .login-link a {
            color: var(--brown);
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .error, .success {
            padding: 1rem;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 1rem;
            font-weight: 500;
        }

        .error {
            background: rgba(220, 53, 69, 0.2);
            color: #752E2E;
            border: 1px solid rgba(220, 53, 69, 0.4);
        }

        .success {
            background: rgba(40, 167, 69, 0.2);
            color: #215E34;
            border: 1px solid rgba(40, 167, 69, 0.4);
        }

        .back-btn {
            position: absolute;
            top: 1.5rem;
            left: 1.5rem;
            color: var(--white);
            text-decoration: none;
            font-size: 1.3rem;
            transition: 0.3s;
            z-index: 3;
        }

        .back-btn:hover {
            transform: translateX(-3px);
            color: var(--gold);
        }

        @media (max-width: 480px) {
            .register-container {
                padding: 2rem 1.5rem;
            }

            .logo h1 {
                font-size: 2.2rem;
            }

            body {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <a href="login.php" class="back-btn"><i class="fas fa-arrow-left"></i></a>

    <div class="register-container">
        <div class="logo">
            <h1>BONGSU</h1>
            <p>Create Your Account</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="success"><?= $_SESSION['success'] ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email address" required>
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" name="phone" class="form-control" placeholder="Enter your phone number" required>
            </div>

            <div class="form-group">
                <label>Address</label>
                <textarea name="alamat" class="form-control" placeholder="Enter your complete address" required style="height: 80px; resize: none;"></textarea>
            </div>

            <div class="form-group password-container">
                <label>Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Create a password" required>
                <button type="button" class="password-toggle" id="passwordToggle"><i class="fas fa-eye"></i></button>
            </div>

            <div class="form-group password-container">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" id="confirmPassword" class="form-control" placeholder="Confirm your password" required>
                <button type="button" class="password-toggle" id="confirmPasswordToggle"><i class="fas fa-eye"></i></button>
            </div>

            <button type="submit" class="btn">Create Account</button>
        </form>

        <div class="login-link">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>

    <script>
        const toggleVisibility = (toggleId, inputId) => {
            const toggle = document.getElementById(toggleId);
            const input = document.getElementById(inputId);
            const icon = toggle.querySelector('i');
            toggle.addEventListener('click', () => {
                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                icon.classList.toggle('fa-eye');
                icon.classList.toggle('fa-eye-slash');
            });
        };
        toggleVisibility('passwordToggle', 'password');
        toggleVisibility('confirmPasswordToggle', 'confirmPassword');
    </script>
</body>
</html>