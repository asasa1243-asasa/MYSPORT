<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
// Check if request is POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Verify CSRF token
    if (!isset($_POST['token']) || !verifyToken($_POST['token'])) {
        die("Invalid request");
    }
    // Check if user is logged in
    if (isset($_SESSION['id'])) {
        // Delete user from database
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['id']]);
        // Clear session data
        $_SESSION = [];
        // Destroy session
        session_destroy();
    }
}
// Redirect to login page
header("Location: login.php");
exit;