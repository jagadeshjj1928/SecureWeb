<?php
require_once __DIR__ . '/config/security.php';


// Customer must be logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cart.php');
    exit;
}

// SECURITY: Validate CSRF token before processing the order.
requireCsrfToken();

require_once __DIR__ . '/config/db.php';

$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    header('Location: cart.php');
    exit;
}

try {
    $pdo->beginTransaction();

    $total = 0;
    $orderProducts = [];

    // Check stock and get current prices from the database
    $stmt = $pdo->prepare(
        "SELECT id, price, stock
         FROM products
         WHERE id = ?
         FOR UPDATE"
    );

    foreach ($cart as $productId => $quantity) {
        $productId = (int)$productId;
        $quantity = (int)$quantity;

        if ($productId < 1 || $quantity < 1) {
            throw new Exception('Invalid cart information.');
        }

        $stmt->execute([$productId]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product || $quantity > (int)$product['stock']) {
            throw new Exception('A product is unavailable or has insufficient stock.');
        }

        $price = (float)$product['price'];
        $total += $price * $quantity;

        $orderProducts[] = [
            'id' => $productId,
            'quantity' => $quantity,
            'price' => $price
        ];
    }

    // Create the order
    $orderStmt = $pdo->prepare(
        "INSERT INTO orders (user_id, total_amount, status)
         VALUES (?, ?, 'Pending')"
    );

    $orderStmt->execute([
        $_SESSION['user_id'],
        $total
    ]);

    $orderId = $pdo->lastInsertId();

    // Save order items and reduce stock
    $itemStmt = $pdo->prepare(
        "INSERT INTO order_items
         (order_id, product_id, quantity, price)
         VALUES (?, ?, ?, ?)"
    );

    $stockStmt = $pdo->prepare(
        "UPDATE products
         SET stock = stock - ?
         WHERE id = ? AND stock >= ?"
    );

    foreach ($orderProducts as $item) {
        $itemStmt->execute([
            $orderId,
            $item['id'],
            $item['quantity'],
            $item['price']
        ]);

        $stockStmt->execute([
            $item['quantity'],
            $item['id'],
            $item['quantity']
        ]);

        if ($stockStmt->rowCount() !== 1) {
            throw new Exception('Product stock could not be updated.');
        }
    }

    $pdo->commit();

    // Clear the cart after successful order
    unset($_SESSION['cart']);

    $_SESSION['success_message'] =
        "Your order #" . $orderId . " was placed successfully.";

    header('Location: orders.php');
    exit;

} catch (Exception $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    // Log technical error details
    error_log("Order processing error: " . $e->getMessage());

    // Display a safe error message
    $_SESSION['error_message'] =
        "Unable to place your order. Please try again.";

    header('Location: checkout.php');
    exit;
}
