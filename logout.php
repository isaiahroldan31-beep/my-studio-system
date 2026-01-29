<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Get user type before destroying session
$user_type = $_SESSION['user_type'] ?? 'customer';

// Destroy session
session_destroy();

// Redirect based on user type
if ($user_type === 'admin') {
    header("Location: Admin/login.php");
    exit();
} else {
    header("Location: Customer/login.php");
    exit();
}
?>
