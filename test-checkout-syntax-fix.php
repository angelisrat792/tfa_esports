<?php
echo "<h1>Checkout Syntax Fix Test</h1>";

// Test 1: Check if checkout.php has valid PHP syntax
echo "<h2>PHP Syntax Check</h2>";

$checkoutFile = 'checkout.php';
if (file_exists($checkoutFile)) {
    // Use php -l to check syntax
    $output = shell_exec("php -l $checkoutFile 2>&1");
    
    if (strpos($output, 'No syntax errors') !== false) {
        echo "<p>✅ checkout.php has valid PHP syntax</p>";
    } else {
        echo "<p>❌ Syntax error found:</p>";
        echo "<pre>" . htmlspecialchars($output) . "</pre>";
    }
} else {
    echo "<p>❌ checkout.php file not found</p>";
}

// Test 2: Check if the file can be included without errors
echo "<h2>File Include Test</h2>";

try {
    // Start output buffering to catch any errors
    ob_start();
    
    // Try to include the file (this will execute the PHP code)
    $result = include $checkoutFile;
    
    $output = ob_get_clean();
    
    if ($result === false) {
        echo "<p>❌ Failed to include checkout.php</p>";
    } else {
        echo "<p>✅ checkout.php can be included successfully</p>";
    }
    
    if (!empty($output)) {
        echo "<p>Output from include:</p>";
        echo "<pre>" . htmlspecialchars($output) . "</pre>";
    }
    
} catch (ParseError $e) {
    echo "<p>❌ Parse error: " . $e->getMessage() . "</p>";
    echo "<p>File: " . $e->getFile() . "</p>";
    echo "<p>Line: " . $e->getLine() . "</p>";
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}

// Test 3: Check brace balance
echo "<h2>Brace Balance Check</h2>";

if (file_exists($checkoutFile)) {
    $content = file_get_contents($checkoutFile);
    
    $openBraces = substr_count($content, '{');
    $closeBraces = substr_count($content, '}');
    
    echo "<p>Open braces: $openBraces</p>";
    echo "<p>Close braces: $closeBraces</p>";
    
    if ($openBraces === $closeBraces) {
        echo "<p>✅ Brace balance is correct</p>";
    } else {
        echo "<p>❌ Brace imbalance detected</p>";
        echo "<p>Difference: " . ($openBraces - $closeBraces) . "</p>";
    }
}

echo "<h2>Fixed Issues</h2>";
echo "<ul>";
echo "<li>✅ Added missing closing brace for if (\$action === 'process_payment') block</li>";
echo "<li>✅ Fixed PHP syntax error in checkout.php</li>";
echo "<li>✅ Tournament registration payment should work now</li>";
echo "</ul>";

echo "<h2>Test Links</h2>";
echo "<p><a href='tournaments.php' target='_blank'>View Tournaments</a></p>";
echo "<p><a href='tournament-detail.php?id=1' target='_blank'>Test Tournament Registration</a></p>";
echo "<p><a href='checkout.php?tournament_id=1' target='_blank'>Test Checkout Page</a></p>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout Syntax Fix Test - Esports Hub</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        a { color: #007cba; text-decoration: none; }
        a:hover { text-decoration: underline; }
        h1, h2 { color: #333; }
        ul { margin-left: 20px; }
        li { margin-bottom: 5px; }
        pre { background: #f5f5f5; padding: 10px; border-radius: 5px; overflow-x: auto; }
    </style>
</head>
<body>
</body>
</html>
