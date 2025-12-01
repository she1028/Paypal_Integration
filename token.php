<?php
function generateAccessToken() {
    $client = "Client ID"; // Replace with your sandbox client ID
    $secret = "Secret";    // Replace with your sandbox secret

$ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://api-m.sandbox.paypal.com/v1/oauth2/token");
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Accept: application/json"]);
    curl_setopt($ch, CURLOPT_USERPWD, $client . ":" . $secret);
    curl_setopt($ch, CURLOPT_POSTFIELDS, "grant_type=client_credentials");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        echo "cURL error: " . curl_error($ch);
        exit;
    }
    curl_close($ch);

    $data = json_decode($response, true);

    if (!isset($data['access_token'])) {
        echo "Error getting access token: ";
        print_r($data);
        exit;
    }

    return $data["access_token"];
}
?>