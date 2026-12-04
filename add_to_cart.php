<?php
require_once __DIR__ . '/config/security.php';

header('Content-Type: application/json');

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method.'
    ]);
    exit;
}

// SECURITY: Validate CSRF token
$csrfToken = $_POST['csrf_token']
    ?? $_SERVER['HTTP_X_CSRF_TOKEN']
    ?? '';

if (!validateCsrfToken($csrfToken)) {
    http_response_code(403);

    echo json_encode([
        'success' => false,
        'message' => 'Invalid or missing security token.'
    ]);
    exit;
}

// Database connection
require_once __DIR__ . '/config/db.php';

// Validate product ID
$productId = filter_input(
    INPUT_POST,
    'product_id',
    FILTER_VALIDATE_INT
);

if (!$productId || $productId < 1) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Invalid product.'
    ]);
    exit;
}

// Retrieve product information
$stmt = $pdo->prepare(
    "SELECT id, product_name, stock
     FROM products
     WHERE id = ?"
);

$stmt->execute([$productId]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);

// Check product availability
if (!$product || (int)$product['stock'] < 1) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Product is unavailable or out of stock.'
    ]);
    exit;
}

// Create shopping cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Check current quantity
$currentQuantity = (int)(
    $_SESSION['cart'][$productId] ?? 0
);

// Prevent adding more than available stock
if ($currentQuantity >= (int)$product['stock']) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Maximum available stock reached.'
    ]);
    exit;
}

// Add product to shopping cart
$_SESSION['cart'][$productId] = $currentQuantity + 1;

// Calculate total number of items
$cartCount = array_sum($_SESSION['cart']);

// Return successful response
echo json_encode([
    'success' => true,
    'message' => $product['product_name'] . ' added to cart successfully!',
    'cart_count' => $cartCount
]);

exit;
