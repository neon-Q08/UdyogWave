<?php
require_once __DIR__ . '/../config/config.php';

// Destroy session and logout
session_destroy();
showSuccess('You have been logged out successfully.');
redirect('/auth/login.php');
?>
