<?php
require_once 'config/database.php';

echo "<h1>Create Admin User</h1>";

try {
    // Check if admin user already exists
    $stmt = $pdo->query("SELECT id, name, email FROM users WHERE role = 'admin'");
    $existingAdmin = $stmt->fetch();
    
    if ($existingAdmin) {
        echo "<p>Admin user already exists:</p>";
        echo "<pre>";
        print_r($existingAdmin);
        echo "</pre>";
        echo "<p><a href='login.php'>Go to Login</a></p>";
    } else {
        // Create admin user
        $name = 'Admin User';
        $email = 'admin@esportify.com';
        $password = password_hash('admin123', PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, password, role, status, email_verified, created_at) 
            VALUES (?, ?, ?, 'admin', 'active', 1, NOW())
        ");
        
        if ($stmt->execute([$name, $email, $password])) {
            $adminId = $pdo->lastInsertId();
            echo "<p>✅ Admin user created successfully!</p>";
            echo "<p>ID: " . $adminId . "</p>";
            echo "<p>Email: " . $email . "</p>";
            echo "<p>Password: admin123</p>";
            echo "<p><a href='login.php'>Go to Login</a></p>";
        } else {
            echo "<p>❌ Failed to create admin user</p>";
        }
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Admin - Esports Hub</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        pre { background: #f5f5f5; padding: 10px; border-radius: 5px; }
        a { color: #007cba; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <p><a href="index.php">← Back to Homepage</a></p>
    <p><a href="check-database.php">← Check Database</a></p>
</body>
</html>
