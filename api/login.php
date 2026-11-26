
<?php

session_start();

header("Content-Type: application/json");

$token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $token)
) {
    http_response_code(403);
    echo json_encode([
        "success" => false,
        "message" => "Security validation failed. Refresh the page."
    ]);
    exit;
}

require_once "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

$email = strtolower(trim($data["email"] ?? ""));
$password = $data["password"] ?? "";

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === "") {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Please enter a valid email and password."
    ]);
    exit;
}

$sql = "SELECT id, full_name, email, password
        FROM users
        WHERE email = :email
        LIMIT 1";

$stmt = $pdo->prepare($sql);
$stmt->execute([":email" => $email]);

$user = $stmt->fetch();

if (!$user || !password_verify($password, $user["password"])) {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "Invalid email or password."
    ]);
    exit;
}

// Prevent session fixation
session_regenerate_id(true);

// Store authenticated user information
$_SESSION["user_id"] = $user["id"];
$_SESSION["user_name"] = $user["full_name"];

echo json_encode([
    "success" => true,
    "message" => "Login successful!",
    "redirect" => "dashboard.php"
]);
