<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

echo "<h2>Session Debug Information</h2>";
echo "<pre>";
echo "Session ID: " . session_id() . "\n";
echo "Session Status: " . session_status() . "\n";
echo "Session Data:\n";
print_r($_SESSION);
echo "</pre>";

echo "<h2>Test Login</h2>";
echo "<p>Try logging in with:</p>";
echo "<ul>";
echo "<li>Email: admin@esportify.com</li>";
echo "<li>Password: admin123</li>";
echo "</ul>";

echo "<h2>Database Test</h2>";
try {
    $stmt = $pdo->query("SELECT id, name, email, role FROM users WHERE role = 'admin'");
    $admin = $stmt->fetch();
    if ($admin) {
        echo "<p>Admin user found:</p>";
        echo "<pre>";
        print_r($admin);
        echo "</pre>";
    } else {
        echo "<p>No admin user found. Please run setup.php first.</p>";
    }
} catch (Exception $e) {
    echo "<p>Database error: " . $e->getMessage() . "</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Test Login - Esports Hub</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        pre { background: #f5f5f5; padding: 10px; border-radius: 5px; }
        .login-form { max-width: 400px; margin: 20px 0; }
        .form-group { margin: 10px 0; }
        label { display: block; margin-bottom: 5px; }
        input[type="email"], input[type="password"] { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #007cba; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #005a87; }
    </style>
</head>
<body>
    <h1>Esports Hub - Test Login</h1>
    
    <div class="login-form">
        <h3>Quick Login Test</h3>
        <form method="POST" action="login.php">
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" value="admin@esportify.com" required>
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" value="admin123" required>
            </div>
            <button type="submit">Login</button>
        </form>
    </div>
    
    <p><a href="index.php">← Back to Homepage</a></p>
</body>
</html>
