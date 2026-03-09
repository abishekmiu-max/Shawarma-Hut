<?php
require_once 'functions.php';

// If already logged in, redirect
if (isLoggedIn()) {
    if (isAdmin()) {
        header("Location: admin.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

$error = '';
$success = '';

// Handle Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

// Handle Login
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (loginUser($username, $password)) {
        if (isAdmin()) {
            header("Location: admin.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}

// Handle Registration
if (isset($_POST['register'])) {
    $username = trim($_POST['reg_username']);
    $email = trim($_POST['reg_email']);
    $password = $_POST['reg_password'];
    $confirm = $_POST['confirm_password'];
    
    if ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        $result = registerUser($username, $email, $password);
        if ($result === true) {
            $success = "Registration successful! You can now login.";
        } else {
            $error = $result;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login / Register - Black Shawarma Hut</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .tabs { display: flex; margin-bottom: 20px; border-bottom: 1px solid var(--gold-dark); }
        .tab { flex: 1; text-align: center; padding: 10px; cursor: pointer; color: #888; transition: 0.3s; }
        .tab.active { color: var(--gold-primary); border-bottom: 2px solid var(--gold-primary); }
        .form-section { display: none; }
        .form-section.active { display: block; }
    </style>
</head>
<body>
    <header>
        <div class="container nav-container">
            <a href="index.php" class="logo">BLACK SHAWARMA HUT</a>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="index.php#menu">Menu</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container" style="min-height: 70vh; display: flex; align-items: center; justify-content: center;">
        <div class="form-container">
            <?php if ($error): ?>
                <div class="alert error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <div class="tabs">
                <div class="tab active" onclick="switchTab('login')">Login</div>
                <div class="tab" onclick="switchTab('register')">Register</div>
            </div>

            <!-- Login Form -->
            <form id="login-form" class="form-section active" method="POST" action="">
                <h2 class="brand-font" style="margin-bottom: 20px;">Welcome Back</h2>
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" name="login" class="btn" style="width: 100%;">Login</button>
                <div style="text-align: center; margin: 15px 0; color: #888;">OR</div>
                <a href="#" class="btn" style="display: block; width: 100%; text-align: center; background-color: #111; color: var(--gold-primary); border: 1px solid var(--gold-primary); font-weight: bold; text-decoration: none; padding: 12px; transition: 0.3s; box-sizing: border-box;">
                    <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google Logo" style="width: 20px; vertical-align: middle; margin-right: 10px; background: white; border-radius: 50%; padding: 2px;">
                    Login with Google
                </a>
            </form>

            <!-- Register Form -->
            <form id="register-form" class="form-section" method="POST" action="">
                <h2 class="brand-font" style="margin-bottom: 20px;">Create Account</h2>
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="reg_username" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="reg_email" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="reg_password" required minlength="6">
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" required minlength="6">
                </div>
                <button type="submit" name="register" class="btn" style="width: 100%;">Register</button>
            </form>
        </div>
    </div>

    <script>
        function switchTab(tab) {
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.form-section').forEach(f => f.classList.remove('active'));
            
            if(tab === 'login') {
                document.querySelectorAll('.tab')[0].classList.add('active');
                document.getElementById('login-form').classList.add('active');
            } else {
                document.querySelectorAll('.tab')[1].classList.add('active');
                document.getElementById('register-form').classList.add('active');
            }
        }
    </script>
</body>
</html>
