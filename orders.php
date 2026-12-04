
<?php
require_once __DIR__ . '/config/security.php';

require_once 'config/db.php';

// Customers must be logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Retrieve only the logged-in customer's orders
$stmt = $pdo->prepare(
    "SELECT * FROM orders
     WHERE user_id = ?
     ORDER BY created_at DESC"
);

$stmt->execute([$_SESSION['user_id']]);

$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - TechStore</title>
    <link rel="stylesheet" href="assets/css/style.css?v=2">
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

<main class="products-container">

    <h1>My Orders</h1>

    <?php if (isset($_SESSION['success_message'])): ?>
        <p class="success-message">
            <?= htmlspecialchars($_SESSION['success_message']) ?>
        </p>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
        <p class="error-message">
            <?= htmlspecialchars($_SESSION['error_message']) ?>
        </p>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>

    <?php if (empty($orders)): ?>

        <p>You have not placed any orders yet.</p>

        <a href="products.php">Browse Products</a>

    <?php else: ?>

        <div class="orders-list">

            <?php foreach ($orders as $order): ?>

                <div class="product-card">

                    <h2>
                        Order #<?= (int)$order['id'] ?>
                    </h2>

                    <p>
                        Date:
                        <?= htmlspecialchars($order['created_at']) ?>
                    </p>

                    <p>
                        Total:
                        €<?= number_format((float)$order['total_amount'], 2) ?>
                    </p>

                    <p>
    <strong>Status:</strong>
    <?= htmlspecialchars($order['status']) ?>
</p>

<a href="order_details.php?id=<?= $order['id'] ?>" class="view-order-btn">
    View Details
</a>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</main>

</body>
</html>
