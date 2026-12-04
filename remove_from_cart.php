<?php
require_once __DIR__ . '/config/security.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cart.php');
    exit;
}

// SECURITY: Validate CSRF token
requireCsrfToken();

// Validate the product ID
$productId = filter_input(
    INPUT_POST,
    'product_id',
    FILTER_VALIDATE_INT
);

if (!$productId || $productId < 1) {
    header('Location: cart.php');
    exit;
}

// Remove the product from the session cart
if (isset($_SESSION['cart'][$productId])) {
    unset($_SESSION['cart'][$productId]);
}

// Return to the cart page
header('Location: cart.php');
exit;
