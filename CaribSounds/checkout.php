<?php
// Start session and include config
session_start();

// Include config.php with error handling
if (!file_exists('includes/config.php')) {
    die("Error: config.php file not found. Please check the file exists at includes/config.php");
}

include 'includes/config.php';

// Check if $conn was created
if (!isset($conn)) {
    die("Error: Database connection variable not set. Check your config.php file.");
}

// Test connection
if (!$conn) {
    die("Error: Could not connect to database. Check your database credentials.");
}

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!$name || !$email || !$message) {
        $error = 'All fields are required!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address!';
    } else {
        // First, check if messages table exists
        $table_check = mysqli_query($conn, "SHOW TABLES LIKE 'messages'");
        
        if (!$table_check) {
            $error = 'Database error: ' . mysqli_error($conn);
        } elseif (mysqli_num_rows($table_check) == 0) {
            // Create messages table if it doesn't exist
            $create_table = "CREATE TABLE messages (
                id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                email VARCHAR(100) NOT NULL,
                message TEXT NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )";
            
            if (!mysqli_query($conn, $create_table)) {
                $error = 'Failed to create table: ' . mysqli_error($conn);
            }
        }
        
        if (empty($error)) {
            // Save message to database
            $stmt = mysqli_prepare($conn, "INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
            
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "sss", $name, $email, $message);
                
                if (mysqli_stmt_execute($stmt)) {
                    $success = 'Message sent successfully! We\'ll get back to you soon.';
                    $name = $email = $message = ''; // Clear form
                } else {
                    $error = 'Failed to send message: ' . mysqli_stmt_error($stmt);
                }
                mysqli_stmt_close($stmt);
            } else {
                $error = 'Database error: ' . mysqli_error($conn);
            }
        }
    }
}

// Initialize cart count for navigation
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Caribésounds</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Contact Page Specific Styles */
        .contact-container { 
            background: white; 
            padding: 2rem; 
            border-radius: 8px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
            max-width: 800px;
            margin: 2rem auto;
        }
        
        .contact-container h2 { 
            color: #2c3e50; 
            margin-bottom: 1rem; 
            border-bottom: 3px solid #3498db; 
            padding-bottom: 0.5rem; 
            font-size: 2rem;
        }
        
        .contact-intro {
            color: #666;
            margin-bottom: 2rem;
            font-size: 1.1rem;
            line-height: 1.6;
        }
        
        .success { 
            background: #d4edda; 
            color: #155724; 
            padding: 1rem; 
            margin-bottom: 1.5rem; 
            border-radius: 4px; 
            border-left: 4px solid #28a745;
        }
        
        .error { 
            background: #f8d7da; 
            color: #721c24; 
            padding: 1rem; 
            margin-bottom: 1.5rem; 
            border-radius: 4px; 
            border-left: 4px solid #dc3545;
        }
        
        .form-group { 
            margin-bottom: 1.5rem; 
        }
        
        .form-group label { 
            display: block; 
            margin-bottom: 0.5rem; 
            font-weight: bold; 
            color: #2c3e50;
            font-size: 1.1rem;
        }
        
        .form-group input, 
        .form-group textarea { 
            width: 100%; 
            padding: 0.75rem; 
            border: 1px solid #ddd; 
            border-radius: 4px; 
            font-size: 1rem;
            font-family: inherit;
            transition: border 0.3s;
        }
        
        .form-group input:focus, 
        .form-group textarea:focus { 
            outline: none; 
            border-color: #3498db; 
            box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
        }
        
        .form-group textarea { 
            min-height: 150px; 
            resize: vertical;
        }
        
        .contact-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 2px solid #eee;
        }
        
        .info-card {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            text-align: center;
            transition: transform 0.3s ease;
        }
        
        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .info-card h3 {
            color: #2c3e50;
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }
        
        .info-card p {
            color: #666;
            line-height: 1.6;
        }
        
        .btn-submit {
            background: #3498db;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: bold;
            width: 100%;
            transition: background 0.3s;
        }
        
        .btn-submit:hover {
            background: #2980b9;
        }
        
        .required {
            color: #e74c3c;
        }
        
        @media (max-width: 768px) {
            .contact-container {
                margin: 1rem;
                padding: 1.5rem;
            }
            
            .contact-info {
                grid-template-columns: 1fr;
            }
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
            <li><a href="partners.php">Partners</a></li>
            <li><a href="contact.php" class="active">Contact</a></li>
            <li><a href="cart.php">Cart 🛒 (<?= $cart_count ?>)</a></li>
        </ul>
    </nav>

    <div class="contact-container">
        <h2>Contact Us</h2>
        
        <p class="contact-intro">
            Have questions about our products? Need technical support or advice on choosing the right equipment? 
            Our team is here to help! Send us a message and we'll respond as soon as possible.
        </p>
        
        <?php if ($success): ?>
            <div class="success"><?= $success ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="name">Your Name <span class="required">*</span></label>
                <input type="text" id="name" name="name" 
                       value="<?= htmlspecialchars($name ?? '') ?>" 
                       placeholder="Enter your full name"
                       required>
            </div>
            
            <div class="form-group">
                <label for="email">Your Email <span class="required">*</span></label>
                <input type="email" id="email" name="email" 
                       value="<?= htmlspecialchars($email ?? '') ?>" 
                       placeholder="Enter your email address"
                       required>
            </div>
            
            <div class="form-group">
                <label for="message">Your Message <span class="required">*</span></label>
                <textarea id="message" name="message" 
                          placeholder="Tell us how we can help you..."
                          required><?= htmlspecialchars($message ?? '') ?></textarea>
            </div>
            
            <button type="submit" class="btn-submit">Send Message</button>
        </form>
        
        <div class="contact-info">
            <div class="info-card">