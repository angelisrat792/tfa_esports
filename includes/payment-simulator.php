<?php
/**
 * Fake Payment Simulator
 * Simulates various payment methods for testing purposes
 */

class PaymentSimulator {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Generate fake OTP
     */
    public function generateOTP($length = 6) {
        return str_pad(rand(0, pow(10, $length) - 1), $length, '0', STR_PAD_LEFT);
    }
    
    /**
     * Simulate OTP sending
     */
    public function sendOTP($phone, $email, $otp) {
        // In real implementation, this would send SMS/Email
        // For simulation, we'll just return success
        return [
            'success' => true,
            'message' => 'OTP sent successfully',
            'otp' => $otp, // Only for testing - remove in production
            'expires_at' => date('Y-m-d H:i:s', strtotime('+5 minutes'))
        ];
    }
    
    /**
     * Verify OTP
     */
    public function verifyOTP($enteredOTP, $correctOTP) {
        return $enteredOTP === $correctOTP;
    }
    
    /**
     * Generate fake card number
     */
    public function generateCardNumber($type = 'visa') {
        $prefixes = [
            'visa' => ['4'],
            'mastercard' => ['51', '52', '53', '54', '55'],
            'amex' => ['34', '37']
        ];
        
        $prefix = $prefixes[$type][array_rand($prefixes[$type])];
        $number = $prefix;
        
        // Generate remaining digits
        for ($i = 0; $i < (16 - strlen($prefix) - 1); $i++) {
            $number .= rand(0, 9);
        }
        
        // Add check digit (simplified Luhn algorithm)
        $number .= $this->calculateCheckDigit($number);
        
        return $number;
    }
    
    /**
     * Calculate check digit for card number
     */
    private function calculateCheckDigit($number) {
        $sum = 0;
        $alternate = false;
        
        for ($i = strlen($number) - 1; $i >= 0; $i--) {
            $digit = intval($number[$i]);
            
            if ($alternate) {
                $digit *= 2;
                if ($digit > 9) {
                    $digit = ($digit % 10) + 1;
                }
            }
            
            $sum += $digit;
            $alternate = !$alternate;
        }
        
        return (10 - ($sum % 10)) % 10;
    }
    
    /**
     * Generate fake mobile number
     */
    public function generateMobileNumber($country = 'BD') {
        $prefixes = [
            'BD' => ['017', '018', '019', '015', '016', '013', '014'],
            'US' => ['+1'],
            'UK' => ['+44']
        ];
        
        $prefix = $prefixes[$country][array_rand($prefixes[$country])];
        $number = $prefix;
        
        for ($i = 0; $i < 8; $i++) {
            $number .= rand(0, 9);
        }
        
        return $number;
    }
    
    /**
     * Process payment
     */
    public function processPayment($paymentData) {
        $method = $paymentData['method'];
        $amount = $paymentData['amount'];
        $currency = $paymentData['currency'] ?? 'USD';
        
        // Simulate processing delay
        usleep(rand(500000, 2000000)); // 0.5-2 seconds
        
        // Simulate success/failure (90% success rate)
        $success = rand(1, 100) <= 90;
        
        if (!$success) {
            return [
                'success' => false,
                'message' => 'Payment failed. Please try again.',
                'error_code' => 'PAYMENT_FAILED',
                'transaction_id' => null
            ];
        }
        
        // Generate transaction ID
        $transactionId = $this->generateTransactionId($method);
        
        // Generate payment details based on method
        $paymentDetails = $this->generatePaymentDetails($method, $amount, $currency);
        
        return [
            'success' => true,
            'message' => 'Payment processed successfully',
            'transaction_id' => $transactionId,
            'payment_method' => $method,
            'amount' => $amount,
            'currency' => $currency,
            'details' => $paymentDetails,
            'processed_at' => date('Y-m-d H:i:s')
        ];
    }
    
    /**
     * Generate transaction ID
     */
    private function generateTransactionId($method) {
        $prefixes = [
            'paypal' => 'PP',
            'visa' => 'VS',
            'mastercard' => 'MC',
            'bkash' => 'BK',
            'nagad' => 'NG'
        ];
        
        $prefix = $prefixes[$method] ?? 'TX';
        $timestamp = time();
        $random = rand(1000, 9999);
        
        return $prefix . $timestamp . $random;
    }
    
