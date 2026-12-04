<?php
require_once __DIR__ . '/config/security.php';

// Require customer login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/config/db.php';

// Generate CSRF token
$csrfToken = generateCsrfToken();

// Retrieve shopping cart
$cart = $_SESSION['cart'] ?? [];
$cartProducts = [];
$total = 0;

if (!empty($cart)) {
    $ids = array_keys($cart);

    $placeholders = implode(
        ',',
        array_fill(0, count($ids), '?')
    );

    $stmt = $pdo->prepare(
        "SELECT * FROM products WHERE id IN ($placeholders)"
    );

    $stmt->execute($ids);

    $cartProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($cartProducts as $product) {
        $quantity = (int)($cart[$product['id']] ?? 0);
        $total += (float)$product['price'] * $quantity;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Checkout - TechStore</title>

    <link rel="stylesheet"
          href="assets/css/style.css?v=2">
</head>

<body>

<header class="navbar">
    <div class="logo">TechStore</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="products.php">Products</a>
        <a href="cart.php">Cart</a>
        <a href="orders.php">My Orders</a>
        <form action="logout.php" method="POST" class="logout-form">
    <input type="hidden" name="csrf_token"
        value="<?= htmlspecialchars(generateCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">

    <button type="submit" class="logout-btn">
        Logout
    </button>
</form>
    </nav>
</header>

<main class="checkout-container">

    <h1>Checkout</h1>

    <?php if (empty($cartProducts)): ?>

        <div class="checkout-empty">
            <p>
                Your cart is empty.
                Please add products before checkout.
            </p>

            <a href="products.php">Browse Products</a>
        </div>

    <?php else: ?>

        <div class="checkout-summary">

            <h2>Order Summary</h2>

            <?php foreach ($cartProducts as $product): ?>

                <?php
                    $quantity = (int)($cart[$product['id']] ?? 0);
                    $subtotal = (float)$product['price'] * $quantity;
                ?>

                <div class="checkout-item">

                    <span>
                        <?= htmlspecialchars(
                            $product['product_name'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                        × <?= $quantity ?>
                    </span>

                    <strong>
                        €<?= number_format($subtotal, 2) ?>
                    </strong>

                </div>

            <?php endforeach; ?>

            <div class="checkout-total">
                Total: €<?= number_format($total, 2) ?>
            </div>

            <form action="place_order.php" method="POST">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars(
                        $csrfToken,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                >

                <button type="submit" class="add-cart-btn">
                    Place Order
                </button>

            </form>

        </div>

    <?php endif; ?>

</main>

</body>
</html>
