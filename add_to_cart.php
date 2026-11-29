
<?php
session_start();

require_once 'config/db.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: products.php');
    exit;
}

// Get and validate the product ID
$productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);

if (!$productId || $productId < 1) {
    header('Location: products.php');
    exit;
}

// Retrieve the product from the database
$stmt = $pdo->prepare(
    "SELECT id, product_name, stock FROM products WHERE id = ?"
);
$stmt->execute([$productId]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);

// Check that the product exists and has stock
if (!$product || (int)$product['stock'] < 1) {
    header('Location: products.php');
    exit;
}

// Create the cart if it does not exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Check the requested quantity against available stock
$currentQuantity = (int)($_SESSION['cart'][$productId] ?? 0);

if ($currentQuantity < (int)$product['stock']) {
    $_SESSION['cart'][$productId] = $currentQuantity + 1;
}

// Return the customer to the cart
header('Location: cart.php');
exit;
