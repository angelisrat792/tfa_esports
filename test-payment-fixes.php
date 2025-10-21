<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/payment-simulator.php';

echo "<h1>Payment Fixes Test</h1>";

// Test 1: Check if user is logged in
if (!isLoggedIn()) {
    echo "<p>❌ User not logged in. <a href='login.php'>Login first</a></p>";
    exit;
}

echo "<p>✅ User is logged in as: " . htmlspecialchars($_SESSION['user_name'] ?? 'Unknown') . " (ID: " . $_SESSION['user_id'] . ")</p>";

// Test 2: Check database structure
echo "<h2>Database Structure Check</h2>";
try {
    $stmt = $pdo->query("DESCRIBE registrations");
    $columns = $stmt->fetchAll();
    
    $hasPaymentDetails = false;
    foreach ($columns as $column) {
        if ($column['Field'] === 'payment_details') {
            $hasPaymentDetails = true;
            break;
        }
    }
    
    if ($hasPaymentDetails) {
        echo "<p>✅ payment_details column exists</p>";
    } else {
        echo "<p>❌ payment_details column missing. <a href='fix-registrations-table.php'>Fix it</a></p>";
    }
    
} catch (PDOException $e) {
    echo "<p>❌ Database error: " . $e->getMessage() . "</p>";
}

// Test 3: Test OTP flow for each payment method
echo "<h2>OTP Flow Test</h2>";
$paymentSimulator = new PaymentSimulator($pdo);
$paymentMethods = $paymentSimulator->getPaymentMethods();

foreach ($paymentMethods as $method => $details) {
    echo "<h3>$method (" . $details['name'] . ")</h3>";
    
    if ($details['requires_otp']) {
        // Generate OTP
        $otp = $paymentSimulator->generateOTP();
        $sessionKey = 'otp_' . $method . '_' . $_SESSION['user_id'];
        $_SESSION[$sessionKey] = $otp;
        
        echo "<p>✅ Generated OTP: $otp</p>";
        echo "<p>✅ Stored in session: " . $_SESSION[$sessionKey] . "</p>";
        
        // Test verification
        $verifyResult = $paymentSimulator->verifyOTP($otp, $_SESSION[$sessionKey]);
        echo "<p>✅ Verification: " . ($verifyResult ? 'PASS' : 'FAIL') . "</p>";
        
        // Test sendOTP
        $phone = $details['requires_phone'] ? '+1234567890' : '';
        $email = $details['requires_email'] ? 'test@example.com' : '';
        
        $sendResult = $paymentSimulator->sendOTP($phone, $email, $otp);
        echo "<p>✅ Send OTP: " . ($sendResult['success'] ? 'SUCCESS' : 'FAILED') . "</p>";
        
        if ($sendResult['success']) {
            echo "<p>✅ Message: " . $sendResult['message'] . "</p>";
        } else {
            echo "<p>❌ Error: " . $sendResult['message'] . "</p>";
        }
    } else {
        echo "<p>ℹ️ No OTP required for this method</p>";
    }
    
    echo "<hr>";
}

// Test 4: Test payment processing
echo "<h2>Payment Processing Test</h2>";
$paymentData = [
    'method' => 'paypal',
    'amount' => 10.00,
    'currency' => 'USD'
];

$result = $paymentSimulator->processPayment($paymentData);
echo "<p>✅ Payment Processing: " . ($result['success'] ? 'SUCCESS' : 'FAILED') . "</p>";

if ($result['success']) {
    echo "<p>✅ Transaction ID: " . $result['transaction_id'] . "</p>";
    echo "<p>✅ Payment Method: " . $result['payment_method'] . "</p>";
    echo "<p>✅ Amount: $" . $result['amount'] . "</p>";
} else {
    echo "<p>❌ Error: " . $result['message'] . "</p>";
}

// Test 5: Test tournament availability
echo "<h2>Tournament Test</h2>";
$stmt = $pdo->query("SELECT id, title, entry_fee FROM tournaments WHERE entry_fee > 0 LIMIT 1");
$tournament = $stmt->fetch();

if ($tournament) {
    echo "<p>✅ Found tournament: " . htmlspecialchars($tournament['title']) . " (ID: " . $tournament['id'] . ", Fee: $" . $tournament['entry_fee'] . ")</p>";
} else {
    echo "<p>❌ No paid tournaments found. <a href='admin/tournaments.php'>Create one</a></p>";
}

echo "<h2>Test Links</h2>";
echo "<p><a href='checkout.php?tournament_id=" . ($tournament['id'] ?? 1) . "'>Test Checkout</a></p>";
echo "<p><a href='test-otp-flow.php'>Test OTP Flow</a></p>";
echo "<p><a href='debug-payment-issues.php'>Debug Payment Issues</a></p>";
echo "<p><a href='fix-registrations-table.php'>Fix Database</a></p>";

echo "<h2>Expected Results</h2>";
echo "<ul>";
echo "<li>✅ PayPal: Direct payment (no OTP)</li>";
echo "<li>✅ Visa/Mastercard: Card details + OTP</li>";
echo "<li>✅ bKash/Nagad: Phone + OTP</li>";
echo "<li>✅ All payments: Successful registration</li>";
echo "</ul>";

echo "<h2>If Issues Persist</h2>";
echo "<ol>";
echo "<li>Run <a href='fix-registrations-table.php'>fix-registrations-table.php</a> to add missing column</li>";
echo "<li>Check browser console for JavaScript errors</li>";
echo "<li>Check server error logs</li>";
echo "<li>Verify database connection and permissions</li>";
echo "</ol>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Fixes Test - Esports Hub</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        a { color: #007cba; text-decoration: none; }
        a:hover { text-decoration: underline; }
        h1, h2, h3 { color: #333; }
        ul, ol { margin-left: 20px; }
        li { margin-bottom: 5px; }
        hr { margin: 20px 0; }
    </style>
</head>
<body>
</body>
</html>
