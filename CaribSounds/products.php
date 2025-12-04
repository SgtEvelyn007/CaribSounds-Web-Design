<?php include 'includes/config.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Caribésounds</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand"><h1>🎵 Caribésounds</h1></div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="products.php" class="active">Products</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="partners.php">Partners</a></li>
            <li><a href="register.php">Register</a></li>
            <li><a href="login.php">Login</a></li>
            <li><a href="cart.php">Cart 🛒 (<?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?>)</a></li>
        </ul>
    </nav>

    <div class="products-container">
        <h2>Our Products</h2>
        
        <!-- Categories Navigation -->
        <div class="categories-nav" style=">
            <a href="products.php" class="category-btn <?= !isset($_GET['category']) ? 'active' : '' ?>">All Products</a>
            <a href="products.php?category=audio" class="category-btn <?= ($_GET['category'] ?? '') == 'audio' ? 'active' : '' ?>">Audio</a>
            <a href="products.php?category=guitars" class="category-btn <?= ($_GET['category'] ?? '') == 'guitars' ? 'active' : '' ?>">Guitars</a>
            <a href="products.php?category=bass" class="category-btn <?= ($_GET['category'] ?? '') == 'bass' ? 'active' : '' ?>">Bass</a>
            <a href="products.php?category=drums" class="category-btn <?= ($_GET['category'] ?? '') == 'drums' ? 'active' : '' ?>">Drums</a>
            <a href="products.php?category=keyboards" class="category-btn <?= ($_GET['category'] ?? '') == 'keyboards' ? 'active' : '' ?>">Keyboards</a>
            <a href="products.php?category=strings" class="category-btn <?= ($_GET['category'] ?? '') == 'strings' ? 'active' : '' ?>">Strings</a>
        </div>

        <div class="products-grid">
            <?php
            // Get category filter
            $selected_category = $_GET['category'] ?? '';
            
            // Build SQL query based on category
            if ($selected_category) {
                $stmt = $pdo->prepare("SELECT * FROM products WHERE category = ?");
                $stmt->execute([$selected_category]);
            } else {
                $stmt = $pdo->query("SELECT * FROM products");
            }
            
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (empty($products)): ?>
                <p>No products found in this category.</p>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <img src="Images/<?= $product['image'] ?>" alt="<?= $product['name'] ?>" class="product-image">
                    <h3><?= htmlspecialchars($product['name']) ?></h3>
                    <div class="price">$<?= number_format($product['price'], 2) ?></div>
                    <form method="POST" action="cart.php">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <input type="hidden" name="product_name" value="<?= htmlspecialchars($product['name']) ?>">
                        <input type="hidden" name="price" value="<?= $product['price'] ?>">
                        <label>Qty: <input type="number" name="quantity" value="1" min="1" class="qty-input"></label>
                        <button type="submit" name="add_to_cart" class="btn-add-cart">Add to Cart</button>
                    </form>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

<script src=".../js/products.js"></script>

</body>

</html>