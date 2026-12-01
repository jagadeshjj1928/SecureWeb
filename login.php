
<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"
          content="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

    <title>Login - TechStore</title>

    <link rel="stylesheet"
          href="assets/css/style.css?v=4">
</head>

<body>

    <header class="store-header">
        <div class="store-logo">TechStore</div>

        <nav>
            <a href="index.php">Home</a>
            <a href="products.php">Products</a>
            <a href="cart.php">Cart</a>
            <a href="register.php">Register</a>
        </nav>
    </header>

    <div class="auth-login-container">

        <div class="form-box">

            <h1 id="form-title">Login</h1>

            <p id="form-subtitle">
                Welcome back! Please login to your account.
            </p>

            <?php if (isset($_GET['registered']) && $_GET['registered'] === '1'): ?>

                <p class="success-message">
                    Registration successful!
                    Please log in with your new account.
                </p>

            <?php endif; ?>

            <!-- Login Section -->

            <div id="login-section">

                <form id="login-form" method="POST">

                    <div class="input-group">

                        <label for="login-email">
                            Email Address
                        </label>

                        <input type="email"
                               id="login-email"
                               placeholder="Enter your email"
                               autocomplete="email"
                               required>

                    </div>

                    <div class="input-group">

                        <label for="login-password">
                            Password
                        </label>

                        <div class="password-box">

                            <input type="password"
                                   id="login-password"
                                   placeholder="Enter your password"
                                   autocomplete="current-password"
                                   required>

                            <span class="toggle-password"
                                  onclick="togglePassword('login-password', this)">
                                Show
                            </span>

                        </div>

                    </div>

                    <button type="submit" class="btn">
                        Login
                    </button>

                    <p class="switch-text">
                        Don't have an account?

                        <a href="register.php">
                            Register
                        </a>
                    </p>

                </form>

            </div>

            <p id="message" aria-live="polite"></p>

        </div>

    </div>

    <script src="assets/js/script.js?v=4"></script>

</body>
</html>
