<?php
$consumerKey = "FzSIbDAZoY6y92z1TPnoteyldK5lMst4KzaOGvAQQ1WhBePI"; // Replace with your actual consumer key
$consumerSecret = "kLiIgulJrEpFde4AjO8HNI1arU0m0hEdqYvT7J0AemUylJRSu3Vu2nbxPEbVqOZR"; // Replace with your actual consumer secret

// Define API URL
$url = 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';

// Initialize cURL
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type: application/json; charset=utf8'));
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_HEADER, false);
curl_setopt($curl, CURLOPT_USERPWD, $consumerKey . ":" . $consumerSecret);

$response = curl_exec($curl);
curl_close($curl);

// Decode the response
$result = json_decode($response);
if (isset($result->access_token)) {
    $access_token = $result->access_token;
} else {
    die("Failed to get access token.");
}
?>


