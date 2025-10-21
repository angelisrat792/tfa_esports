<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

echo "<h1>Test About Page</h1>";

echo "<h2>Session Status</h2>";
echo "<p>Is logged in: " . (isLoggedIn() ? 'YES' : 'NO') . "</p>";

if (isLoggedIn()) {
    echo "<p>User: " . ($_SESSION['user_name'] ?? 'Unknown') . "</p>";
}

echo "<h2>Test Navigation Include</h2>";
try {
    ob_start();
    include 'includes/navbar.php';
    $navbar = ob_get_clean();
    echo "<p>✅ Navbar included successfully</p>";
    echo "<div style='border: 1px solid #ccc; padding: 10px; margin: 10px 0;'>";
    echo "<h4>Navbar Preview:</h4>";
    echo substr(strip_tags($navbar), 0, 200) . "...";
    echo "</div>";
} catch (Exception $e) {
    echo "<p>❌ Error including navbar: " . $e->getMessage() . "</p>";
}

echo "<h2>Test About Page</h2>";
echo "<p><a href='about.php' target='_blank'>Open About Page</a></p>";

echo "<h2>Quick Actions</h2>";
echo "<p><a href='index.php'>Homepage</a></p>";
echo "<p><a href='login.php'>Login</a></p>";
echo "<p><a href='check-includes.php'>Check All Includes</a></p>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Test About - Esports Hub</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        a { color: #007cba; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
</body>
</html>
