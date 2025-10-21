<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/payment-simulator.php';

echo "<h1>OTP Flow Test</h1>";

// Test 1: Check if user is logged in
if (!isLoggedIn()) {
    echo "<p>❌ User not logged in. <a href='login.php'>Login first</a></p>";
    exit;
}

echo "<p>✅ User is logged in as: " . htmlspecialchars($_SESSION['user_name'] ?? 'Unknown') . " (ID: " . $_SESSION['user_id'] . ")</p>";

// Test 2: Test OTP generation and storage
$paymentSimulator = new PaymentSimulator($pdo);
$otp = $paymentSimulator->generateOTP();
echo "<p>✅ Generated OTP: $otp</p>";

// Test 3: Test session storage
$sessionKey = 'otp_visa_' . $_SESSION['user_id'];
$_SESSION[$sessionKey] = $otp;
echo "<p>✅ OTP stored in session with key: $sessionKey</p>";
echo "<p>✅ Stored OTP: " . $_SESSION[$sessionKey] . "</p>";

// Test 4: Test OTP verification
$verifyResult = $paymentSimulator->verifyOTP($otp, $_SESSION[$sessionKey]);
echo "<p>✅ OTP Verification: " . ($verifyResult ? 'PASS' : 'FAIL') . "</p>";

// Test 5: Test sendOTP function
$result = $paymentSimulator->sendOTP('+1234567890', 'test@example.com', $otp);
echo "<p>✅ Send OTP Result: " . ($result['success'] ? 'SUCCESS' : 'FAILED') . "</p>";
if ($result['success']) {
    echo "<p>✅ Message: " . $result['message'] . "</p>";
    echo "<p>✅ OTP in result: " . $result['otp'] . "</p>";
} else {
    echo "<p>❌ Error: " . $result['message'] . "</p>";
}

// Test 6: Test different payment methods
echo "<h2>Payment Method OTP Tests</h2>";
$paymentMethods = $paymentSimulator->getPaymentMethods();

foreach ($paymentMethods as $method => $details) {
    if ($details['requires_otp']) {
        echo "<h3>$method</h3>";
        
        // Generate OTP for this method
        $methodOtp = $paymentSimulator->generateOTP();
        $methodSessionKey = 'otp_' . $method . '_' . $_SESSION['user_id'];
        $_SESSION[$methodSessionKey] = $methodOtp;
        
        echo "<p>✅ Generated OTP: $methodOtp</p>";
        echo "<p>✅ Session Key: $methodSessionKey</p>";
        echo "<p>✅ Stored in session: " . $_SESSION[$methodSessionKey] . "</p>";
        
        // Test verification
        $verifyResult = $paymentSimulator->verifyOTP($methodOtp, $_SESSION[$methodSessionKey]);
        echo "<p>✅ Verification: " . ($verifyResult ? 'PASS' : 'FAIL') . "</p>";
        
        // Test sendOTP
        $phone = $details['requires_phone'] ? '+1234567890' : '';
        $email = $details['requires_email'] ? 'test@example.com' : '';
        
        $sendResult = $paymentSimulator->sendOTP($phone, $email, $methodOtp);
        echo "<p>✅ Send Result: " . ($sendResult['success'] ? 'SUCCESS' : 'FAILED') . "</p>";
        
        if (!$sendResult['success']) {
            echo "<p>❌ Error: " . $sendResult['message'] . "</p>";
        }
        
        echo "<hr>";
    }
}

// Test 7: Test AJAX simulation
echo "<h2>AJAX Simulation Test</h2>";
echo "<p>Simulating AJAX request to checkout.php...</p>";

// Simulate POST data
$_POST['action'] = 'send_otp';
$_POST['payment_method'] = 'visa';
$_POST['card_number'] = '1234 5678 9012 3456';
$_POST['expiry_date'] = '12/25';
$_POST['cvv'] = '123';
$_SERVER['HTTP_X_REQUESTED_WITH'] = 'XMLHttpRequest';

// Capture output
ob_start();
include 'checkout.php';
$output = ob_get_clean();

echo "<p>✅ AJAX Response captured</p>";
echo "<pre>" . htmlspecialchars($output) . "</pre>";

echo "<h2>Test Links</h2>";
echo "<p><a href='checkout.php?tournament_id=1'>Test Checkout</a></p>";
echo "<p><a href='debug-payment-issues.php'>Debug Payment Issues</a></p>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>OTP Flow Test - Esports Hub</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        a { color: #007cba; text-decoration: none; }
        a:hover { text-decoration: underline; }
        h1, h2, h3 { color: #333; }
        pre { background: #f5f5f5; padding: 10px; border: 1px solid #ddd; }
        hr { margin: 20px 0; }
    </style>
</head>
<body>
</body>
</html>
