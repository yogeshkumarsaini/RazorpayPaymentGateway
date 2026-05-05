<?php
require('vendor/autoload.php');
require('config.php');

use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

$input = json_decode(file_get_contents("php://input"), true);

$api = new Api($keyId, $keySecret);

$attributes = [
    'razorpay_order_id' => $input['razorpay_order_id'],
    'razorpay_payment_id' => $input['razorpay_payment_id'],
    'razorpay_signature' => $input['razorpay_signature']
];

try {
    $api->utility->verifyPaymentSignature($attributes);
    echo "Payment Verified Successfully";
} catch(SignatureVerificationError $e) {
    echo "Payment Verification Failed";
}