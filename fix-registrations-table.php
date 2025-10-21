<?php
require_once 'config/database.php';

echo "<h1>Fix Registrations Table</h1>";

try {
    // Check if payment_details column exists
    $stmt = $pdo->query("SHOW COLUMNS FROM registrations LIKE 'payment_details'");
    $columnExists = $stmt->fetch();
    
    if (!$columnExists) {
        echo "<p>❌ payment_details column does not exist. Adding it...</p>";
        
        // Add the missing column
        $stmt = $pdo->prepare("ALTER TABLE registrations ADD COLUMN payment_details TEXT DEFAULT NULL");
        $stmt->execute();
        
        echo "<p>✅ payment_details column added successfully</p>";
    } else {
        echo "<p>✅ payment_details column already exists</p>";
    }
    
    // Show current table structure
    echo "<h2>Current Registrations Table Structure</h2>";
    $stmt = $pdo->query("DESCRIBE registrations");
    $columns = $stmt->fetchAll();
    
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    foreach ($columns as $column) {
        echo "<tr>";
        echo "<td>" . $column['Field'] . "</td>";
        echo "<td>" . $column['Type'] . "</td>";
        echo "<td>" . $column['Null'] . "</td>";
        echo "<td>" . $column['Key'] . "</td>";
        echo "<td>" . $column['Default'] . "</td>";
        echo "<td>" . $column['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<p>✅ Table structure updated successfully</p>";
    
} catch (PDOException $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<h2>Test Links</h2>";
echo "<p><a href='checkout.php?tournament_id=1'>Test Checkout</a></p>";
echo "<p><a href='test-otp-flow.php'>Test OTP Flow</a></p>";
echo "<p><a href='debug-payment-issues.php'>Debug Payment Issues</a></p>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Fix Registrations Table - Esports Hub</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; margin: 10px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        a { color: #007cba; text-decoration: none; }
        a:hover { text-decoration: underline; }
        h1, h2 { color: #333; }
    </style>
</head>
<body>
</body>
</html>
