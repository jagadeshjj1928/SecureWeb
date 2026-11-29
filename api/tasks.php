
<?php

session_start();

header("Content-Type: application/json");

// Check authentication
if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "Please login first."
    ]);
    exit;
}

require_once "../config/db.php";

$userId = (int) $_SESSION["user_id"];

// GET: Retrieve tasks belonging to the logged-in user
if ($_SERVER["REQUEST_METHOD"] === "GET") {

    $sql = "SELECT id, title, description, due_date, status, created_at
            FROM tasks
            WHERE user_id = :user_id
            ORDER BY created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([":user_id" => $userId]);

    echo json_encode([
        "success" => true,
        "tasks" => $stmt->fetchAll()
    ]);
    exit;
}

// POST: Add a new task
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // CSRF protection
    $token = $_SERVER["HTTP_X_CSRF_TOKEN"] ?? "";

    if (
        empty($_SESSION["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $token)
    ) {
        http_response_code(403);
        echo json_encode([
            "success" => false,
            "message" => "Security validation failed."
        ]);
        exit;
    }

    $data = json_decode(file_get_contents("php://input"), true);

    if (!is_array($data)) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Invalid request data."
        ]);
        exit;
    }

    $title = trim($data["title"] ?? "");
    $description = trim($data["description"] ?? "");
    $dueDate = trim($data["due_date"] ?? "");

    if ($title === "" || strlen($title) > 150) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Enter a task title (maximum 150 characters)."
        ]);
        exit;
    }

    // Validate optional due date
    if ($dueDate !== "") {
        $date = DateTime::createFromFormat("!Y-m-d", $dueDate);

        if (!$date || $date->format("Y-m-d") !== $dueDate) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "Please enter a valid due date."
            ]);
            exit;
        }
    } else {
        $dueDate = null;
    }

    $sql = "INSERT INTO tasks
            (user_id, title, description, due_date)
            VALUES (:user_id, :title, :description, :due_date)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":user_id" => $userId,
        ":title" => $title,
        ":description" => $description,
        ":due_date" => $dueDate
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Task added successfully!",
        "task_id" => $pdo->lastInsertId()
    ]);
    exit;
}

// Reject unsupported methods
http_response_code(405);

echo json_encode([
    "success" => false,
    "message" => "Method not allowed."
]);
