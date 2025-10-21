<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Test OTP AJAX functionality
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'test_otp') {
    // Simulate OTP generation
    $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
    $phone = $_POST['phone'] ?? '';
    $email = $_POST['email'] ?? '';
    
    // Store OTP in session
    $_SESSION['test_otp'] = $otp;
    
    // Return JSON response
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'message' => 'OTP sent successfully! Check your phone/email.',
        'otp' => $otp, // For testing
        'phone' => $phone,
        'email' => $email
    ]);
    exit;
}

// Test OTP verification
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'verify_otp') {
    $inputOtp = $_POST['otp'] ?? '';
    $storedOtp = $_SESSION['test_otp'] ?? '';
    
    header('Content-Type: application/json');
    if ($inputOtp === $storedOtp) {
        echo json_encode([
            'success' => true,
            'message' => 'OTP verified successfully!'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid OTP. Please try again.'
        ]);
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP AJAX Test - Esports Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
        <h1 class="text-2xl font-bold text-center mb-6">OTP AJAX Test</h1>
        
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                <input type="tel" id="phone" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="+1234567890">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                <input type="email" id="email" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="test@example.com">
            </div>
            
            <button id="sendOtpBtn" class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition-colors">
                <i class="fas fa-paper-plane mr-2"></i>Send OTP
            </button>
            
            <div id="otpSection" class="hidden">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Enter OTP</label>
                    <input type="text" id="otp" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="123456" maxlength="6">
                </div>
                
                <button id="verifyOtpBtn" class="w-full bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 transition-colors mt-2">
                    <i class="fas fa-check mr-2"></i>Verify OTP
                </button>
            </div>
        </div>
        
        <div id="message" class="mt-4"></div>
    </div>

    <script>
        const sendOtpBtn = document.getElementById('sendOtpBtn');
        const verifyOtpBtn = document.getElementById('verifyOtpBtn');
        const otpSection = document.getElementById('otpSection');
        const messageDiv = document.getElementById('message');
        
        function showMessage(message, type) {
            messageDiv.innerHTML = `<div class="p-3 rounded-md ${type === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">${message}</div>`;
        }
        
        sendOtpBtn.addEventListener('click', function() {
            const phone = document.getElementById('phone').value.trim();
            const email = document.getElementById('email').value.trim();
            
            if (!phone && !email) {
                showMessage('Please provide phone number or email', 'error');
                return;
            }
            
            // Disable button and show loading
            sendOtpBtn.disabled = true;
            sendOtpBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Sending...';
            
            // Send OTP via AJAX
            fetch('test-otp-ajax.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `action=test_otp&phone=${encodeURIComponent(phone)}&email=${encodeURIComponent(email)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    otpSection.classList.remove('hidden');
                    showMessage(data.message, 'success');
                    
                    // Show OTP in console for testing
                    console.log('OTP for testing:', data.otp);
                    
                    // Reset button
                    sendOtpBtn.disabled = false;
                    sendOtpBtn.innerHTML = '<i class="fas fa-paper-plane mr-2"></i>Send OTP';
                } else {
                    showMessage(data.message, 'error');
                    
                    // Reset button
                    sendOtpBtn.disabled = false;
                    sendOtpBtn.innerHTML = '<i class="fas fa-paper-plane mr-2"></i>Send OTP';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showMessage('Failed to send OTP. Please try again.', 'error');
                
                // Reset button
                sendOtpBtn.disabled = false;
                sendOtpBtn.innerHTML = '<i class="fas fa-paper-plane mr-2"></i>Send OTP';
            });
        });
        
        verifyOtpBtn.addEventListener('click', function() {
            const otp = document.getElementById('otp').value.trim();
            
            if (!otp) {
                showMessage('Please enter OTP', 'error');
                return;
            }
            
            // Disable button and show loading
            verifyOtpBtn.disabled = true;
            verifyOtpBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Verifying...';
            
            // Verify OTP via AJAX
            fetch('test-otp-ajax.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `action=verify_otp&otp=${encodeURIComponent(otp)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showMessage(data.message, 'success');
                    otpSection.classList.add('hidden');
                } else {
                    showMessage(data.message, 'error');
                }
                
                // Reset button
                verifyOtpBtn.disabled = false;
                verifyOtpBtn.innerHTML = '<i class="fas fa-check mr-2"></i>Verify OTP';
            })
            .catch(error => {
                console.error('Error:', error);
                showMessage('Failed to verify OTP. Please try again.', 'error');
                
                // Reset button
                verifyOtpBtn.disabled = false;
                verifyOtpBtn.innerHTML = '<i class="fas fa-check mr-2"></i>Verify OTP';
            });
        });
    </script>
</body>
</html>
