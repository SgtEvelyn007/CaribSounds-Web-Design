<?php include 'includes/config.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Caribésounds</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .login-container {
            max-width: 500px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        .login-form {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
            color: #2c3e50;
        }
        .form-group input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }
        .btn-login {
            background: #3498db;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-size: 1rem;
            margin-top: 1rem;
        }
        .btn-login:hover {
            background: #2980b9;
        }
        .register-link {
            text-align: center;
            margin-top: 1rem;
        }
        .guest-notice {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1rem;
            text-align: center;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand"><h1>🎵 Caribésounds</h1></div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="products.php">Products</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="partners.php">Partners</a></li>
            <li><a href="register.php">Register</a></li>
            <li><a href="login.php">Login</a></li>
            <li><a href="cart.php">Cart 🛒 (<?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?>)</a></li>
        </ul>
    </nav>

    <div class="login-container">
        <h2>Login to Your Account</h2>
        
        <div class="guest-notice">
            <strong>Guest Checkout Available!</strong><br>
            You can shop and checkout without creating an account.
        </div>
        
        <?php
        // Handle form submission
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];
            
            // Basic validation
            $errors = [];
            
            if (empty($username) || empty($password)) {
                $errors[] = "Please enter both username and password";
            }
            
            if (empty($errors)) {
                // Check user credentials
                $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = ?");
                $stmt->execute([$username]);
                $user = $stmt->fetch();
                
                if ($user && password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    echo "<div style='background: #d4edda; color: #155724; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;'>Login successful! Welcome back, " . htmlspecialchars($user['username']) . "!</div>";
                    // Redirect to home page after 2 seconds
                    echo "<script>setTimeout(() => window.location.href = 'index.php', 2000);</script>";
                } else {
                    $errors[] = "Invalid username or password";
                }
            }
            
            // Display errors
            if (!empty($errors)) {
                foreach ($errors as $error) {
                    echo "<div style='background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;'>$error</div>";
                }
            }
        }
        ?>
        
        <div class="login-form">
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required value="<?= $_POST['username'] ?? '' ?>">
                </div>
                
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn-login">Login</button>
            </form>
            
            <div class="register-link">
                <p>Don't have an account? <a href="register.php">Register here</a></p>
                <p>Want to shop as guest? <a href="products.php">Continue shopping</a></p>
            </div>
        </div>
    </div>
</body>
</html>