    /**
     * Generate payment details based on method
     */
    private function generatePaymentDetails($method, $amount, $currency) {
        switch ($method) {
            case 'paypal':
                return [
                    'email' => 'user@example.com',
                    'payer_id' => 'PAYER' . rand(100000, 999999),
                    'payment_id' => 'PAY-' . rand(100000000, 999999999)
                ];
                
            case 'visa':
            case 'mastercard':
                return [
                    'card_number' => $this->maskCardNumber($this->generateCardNumber($method)),
                    'card_holder' => 'John Doe',
                    'expiry_month' => rand(1, 12),
                    'expiry_year' => date('Y') + rand(1, 5),
                    'cvv' => rand(100, 999)
                ];
                
            case 'bkash':
                return [
                    'phone' => $this->generateMobileNumber('BD'),
                    'transaction_id' => 'BK' . rand(100000000, 999999999),
                    'reference' => 'REF' . rand(100000, 999999)
                ];
                
            case 'nagad':
                return [
                    'phone' => $this->generateMobileNumber('BD'),
                    'transaction_id' => 'NG' . rand(100000000, 999999999),
                    'reference' => 'REF' . rand(100000, 999999)
                ];
                
            default:
                return [];
        }
    }
    
    /**
     * Mask card number for display
     */
    private function maskCardNumber($cardNumber) {
        return substr($cardNumber, 0, 4) . ' **** **** ' . substr($cardNumber, -4);
    }
    
    /**
     * Save payment record to database
     */
    public function savePayment($registrationId, $paymentData) {
        try {
            $stmt = $this->pdo->prepare("
                UPDATE registrations 
                SET payment_status = ?, 
                    payment_method = ?, 
                    payment_id = ?, 
                    amount_paid = ?,
                    payment_details = ?,
                    payment_date = NOW()
                WHERE id = ?
            ");
            
            $paymentDetails = json_encode($paymentData['details']);
            
            return $stmt->execute([
                'paid',
                $paymentData['payment_method'],
                $paymentData['transaction_id'],
                $paymentData['amount'],
                $paymentDetails,
                $registrationId
            ]);
        } catch (PDOException $e) {
            error_log("Payment save error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get payment methods
     */
    public function getPaymentMethods() {
        return [
            'paypal' => [
                'name' => 'PayPal',
                'icon' => 'fab fa-paypal',
                'color' => 'blue',
                'description' => 'Pay with your PayPal account',
                'requires_otp' => false,
                'requires_card' => false,
                'requires_phone' => false,
                'requires_email' => true,
                'simulation_type' => 'paypal'
            ],
            'visa' => [
                'name' => 'Visa Card',
                'icon' => 'fab fa-cc-visa',
                'color' => 'blue',
                'description' => 'Pay with Visa credit/debit card',
                'requires_otp' => true,
                'requires_card' => true,
                'requires_phone' => false,
                'requires_email' => false,
                'simulation_type' => 'card'
            ],
            'mastercard' => [
                'name' => 'Mastercard',
                'icon' => 'fab fa-cc-mastercard',
                'color' => 'red',
                'description' => 'Pay with Mastercard credit/debit card',
                'requires_otp' => true,
                'requires_card' => true,
                'requires_phone' => false,
                'requires_email' => false,
                'simulation_type' => 'card'
            ],
            'bkash' => [
                'name' => 'bKash',
                'icon' => 'fas fa-mobile-alt',
                'color' => 'pink',
                'description' => 'Pay with bKash mobile banking',
                'requires_otp' => true,
                'requires_card' => false,
                'requires_phone' => true,
                'requires_email' => false,
                'simulation_type' => 'mobile'
            ],
            'nagad' => [
                'name' => 'Nagad',
                'icon' => 'fas fa-mobile-alt',
                'color' => 'green',
                'description' => 'Pay with Nagad mobile banking',
                'requires_otp' => true,
                'requires_card' => false,
                'requires_phone' => true,
                'requires_email' => false,
                'simulation_type' => 'mobile'
            ]
        ];
    }
}
?>
