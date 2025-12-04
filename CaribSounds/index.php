<?php
include 'includes/config.php';
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caribésounds - Musical Instruments & Pro Audio</title>
    <style>
        /* Global */
        body { font-family: Arial, sans-serif; margin: 0; background: #f8f9fa; }
        
        /* Nav */
        .navbar { background: #2c3e50; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .nav-brand h1 { color: white; margin: 0; font-size: 1.5rem; }
        .nav-links { list-style: none; display: flex; gap: 1.5rem; margin: 0; padding: 0; }
        .nav-links a { color: white; text-decoration: none; padding: 0.5rem; }
        .nav-links a:hover, .nav-links .active { color: #3498db; }
        
        /* Hero */
        .hero { background: linear-gradient(135deg, #2c3e50, #3498db); color: white; text-align: center; padding: 3rem 1rem; }
        .hero h2 { font-size: 2.5rem; margin: 0 0 1rem; }
        .hero p { font-size: 1.2rem; margin: 0 0 2rem; max-width: 600px; margin: 0 auto 2rem; opacity: 0.9; }
        .hero .btn { background: #e74c3c; color: white; padding: 0.8rem 2rem; border-radius: 25px; text-decoration: none; display: inline-block; }
        .hero .btn:hover { background: #c0392b; }
        
        /* Categories */
        .categories { max-width: 1200px; margin: 2rem auto; padding: 0 1rem; }
        .categories h2 { text-align: center; color: #2c3e50; margin-bottom: 2rem; }
        .cat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; }
        .cat-card { background: white; padding: 1.5rem; border-radius: 8px; text-align: center; box-shadow: 0 3px 10px rgba(0,0,0,0.1); }
        .cat-card h3 { color: #2c3e50; margin: 0 0 0.5rem; }
        .cat-card p { color: #666; margin: 0 0 1rem; }
        .cat-card .btn { background: #3498db; color: white; padding: 0.5rem 1rem; border-radius: 20px; text-decoration: none; display: inline-block; }
        .cat-card .btn:hover { background: #2980b9; }
        
        /* Products */
        .featured { max-width: 1200px; margin: 2rem auto; padding: 0 1rem; }
        .featured h2 { text-align: center; color: #2c3e50; margin-bottom: 2rem; }
        .products-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; }
        .product-card { background: white; padding: 1rem; border-radius: 8px; text-align: center; box-shadow: 0 3px 10px rgba(0,0,0,0.1); }
        .product-image { width: 100%; height: 150px; object-fit: contain; margin-bottom: 1rem; }
        .product-card h3 { color: #2c3e50; margin: 0 0 0.5rem; font-size: 1.1rem; }
        .price { color: #e74c3c; font-weight: bold; font-size: 1.2rem; margin: 0.5rem 0; }
        .qty-input { width: 50px; padding: 0.3rem; margin-right: 0.5rem; }
        .btn-add-cart { background: #27ae60; color: white; border: none; padding: 0.5rem 1rem; border-radius: 4px; cursor: pointer; width: 100%; margin-top: 0.5rem; }
        .btn-add-cart:hover { background: #219653; }
        
        /* Mobile */
        @media (max-width: 768px) {
            .nav-links { gap: 1rem; }
            .hero h2 { font-size: 2rem; }
            .hero p { font-size: 1rem; }
            .cat-grid, .products-grid { grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); }
        }
        @media (max-width: 480px) {
            .navbar { flex-direction: column; padding: 1rem; }
            .nav-links { flex-wrap: wrap; justify-content: center; margin-top: 1rem; }
            .cat-grid, .products-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand"><h1>🎵 Caribésounds</h1></div>
        <ul class="nav-links">
            <li><a href="index.php" class="active">Home</a></li>
            <li><a href="products.php">Products</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="register.php">Register</a></li>
            <li><a href="login.php">Login</a></li>
            <li><a href="cart.php">Cart 🛒 (<?= $cart_count ?>)</a></li>
            <li><a href="partners.php">Partners</a></li>
        </ul>
    </nav>

    <section class="hero">
        <h2>Your Sound, Your Style</h2>
        <p>Premium musical instruments and pro audio equipment for Caribbean musicians</p>
        <a href="products.php" class="btn">Shop Now</a>
    </section>

    <section class="categories">
        <h2>Shop by Category</h2>
        <div class="cat-grid">
            <div class="cat-card"><h3>🎸 Bass Guitars</h3><p>Classic to modern 5-strings</p><a href="products.php?category=bass" class="btn">Browse</a></div>
            <div class="cat-card"><h3>🎹 Keyboards</h3><p>Synthesizers & digital pianos</p><a href="products.php?category=keyboards" class="btn">Browse</a></div>
            <div class="cat-card"><h3>🥁 Drums</h3><p>Complete kits & accessories</p><a href="products.php?category=drums" class="btn">Browse</a></div>
            <div class="cat-card"><h3>🎻 Strings</h3><p>Violins & string instruments</p><a href="products.php?category=strings" class="btn">Browse</a></div>
            <div class="cat-card"><h3>🔊 Audio</h3><p>Speakers, mixers & cables</p><a href="products.php?category=audio" class="btn">Browse</a></div>
            <div class="cat-card"><h3>🎸 Guitars</h3><p>Electric & acoustic guitars</p><a href="products.php?category=guitars" class="btn">Browse</a></div>
        </div>
    </section>

    <?php if (isset($conn)): 
        $featured = mysqli_query($conn, "SELECT * FROM products ORDER BY RAND() LIMIT 6");
        if (mysqli_num_rows($featured) > 0): ?>
    <section class="featured">
        <h2>Featured Products</h2>
        <div class="products-grid">
            <?php while($product = mysqli_fetch_assoc($featured)): ?>
            <div class="product-card">
                <?php if ($product['image']): ?>
                    <img src="images/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="product-image">
                <?php endif; ?>
                <h3><?= htmlspecialchars($product['name']) ?></h3>
                <div class="price">$<?= number_format($product['price'], 2) ?></div>
                <form method="POST" action="cart.php">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <input type="number" name="quantity" value="1" min="1" class="qty-input">
                    <button type="submit" class="btn-add-cart">Add to Cart</button>
                </form>
            </div>
            <?php endwhile; ?>
        </div>
    </section>
    <?php endif; endif; ?>
</body>
</html>