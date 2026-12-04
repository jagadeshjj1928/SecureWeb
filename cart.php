<?php
require_once __DIR__ . '/config/security.php';
require_once __DIR__ . '/config/db.php';

$csrfToken = generateCsrfToken();

$cart = $_SESSION['cart'] ?? [];
$cartProducts = [];
$total = 0;

if (!empty($cart)) {
    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    $stmt = $pdo->prepare(
        "SELECT * FROM products WHERE id IN ($placeholders)"
    );
    $stmt->execute($ids);

    $cartProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - TechStore</title>
    <link rel="stylesheet" href="assets/css/style.css?v=2">
</head>
<body>

<header class="navbar">
    <div class="logo">TechStore</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="products.php">Products</a>
        <a href="cart.php">Cart</a>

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
    <h1>Your Shopping Cart</h1>

    <?php if (empty($cartProducts)): ?>

        <p>Your cart is currently empty.</p>

    <?php else: ?>

        <?php foreach ($cartProducts as $product): ?>

            <?php
                $quantity = (int)($cart[$product['id']] ?? 0);
                $subtotal = (float)$product['price'] * $quantity;
                $total += $subtotal;
            ?>

            <div class="product-card">
                <h2><?= htmlspecialchars($product['product_name']) ?></h2>

                <p>Price: €<?= number_format((float)$product['price'], 2) ?></p>

                <form action="update_cart.php" method="POST" class="quantity-form">

                    <!-- CSRF protection -->
                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                    >

                    <input
                        type="hidden"
                        name="product_id"
                        value="<?= (int)$product['id'] ?>"
                    >

                    <label>Quantity:</label>

                    <input
                        type="number"
                        name="quantity"
                        value="<?= $quantity ?>"
                        min="1"
                        max="<?= (int)$product['stock'] ?>"
                        required
                    >

                    <button type="submit" class="update-cart-btn">
                        Update
                    </button>
                </form>

                <p>
                    Subtotal: €<?= number_format($subtotal, 2) ?>
                </p>

                <form action="remove_from_cart.php" method="POST">

                    <!-- CSRF protection -->
                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                    >

                    <input
                        type="hidden"
                        name="product_id"
                        value="<?= (int)$product['id'] ?>"
                    >

                    <button type="submit" class="remove-cart-btn">
                        Remove
                    </button>
                </form>
            </div>

        <?php endforeach; ?>

        <h2>Total: €<?= number_format($total, 2) ?></h2>

        <div class="checkout-button-container">
            <a href="checkout.php" class="checkout-btn">
                Proceed to Checkout
            </a>
        </div>

    <?php endif; ?>
</main>

</body>
</html>
