<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
$message = "";
$type = "error";
// Show success message after registration
if (isset($_GET['success'])) {
    $message = "Account created successfully";
    $type = "success";
}
// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Check CSRF token
    if (!isset($_POST['token']) || !verifyToken($_POST['token'])) {
        die("Invalid request");
    }
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    // Validate inputs
    if (empty($email) || empty($password)) {
        $message = "All fields are required";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            // Secure session
            session_regenerate_id(true);
            $_SESSION['user'] = $user['username'];
            $_SESSION['id'] = $user['id'];
            header("Location: ../pages/dashboard.php?welcome=1");
            exit;
        } else {
            $message = "Invalid email or password";
        }
    }
}
?>
<link rel="stylesheet" href="../assets/style.css">
<div class="container">
    <div class="left">
        <h1>MySport</h1>
        <p>Welcome back ⚽</p>
    </div>
    <div class="right">
        <div class="card">
            <h2>Login</h2>
            <?php if ($message): ?>
                <div class="alert <?= $type ?>">
                    <?= e($message); ?>
                </div>
            <?php endif; ?>
            <form method="POST">
                <input type="hidden" name="token" value="<?= generateToken(); ?>">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button>Login</button>
            </form>
            <a href="register.php" class="link">Create Account</a>
        </div>
    </div>
</div>