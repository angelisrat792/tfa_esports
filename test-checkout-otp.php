<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

echo "<h1>Checkout OTP Test</h1>";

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

// Test 3: Test OTP generation
require_once 'includes/payment-simulator.php';
$paymentSimulator = new PaymentSimulator($pdo);

$otp = $paymentSimulator->generateOTP();
echo "<p>✅ OTP generated: " . $otp . "</p>";

// Test 4: Test OTP sending
$result = $paymentSimulator->sendOTP('+1234567890', 'test@example.com', $otp);
if ($result['success']) {
    echo "<p>✅ OTP sending simulation works</p>";
} else {
    echo "<p>❌ OTP sending failed: " . $result['message'] . "</p>";
}

// Test 5: Test OTP verification
$sessionKey = 'otp_test_' . $_SESSION['user_id'];
$_SESSION[$sessionKey] = $otp;

$verifyResult = $paymentSimulator->verifyOTP($otp, 'test', $_SESSION['user_id']);
if ($verifyResult['success']) {
    echo "<p>✅ OTP verification works</p>";
} else {
    echo "<p>❌ OTP verification failed: " . $verifyResult['message'] . "</p>";
}

echo "<h2>Test Links</h2>";
echo "<p><a href='checkout.php?tournament_id=" . $tournament['id'] . "'>Test Checkout Page</a></p>";
echo "<p><a href='test-otp-ajax.php'>Test OTP AJAX</a></p>";
echo "<p><a href='tournaments.php'>Browse Tournaments</a></p>";

echo "<h2>Instructions</h2>";
echo "<ol>";
echo "<li>Click 'Test Checkout Page' to test the actual checkout flow</li>";
echo "<li>Select a payment method that requires OTP (bKash, Nagad)</li>";
echo "<li>Enter phone/email and click 'Send OTP'</li>";
echo "<li>Check browser console for the OTP (for testing)</li>";
echo "<li>Enter the OTP and complete payment</li>";
echo "</ol>";

echo "<h2>Expected Behavior</h2>";
echo "<ul>";
echo "<li>✅ No page reload when sending OTP</li>";
echo "<li>✅ Success message appears</li>";
echo "<li>✅ OTP input field becomes visible</li>";
echo "<li>✅ OTP verification works</li>";
echo "<li>✅ Payment completes successfully</li>";
echo "</ul>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout OTP Test - Esports Hub</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        a { color: #007cba; text-decoration: none; }
        a:hover { text-decoration: underline; }
        h1, h2 { color: #333; }
        ol, ul { margin-left: 20px; }
        li { margin-bottom: 5px; }
    </style>
</head>
<body>
</body>
</html>
