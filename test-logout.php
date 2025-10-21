<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

echo "<h1>Logout Test</h1>";

echo "<h2>Current Session Status</h2>";
echo "<p>Is logged in: " . (isLoggedIn() ? 'YES' : 'NO') . "</p>";

if (isLoggedIn()) {
    echo "<p>User ID: " . ($_SESSION['user_id'] ?? 'Not set') . "</p>";
    echo "<p>User Name: " . ($_SESSION['user_name'] ?? 'Not set') . "</p>";
    echo "<p>User Role: " . ($_SESSION['user_role'] ?? 'Not set') . "</p>";
    
    echo "<h2>Session Data</h2>";
    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";
    
    echo "<h2>Test Logout</h2>";
    echo "<p><a href='logout.php' style='background: red; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Test Logout</a></p>";
} else {
    echo "<p>Not logged in. <a href='login.php'>Login here</a></p>";
}

echo "<h2>Quick Actions</h2>";
echo "<p><a href='index.php'>Homepage</a></p>";
echo "<p><a href='login.php'>Login</a></p>";
echo "<p><a href='debug-session.php'>Debug Session</a></p>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Logout Test - Esports Hub</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        pre { background: #f5f5f5; padding: 10px; border-radius: 5px; }
        a { color: #007cba; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
</body>
</html>
