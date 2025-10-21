<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

echo "<h1>Session Debug Information</h1>";

echo "<h2>Session Configuration</h2>";
echo "<pre>";
echo "Session ID: " . session_id() . "\n";
echo "Session Status: " . session_status() . "\n";
echo "Session Name: " . session_name() . "\n";
echo "Session Save Path: " . session_save_path() . "\n";
echo "Session Cookie Params:\n";
print_r(session_get_cookie_params());
echo "</pre>";

echo "<h2>Current Session Data</h2>";
echo "<pre>";
if (empty($_SESSION)) {
    echo "Session is empty\n";
} else {
    print_r($_SESSION);
}
echo "</pre>";

echo "<h2>Login Status</h2>";
echo "<p>Is logged in: " . (isLoggedIn() ? 'YES' : 'NO') . "</p>";
echo "<p>Is admin: " . (isAdmin() ? 'YES' : 'NO') . "</p>";

echo "<h2>Database Connection Test</h2>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch();
    echo "<p>Database connected successfully. Users in database: " . $result['count'] . "</p>";
} catch (Exception $e) {
    echo "<p>Database error: " . $e->getMessage() . "</p>";
}

echo "<h2>Quick Actions</h2>";
echo "<p><a href='test-login.php'>Test Login Page</a></p>";
echo "<p><a href='login.php'>Login Page</a></p>";
echo "<p><a href='index.php'>Homepage</a></p>";

if (isLoggedIn()) {
    echo "<p><a href='dashboard.php'>Dashboard</a></p>";
    echo "<p><a href='logout.php'>Logout</a></p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Session Debug - Esports Hub</title>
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
