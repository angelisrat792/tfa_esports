<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

echo "<h1>OTP Popup Test</h1>";

// Test 1: Check if user is logged in
if (!isLoggedIn()) {
    echo "<p>❌ User not logged in. <a href='login.php'>Login first</a></p>";
    exit;
}

echo "<p>✅ User is logged in as: " . htmlspecialchars($_SESSION['user_name'] ?? 'Unknown') . "</p>";

// Test 2: Check if there are tournaments to test with
$stmt = $pdo->query("SELECT id, title, entry_fee FROM tournaments WHERE entry_fee > 0 LIMIT 1");
$tournament = $stmt->fetch();

if (!$tournament) {
    echo "<p>❌ No paid tournaments found. <a href='admin/tournaments.php'>Create a tournament</a> first</p>";
    exit;
}

echo "<p>✅ Found tournament: " . htmlspecialchars($tournament['title']) . " (Entry Fee: $" . $tournament['entry_fee'] . ")</p>";

echo "<h2>OTP Popup Features</h2>";
echo "<ul>";
echo "<li>✅ <strong>OTP Popup:</strong> Shows OTP in alert popup when sending OTP</li>";
echo "<li>✅ <strong>Payment Simulation:</strong> Shows simulation message before payment</li>";
echo "<li>✅ <strong>Success Message:</strong> Shows simulation notice on success page</li>";
echo "</ul>";

echo "<h2>Test the OTP Popup</h2>";
echo "<p><a href='checkout.php?tournament_id=" . $tournament['id'] . "' target='_blank'>Open Checkout Page</a></p>";

echo "<h2>Testing Steps</h2>";
echo "<ol>";
echo "<li>Click the checkout link above</li>";
echo "<li>Select a payment method that requires OTP (Visa, Mastercard, bKash, Nagad)</li>";
echo "<li>Enter the required details (card info or phone number)</li>";
echo "<li>Click 'Send OTP'</li>";
echo "<li><strong>Look for the popup:</strong> 'OTP for testing: 123456'</li>";
echo "<li>Enter the OTP from the popup</li>";
echo "<li>Click 'Pay' to see the payment simulation message</li>";
echo "<li>Complete the payment to see the success page with simulation notice</li>";
echo "</ol>";

echo "<h2>Expected Popup Messages</h2>";
echo "<div style='background: #f0f0f0; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<h3>1. OTP Popup (when sending OTP):</h3>";
echo "<pre>OTP for testing: 123456

This is a dummy payment simulation.</pre>";
echo "</div>";

echo "<div style='background: #f0f0f0; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<h3>2. Payment Simulation Popup (when clicking Pay):</h3>";
echo "<pre>Processing [Payment Method] payment...

This is a dummy payment simulation for testing purposes.</pre>";
echo "</div>";

echo "<h2>Payment Methods with OTP</h2>";
echo "<ul>";
echo "<li><strong>Visa Card:</strong> Card number + Expiry + CVV → OTP popup</li>";
echo "<li><strong>Mastercard:</strong> Card number + Expiry + CVV → OTP popup</li>";
echo "<li><strong>bKash:</strong> Phone number → OTP popup</li>";
echo "<li><strong>Nagad:</strong> Phone number → OTP popup</li>";
echo "<li><strong>PayPal:</strong> Email only → No OTP (direct simulation)</li>";
echo "</ul>";

echo "<h2>Test Links</h2>";
echo "<p><a href='checkout.php?tournament_id=" . $tournament['id'] . "'>Test Checkout with OTP Popup</a></p>";
echo "<p><a href='test-payment-fixes.php'>Payment Fixes Test</a></p>";
echo "<p><a href='tournaments.php'>Browse Tournaments</a></p>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>OTP Popup Test - Esports Hub</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        a { color: #007cba; text-decoration: none; }
        a:hover { text-decoration: underline; }
        h1, h2, h3 { color: #333; }
        ol, ul { margin-left: 20px; }
        li { margin-bottom: 5px; }
        pre { background: #e8e8e8; padding: 10px; border-radius: 3px; }
    </style>
</head>
<body>
</body>
</html>
