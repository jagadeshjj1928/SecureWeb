
<?php
session_start();

// Check whether the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$userName = $_SESSION["user_name"];
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Task Management</title>

    <meta name="csrf-token"
          content="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
</head>

<body>

    <h1>Welcome, <?php echo htmlspecialchars($userName, ENT_QUOTES, 'UTF-8'); ?>!</h1>

    <h2>Student Task Management</h2>

    <!-- Add Task Form -->
    <section>
        <h3>Add New Task</h3>

        <form id="task-form">

            <label for="task-title">Task Title</label>
            <input
                type="text"
                id="task-title"
                maxlength="150"
                required
                placeholder="Enter task title"
            >

            <br><br>

            <label for="task-description">Description</label>
            <textarea
                id="task-description"
                placeholder="Enter task description"
            ></textarea>

            <br><br>

            <label for="task-due-date">Due Date</label>
            <input type="date" id="task-due-date">

            <br><br>

            <button type="submit">Add Task</button>

        </form>

        <p id="task-message"></p>
    </section>

    <hr>

    <!-- Display Tasks -->
    <section>
        <h3>My Tasks</h3>

        <div id="task-list">
            Loading tasks...
        </div>
    </section>

    <br>

    <form action="logout.php" method="POST" class="logout-form">
    <input type="hidden" name="csrf_token"
        value="<?= htmlspecialchars(generateCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">

    <button type="submit" class="logout-btn">
        Logout
    </button>
</form>

    <script src="assets/js/dashboard.js"></script>

</body>
</html>
