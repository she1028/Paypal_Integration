<?php
require 'token.php';
header('Content-Type: application/json');

if (!isset($_GET['orderID'])) {
    echo json_encode(["error" => "Missing orderID"]);
    exit;
}

$orderId = $_GET['orderID'];
$token = generateAccessToken();

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api-m.sandbox.paypal.com/v2/checkout/orders/$orderId/capture");
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer $token"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
curl_close($ch);

echo $response;
?>
