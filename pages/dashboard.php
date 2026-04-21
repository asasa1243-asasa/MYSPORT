<?php
session_start();
require_once '../includes/functions.php';
requireLogin();
?>
<link rel="stylesheet" href="../assets/style.css">
<div class="navbar">
    <h2>MySport</h2>
    <div class="nav-right">
        <span class="user-name">
            Name: <?= e($_SESSION['user']); ?>
        </span>
        <div class="nav-actions">
            <!-- Logout as POST (more secure) -->
            <form method="POST" action="../auth/logout.php">
                <input type="hidden" name="token" value="<?= generateToken(); ?>">
                <button type="submit" class="btn logout">Logout</button>
            </form>
            <!-- Delete account -->
            <form method="POST" action="../auth/delete.php">
                <input type="hidden" name="token" value="<?= generateToken(); ?>">
                <button type="submit" class="btn delete">Delete</button>
            </form>
        </div>
    </div>
</div>
<div class="main">
    <h1>Welcome to MySport 👋</h1>
    <?php if (isset($_GET['welcome'])): ?>
        <div id="welcomeAlert" class="alert success">
            Welcome back 🎉
        </div>
    <?php endif; ?>
    <div class="sports">
        <div class="card-sport">
            <h3>⚽ Football</h3>
            <p>Latest news</p>
        </div>
        <div class="card-sport">
            <h3>🏀 Basketball</h3>
            <p>Latest news</p>
        </div>
        <div class="card-sport">
            <h3>🎾 Tennis</h3>
            <p>Latest news</p>
        </div>
        <div class="card-sport">
            <h3>🏋️ Fitness</h3>
            <p>Latest news</p>
        </div>
    </div>
</div>
<script>
    // Hide alert after 3 seconds
    setTimeout(() => {
        const alert = document.getElementById("welcomeAlert");
        if (alert) {
            alert.style.display = "none";
        }
    }, 3000);
</script>