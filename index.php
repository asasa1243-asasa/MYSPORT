<?php
session_start();
require_once 'includes/functions.php';
// Redirect user based on authentication status
if (isLogged()) {
    header("Location: pages/dashboard.php");
    exit;
} else {
    header("Location: auth/login.php");
    exit;
}