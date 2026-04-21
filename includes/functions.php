<?php
// Sanitize output (for HTML display)
function e($data)
{
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}
// Check if user is logged in
function isLogged()
{
    return isset($_SESSION['user']);
}
// Redirect if not logged in
function requireLogin()
{
    if (!isLogged()) {
        header("Location: ../auth/login.php");
        exit;
    }
}
// Generate CSRF token
function generateToken()
{
    // Create new token if not exists
    if (empty($_SESSION['token'])) {
        $_SESSION['token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['token'];
}
// Verify CSRF token
function verifyToken($token)
{
    if (isset($_SESSION['token']) && hash_equals($_SESSION['token'], $token)) {

        // Regenerate token after successful check (more secure)
        unset($_SESSION['token']);
        return true;
    }
    return false;
}