<?php
require_once 'config/database.php';

echo "<h1>Update Database Roles</h1>";

try {
    // Update the users table to add verified_user role
    $sql = "ALTER TABLE users MODIFY COLUMN role ENUM('user', 'verified_user', 'moderator', 'admin') DEFAULT 'user'";
    $pdo->exec($sql);
    echo "<p>✅ Successfully updated users table to include 'verified_user' role</p>";
    
    // Check current roles
    $stmt = $pdo->query("SELECT role, COUNT(*) as count FROM users GROUP BY role");
    $roles = $stmt->fetchAll();
    
    echo "<h2>Current User Roles:</h2>";
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>Role</th><th>Count</th></tr>";
    foreach ($roles as $role) {
        echo "<tr><td>" . htmlspecialchars($role['role']) . "</td><td>" . $role['count'] . "</td></tr>";
    }
    echo "</table>";
    
    echo "<h2>Next Steps:</h2>";
    echo "<p><a href='admin/dashboard.php'>Go to Admin Dashboard</a></p>";
    echo "<p><a href='admin/users.php'>Manage Users</a></p>";
    echo "<p><a href='index.php'>Homepage</a></p>";
    
} catch (PDOException $e) {
    echo "<p>❌ Error updating database: " . $e->getMessage() . "</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Database Roles - Esports Hub</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; margin: 10px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        a { color: #007cba; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
</body>
</html>
