<?php
    require_once("../models/payment.php");

    $payment = new payment();

    // Process M-Pesa payment
    if (isset($_POST['processmpesa'])) {
        $phoneNumber = $_POST['phone_number'];
        $amount = $_POST['amount'];
        echo $payment->processMpesaPayment($phoneNumber, $amount);
    }

    // Process Visa payment
    if (isset($_POST['processvisa'])) {
        $cardNumber = $_POST['card_number'];
        $expiry = $_POST['expiry'];
        $cvv = $_POST['cvv'];
        $cardholderName = $_POST['cardholder_name'];
        $amount = $_POST['amount'];
        echo $payment->processVisaPayment($cardNumber, $expiry, $cvv, $cardholderName, $amount);
    }
?>

