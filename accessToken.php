<?php
// Your Safaricom Daraja app credentials
$consumerKey = "FzSIbDAZoY6y92z1TPnoteyldK5lMst4KzaOGvAQQ1WhBePI";
$consumerSecret = "kLiIgulJrEpFde4AjO8HNI1arU0m0hEdqYvT7J0AemUylJRSu3Vu2nbxPEbVqOZR";

// Safaricom Sandbox OAuth URL
$url = 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';

// Initialize cURL
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json; charset=utf8']);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_HEADER, false);
curl_setopt($curl, CURLOPT_USERPWD, $consumerKey . ":" . $consumerSecret);

// Optional: Disable SSL verification for localhost ONLY
// curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($curl);

if ($response === false) {
    die("❌ cURL Error: " . curl_error($curl));
}

curl_close($curl);

// Decode JSON response
$result = json_decode($response, true);

if (isset($result['access_token'])) {
    $access_token = $result['access_token'];
    // Optional debug: Uncomment to see token
    // echo "✅ Access Token: " . $access_token;
} else {
    // Display full error from Safaricom
    echo "❌ Failed to get access token. Response:<br>";
    echo "<pre>" . json_encode($result, JSON_PRETTY_PRINT) . "</pre>";
    exit;
}
?>
