<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
$message = "";
// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Check CSRF token
    if (!isset($_POST['token']) || !verifyToken($_POST['token'])) {
        die("Invalid request");
    }
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];
    $birthdate = $_POST['birthdate'];
    // Validate inputs
    if (empty($username) || empty($email) || empty($password) || empty($confirm) || empty($birthdate)) {
        $message = "All fields are required";
    } elseif (strlen($username) < 3) {
        $message = "Username must be at least 3 characters";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email";
    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters";
    } elseif (!preg_match("/[A-Z]/", $password) || !preg_match("/[0-9]/", $password)) {
        $message = "Password must contain a number and an uppercase letter";
    } elseif ($password !== $confirm) {
        $message = "Passwords do not match";
    } else {
        // Check if email or username exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$email, $username]);
        if ($stmt->rowCount()) {
            $message = "Email or username already exists";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users(username, email, password, birthdate) VALUES(?,?,?,?)");
            $stmt->execute([$username, $email, $hash, $birthdate]);
            header("Location: login.php?success=1");
            exit;
        }
    }
}
?>
<link rel="stylesheet" href="../assets/style.css">
<div class="container">
    <div class="left">
        <h1>MySport</h1>
        <p>Join the game 🏆</p>
    </div>
    <div class="right">
        <div class="card">
            <h2>Register</h2>
            <?php if ($message): ?>
                <div class="alert error">
                    <?= e($message); ?>
                </div>
            <?php endif; ?>
            <form method="POST">
                <input type="hidden" name="token" value="<?= generateToken(); ?>">
                <input type="text" name="username" placeholder="Username" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="date" name="birthdate" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="password" name="confirm" placeholder="Confirm Password" required>
                <button>Register</button>
            </form>
            <a href="login.php" class="link">Login</a>
        </div>
    </div>
</div>