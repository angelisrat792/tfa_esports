<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

echo "<h1>My Tournaments Test</h1>";

// Test 1: Check if user is logged in
if (!isLoggedIn()) {
    echo "<p>❌ User not logged in. <a href='login.php'>Login first</a></p>";
    exit;
}

echo "<p>✅ User is logged in as: " . htmlspecialchars($_SESSION['user_name'] ?? 'Unknown') . "</p>";

// Test 2: Check getUserTournaments function
echo "<h2>Testing getUserTournaments Function</h2>";
try {
    $userTournaments = getUserTournaments($pdo, $_SESSION['user_id']);
    echo "<p>✅ getUserTournaments function executed successfully</p>";
    echo "<p>Found " . count($userTournaments) . " tournaments</p>";
    
    if (!empty($userTournaments)) {
        echo "<h3>Sample Tournament Data:</h3>";
        $sample = $userTournaments[0];
        echo "<table border='1' cellpadding='5' cellspacing='0'>";
        echo "<tr><th>Field</th><th>Value</th></tr>";
        foreach ($sample as $key => $value) {
            echo "<tr><td>" . htmlspecialchars($key) . "</td><td>" . htmlspecialchars($value ?? 'NULL') . "</td></tr>";
        }
        echo "</table>";
        
        // Check for required fields
        $requiredFields = ['registration_type', 'registration_status', 'payment_status'];
        echo "<h3>Required Fields Check:</h3>";
        foreach ($requiredFields as $field) {
            if (isset($sample[$field])) {
                echo "<p>✅ $field: " . htmlspecialchars($sample[$field]) . "</p>";
            } else {
                echo "<p>❌ $field: Missing</p>";
            }
        }
    } else {
        echo "<p>ℹ️ No tournaments found for this user</p>";
        echo "<p><a href='tournaments.php'>Browse Tournaments</a> to register for some</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}

// Test 3: Check database structure
echo "<h2>Database Structure Check</h2>";
try {
    $stmt = $pdo->query("DESCRIBE registrations");
    $columns = $stmt->fetchAll();
    
    echo "<p>Registrations table columns:</p>";
    echo "<ul>";
    foreach ($columns as $column) {
        echo "<li>" . htmlspecialchars($column['Field']) . " (" . htmlspecialchars($column['Type']) . ")</li>";
    }
    echo "</ul>";
    
    // Check if required columns exist
    $requiredColumns = ['registration_type', 'status', 'payment_status', 'amount_paid', 'payment_method'];
    echo "<h3>Required Columns Check:</h3>";
    foreach ($requiredColumns as $column) {
        $exists = false;
        foreach ($columns as $col) {
            if ($col['Field'] === $column) {
                $exists = true;
                break;
            }
        }
        if ($exists) {
            echo "<p>✅ Column '$column' exists</p>";
        } else {
            echo "<p>❌ Column '$column' missing</p>";
        }
    }
    
} catch (Exception $e) {
    echo "<p>❌ Database error: " . $e->getMessage() . "</p>";
}

echo "<h2>Quick Actions</h2>";
echo "<p><a href='my-tournaments.php'>View My Tournaments</a></p>";
echo "<p><a href='tournaments.php'>Browse All Tournaments</a></p>";
echo "<p><a href='admin/tournaments.php'>Create Tournament (Admin)</a></p>";
echo "<p><a href='index.php'>Homepage</a></p>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Tournaments Test - Esports Hub</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; margin: 10px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        a { color: #007cba; text-decoration: none; }
        a:hover { text-decoration: underline; }
        h1, h2, h3 { color: #333; }
    </style>
</head>
<body>
</body>
</html>
