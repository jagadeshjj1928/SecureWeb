<?php
require_once __DIR__ . '/config/security.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cart.php');
    exit;
}

// SECURITY: Validate CSRF token
requireCsrfToken();

// Database connection
require_once __DIR__ . '/config/db.php';

// Validate product ID and quantity
$productId = filter_input(
    INPUT_POST,
    'product_id',
    FILTER_VALIDATE_INT
);

$quantity = filter_input(
    INPUT_POST,
    'quantity',
    FILTER_VALIDATE_INT
);

if (!$productId || $productId < 1 || !$quantity || $quantity < 1) {
    header('Location: cart.php');
    exit;
}

// Check product and available stock
$stmt = $pdo->prepare(
    "SELECT stock FROM products WHERE id = ?"
);

$stmt->execute([$productId]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);

// Update only if the product exists
// and enough stock is available
if ($product && $quantity <= (int)$product['stock']) {
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId] = $quantity;
    }
}

// Return to cart
header('Location: cart.php');
exit;
