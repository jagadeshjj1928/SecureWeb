
<?php
require_once __DIR__ . '/config/security.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechStore - Electronics Accessories</title>
    <link rel="stylesheet" href="assets/css/style.css?v=2">
</head>
<body>

<header class="store-header">
    <div class="store-logo">TechStore</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="products.php">Products</a>
        <a href="cart.php">Cart</a>

        <?php if (isset($_SESSION["user_id"])): ?>
            <a href="orders.php">My Orders</a>
           <form action="logout.php" method="POST" class="logout-form">
    <input type="hidden" name="csrf_token"
        value="<?= htmlspecialchars(generateCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">

    <button type="submit" class="logout-btn">
        Logout
    </button>
</form>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>

<section class="hero">
    <div class="hero-content">
        <h1>Upgrade Your Tech Experience</h1>
        <p>Discover quality electronics accessories at affordable prices.</p>
        <a href="products.php" class="shop-button">Shop Now</a>
    </div>
</section>

<section class="categories">
    <h2>Shop Electronics Accessories</h2>

    <div class="category-container">
        <div class="category-card">
            <h3>Headphones</h3>
            <p>Enjoy your favourite music.</p>
        </div>

        <div class="category-card">
            <h3>Chargers</h3>
            <p>Keep your devices powered.</p>
        </div>

        <div class="category-card">
            <h3>Keyboards</h3>
            <p>Improve your workspace.</p>
        </div>

        <div class="category-card">
            <h3>Accessories</h3>
            <p>Explore useful tech products.</p>
        </div>
    </div>
</section>

<footer class="store-footer">
    <p>&copy; <?php echo date("Y"); ?> TechStore. All rights reserved.</p>
</footer>

</body>
</html>
