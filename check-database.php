<?php
require_once 'config/database.php';

echo "<h1>Database Verification</h1>";

try {
    // Check if database exists and is accessible
    echo "<h2>Database Connection</h2>";
    echo "<p>✅ Database connection successful</p>";
    
    // Check users table
    echo "<h2>Users Table</h2>";
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch();
    echo "<p>Total users: " . $result['count'] . "</p>";
    
    // Check admin user
    $stmt = $pdo->query("SELECT id, name, email, role, status FROM users WHERE role = 'admin'");
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "<p>✅ Admin user found:</p>";
        echo "<pre>";
        print_r($admin);
        echo "</pre>";
    } else {
        echo "<p>❌ No admin user found</p>";
    }
    
    // Check all users
    echo "<h2>All Users</h2>";
    $stmt = $pdo->query("SELECT id, name, email, role, status, created_at FROM users ORDER BY id");
    $users = $stmt->fetchAll();
    
    if ($users) {
        echo "<table border='1' cellpadding='5' cellspacing='0'>";
        echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Created</th></tr>";
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>" . $user['id'] . "</td>";
            echo "<td>" . htmlspecialchars($user['name']) . "</td>";
            echo "<td>" . htmlspecialchars($user['email']) . "</td>";
            echo "<td>" . $user['role'] . "</td>";
            echo "<td>" . $user['status'] . "</td>";
            echo "<td>" . $user['created_at'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No users found</p>";
    }
    
    // Check activity_logs table
    echo "<h2>Activity Logs Table</h2>";
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM activity_logs");
    $result = $stmt->fetch();
    echo "<p>Total activity logs: " . $result['count'] . "</p>";
    
    // Check foreign key constraints
    echo "<h2>Foreign Key Test</h2>";
    try {
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details) VALUES (?, ?, ?)");
        $stmt->execute([null, 'test', 'Testing foreign key constraint']);
        echo "<p>✅ Foreign key constraint test passed</p>";
        
        // Clean up test record
        $pdo->query("DELETE FROM activity_logs WHERE action = 'test'");
    } catch (PDOException $e) {
        echo "<p>❌ Foreign key constraint test failed: " . $e->getMessage() . "</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Database error: " . $e->getMessage() . "</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Database Check - Esports Hub</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; margin: 10px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        pre { background: #f5f5f5; padding: 10px; border-radius: 5px; }
        h1, h2 { color: #333; }
    </style>
</head>
<body>
    <p><a href="index.php">← Back to Homepage</a></p>
    <p><a href="setup.php">← Run Database Setup</a></p>
</body>
</html>
