<?php
echo "<h1>Check PHP Files for Missing Includes</h1>";

$files = [
    'index.php',
    'about.php',
    'contact.php',
    'login.php',
    'signup.php',
    'tournaments.php',
    'tournament-detail.php',
    'dashboard.php',
    'my-tournaments.php',
    'profile.php',
    'leaderboard.php',
    'admin/dashboard.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        $content = file_get_contents($file);
        $hasSession = strpos($content, 'session_start()') !== false;
        $hasDatabase = strpos($content, 'config/database.php') !== false;
        $hasFunctions = strpos($content, 'includes/functions.php') !== false;
        $hasNavbar = strpos($content, 'includes/navbar.php') !== false;
        
        echo "<h3>$file</h3>";
        echo "<ul>";
        echo "<li>session_start(): " . ($hasSession ? "✅" : "❌") . "</li>";
        echo "<li>config/database.php: " . ($hasDatabase ? "✅" : "❌") . "</li>";
        echo "<li>includes/functions.php: " . ($hasFunctions ? "✅" : "❌") . "</li>";
        echo "<li>includes/navbar.php: " . ($hasNavbar ? "✅" : "❌") . "</li>";
        echo "</ul>";
        
        if ($hasNavbar && (!$hasSession || !$hasDatabase || !$hasFunctions)) {
            echo "<p style='color: red;'>⚠️ This file includes navbar but may be missing required includes!</p>";
        }
        echo "<hr>";
    } else {
        echo "<p>$file - File not found</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Check Includes - Esports Hub</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1, h3 { color: #333; }
        ul { margin: 10px 0; }
        li { margin: 5px 0; }
        hr { margin: 20px 0; }
    </style>
</head>
<body>
    <p><a href="index.php">← Back to Homepage</a></p>
</body>
</html>
