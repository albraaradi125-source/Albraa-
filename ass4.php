<?php
session_start();

// Example: set user role manually for testing
// Change 'user' to 'admin' to test admin access
$_SESSION['role'] = 'user';

$type = $_GET['type'] ?? 'user';

if (!isset($_SESSION['role'])) {
    die("Access Denied");
}

if ($type === 'admin' && $_SESSION['role'] !== 'admin') {
    die("Unauthorized Access");
}

if ($type === 'admin') {
    echo "Admin Report";
} else {
    echo "User Report";
}
?>
