
<?php
require_once __DIR__ . '/config/security.php';

$csrfToken = generateCsrfToken();

require_once 'config/db.php';

// Retrieve all products from the database
$sql = "SELECT * FROM products ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Products - TechStore</title>
    <link rel="stylesheet" href="assets/css/style.css?v=6">
</head>
<body>

<header class="navbar">
    <div class="logo">TechStore</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="products.php">Products</a>
        <a href="cart.php">
    Cart (<span id="cart-count"><?= array_sum($_SESSION['cart'] ?? []) ?></span>)
</a>

        <?php if (isset($_SESSION['user_id'])): ?>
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

<main class="products-container">
    <h1>Our Electronics Accessories</h1>
    <p>Browse our range of electronics accessories.</p>
<div id="cart-notification" role="status" aria-live="polite"></div>

    <div class="products-grid">

        <?php foreach ($products as $product): ?>
            <div class="product-card">

                <h2>
                    <?= htmlspecialchars($product['product_name']) ?>
                </h2>

                <p>
                    <?= htmlspecialchars($product['description']) ?>
                </p>

                <p class="product-price">
                    €<?= number_format((float)$product['price'], 2) ?>
                </p>

                <p>
                    Stock available:
                    <?= (int)$product['stock'] ?>
                </p>

                <form action="add_to_cart.php" method="POST" class="add-to-cart-form">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
    <input
        type="hidden"
        name="product_id"
        value="<?= (int)$product['id'] ?>"
    >

    <button type="submit" class="add-cart-btn">
        Add to Cart
    </button>
</form>

            </div>
        <?php endforeach; ?>

        <?php if (empty($products)): ?>
            <p>No products are currently available.</p>
        <?php endif; ?>

    </div>
</main>
<script src="assets/js/script.js?v=5"></script>

</body>
</html>
