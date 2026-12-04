<?php

// Start the session if it is not already active.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Generate a secure CSRF token.
function generateCsrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// Validate a submitted CSRF token.
function validateCsrfToken($token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && is_string($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

// Reject requests containing missing or invalid tokens.
function requireCsrfToken(): void
{
    $token = $_POST['csrf_token']
        ?? $_SERVER['HTTP_X_CSRF_TOKEN']
        ?? '';

    if (!validateCsrfToken($token)) {
        http_response_code(403);
        exit('Invalid or missing security token.');
    }
}
