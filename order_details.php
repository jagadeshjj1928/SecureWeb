
<?php
require_once __DIR__ . '/config/security.php';

require_once 'config/db.php';

// Make sure the customer is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Check that an order ID was provided
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    header("Location: orders.php");
    exit;
}

$order_id = (int) $_GET['id'];
$user_id = $_SESSION['user_id'];

// Fetch this order only if it belongs to the logged-in customer
$stmt = $pdo->prepare(
    "SELECT * FROM orders WHERE id = ? AND user_id = ?"
);
$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header("Location: orders.php");
    exit;
}

// Fetch the products in this order
$stmt = $pdo->prepare(
    "SELECT order_items.*, products.product_name
     FROM order_items
     JOIN products ON order_items.product_id = products.id
     WHERE order_items.order_id = ?"
);
$stmt->execute([$order_id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - TechStore</title>
    <link rel="stylesheet" href="assets/css/style.css?v=7">
</head>
<body>

<header class="navbar">
    <a href="index.php" class="logo">TechStore</a>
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

<div class="checkout-container">
    <h1>Order Details</h1>

    <div class="checkout-summary order-details-card">

    <p><strong>Order Number:</strong>
        <?= htmlspecialchars((string)$order['id']) ?>
    </p>

    <p><strong>Order Date:</strong>
        <?= htmlspecialchars($order['created_at']) ?>
    </p>

    <p><strong>Status:</strong>
        <?= htmlspecialchars($order['status']) ?>
    </p>

    <h2>Products Purchased</h2>

    <?php foreach ($items as $item): ?>
        <div class="checkout-item">
            <div>
                <strong>
                    <?= htmlspecialchars($item['product_name']) ?>
                </strong>
                <p>Quantity: <?= (int)$item['quantity'] ?></p>
                <p>Price per item: €<?= number_format((float)$item['price'], 2) ?></p>
            </div>

            <strong>
                €<?= number_format(
                    (float)$item['price'] * (int)$item['quantity'],
                    2
                ) ?>
            </strong>
        </div>
    <?php endforeach; ?>

    <h2 class="checkout-total">
        Total: €<?= number_format((float)$order['total_amount'], 2) ?>
    </h2>

            <p>
            <a href="orders.php" class="view-order-btn">
                Back to My Orders
            </a>
        </p>

    </div>
</div>

</body>
</html>