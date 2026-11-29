
<?php
session_start();

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - TechStore</title>

    <link rel="stylesheet" href="assets/css/style.css?v=2">

    <meta name="csrf-token"
          content="<?php echo htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8"); ?>">
</head>

<body>

<div class="auth-container">
    <h2>Create Your TechStore Account</h2>
    <p>Register to start shopping with us.</p>

    <form id="register-form">

        <label for="register-name">Full Name</label>
        <input type="text" id="register-name" required maxlength="100">

        <label for="register-email">Email Address</label>
        <input type="email" id="register-email" required maxlength="150">

        <label for="register-password">Password</label>
        <input type="password" id="register-password" required minlength="8">

        <label for="confirm-password">Confirm Password</label>
        <input type="password" id="confirm-password" required minlength="8">

        <button type="submit">Register</button>

    </form>

    <p id="message"></p>

    <p>Already have an account?
        <a href="login.php">Login here</a>
    </p>

    <p><a href="index.php">Back to Home</a></p>
</div>

<script src="assets/js/script.js"></script>

</body>
</html>
