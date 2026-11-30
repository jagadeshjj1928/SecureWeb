
<?php
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token"
      content="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
    <title>Login & Registration</title>
    <link rel="stylesheet" href="assets/css/style.css?v=3">

</head>
<body>

    <div class="container">

        <div class="form-box">

            <h1 id="form-title">Login</h1>
            <?php if (isset($_GET['registered']) && $_GET['registered'] == '1'): ?>
    <p class="success-message">
        Registration successful! Please log in with your new account.
    </p>
<?php endif; ?>

            <!-- Login Form -->
            <form id="login-form">

                <div class="input-group">
                    <label>Email Address</label>
                    <input type="email" id="login-email"
                           placeholder="Enter your email" required>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <div class="password-box">
                        <input type="password" id="login-password"
                               placeholder="Enter your password" required>
                        <span class="toggle-password"
                              onclick="togglePassword('login-password', this)">
                            Show
                        </span>
                    </div>
                </div>

                <div class="form-options">
                    <label>
                        <input type="checkbox"> Remember me
                    </label>
                    <a href="#">Forgot Password?</a>
                </div>

                <button type="submit" class="btn">Login</button>

                <p class="switch-text">
                    Don't have an account?
                    <a href="#" onclick="showRegister(event)">Register</a>
                </p>

            </form>


            <!-- Registration Form -->
            <form id="register-form" class="hidden">

                <div class="input-group">
                    <label>Full Name</label>
                    <input type="text" id="register-name"
                           placeholder="Enter your full name" required>
                </div>

                <div class="input-group">
                    <label>Email Address</label>
                    <input type="email" id="register-email"
                           placeholder="Enter your email" required>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <div class="password-box">
                        <input type="password" id="register-password"
                               placeholder="Create a password"
                               minlength="8" required>
                        <span class="toggle-password"
                              onclick="togglePassword('register-password', this)">
                            Show
                        </span>
                    </div>
                </div>

                <div class="input-group">
                    <label>Confirm Password</label>
                    <input type="password" id="confirm-password"
                           placeholder="Confirm your password" required>
                </div>

                <button type="submit" class="btn">Create Account</button>

                <p class="switch-text">
                    Already have an account?
                    <a href="#" onclick="showLogin(event)">Login</a>
                </p>

            </form>

            <p id="message"></p>

        </div>

    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>
