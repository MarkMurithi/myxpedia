<?php
    require_once("db.php");

    class payment extends db {

        function processMpesaPayment($phoneNumber, $amount) {
            // Simulated M-Pesa payment processing
        
            
            // Validate phone number
            $phoneNumber = preg_replace('/[^0-9]/', '', $phoneNumber);
            if (strlen($phoneNumber) < 10) {
                return json_encode([
                    'status' => 'error',
                    'message' => 'Invalid phone number'
                ]);
            }

            // Generate a simulated M-Pesa transaction code
            $transactionCode = 'MP' . date('Ymd') . strtoupper(substr(md5(uniqid()), 0, 8));

            return json_encode([
                'status' => 'success',
                'message' => 'M-Pesa payment successful',
                'transaction_code' => $transactionCode,
                'phone_number' => $phoneNumber
            ]);
        }

        function processVisaPayment($cardNumber, $expiry, $cvv, $cardholderName, $amount) {
            // Simulated Visa/Mastercard payment processing
            
            // Get last 4 digits of card
            $lastFour = substr(preg_replace('/[^0-9]/', '', $cardNumber), -4);
            
            // Generate a simulated transaction code
            $transactionCode = 'VI' . date('Ymd') . strtoupper(substr(md5(uniqid()), 0, 8));

            return json_encode([
                'status' => 'success',
                'message' => 'Card payment successful',
                'transaction_code' => $transactionCode,
                'card_last_four' => $lastFour
            ]);
        }
    }
?>

