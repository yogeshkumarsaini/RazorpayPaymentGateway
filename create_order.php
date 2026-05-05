<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

require('vendor/autoload.php');
require('config.php');

use Razorpay\Api\Api;

try {
    $api = new Api($keyId, $keySecret);

    $order = $api->order->create([
        'receipt' => 'order_' . rand(1000,9999),
        'amount' => 50000,
        'currency' => 'INR'
    ]);

    echo json_encode([
        "id" => $order['id'],
        "amount" => $order['amount']
    ]);

} catch (Exception $e) {
    echo json_encode([
        "error" => $e->getMessage()
    ]);
}