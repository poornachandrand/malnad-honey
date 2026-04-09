<?php
require_once 'config/config.php';

// Log the logout activity
if (isLoggedIn()) {
    logActivity('logout', 'User logged out: ' . $_SESSION['user_email']);
}

// Destroy session
session_destroy();

// Clear remember me cookie if exists
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, '/');
}

// Redirect to login page
flashMessage('success', 'You have been logged out successfully.');
redirect('login.php');
?>
