<?php 
session_start();
include 'accessToken.php';
date_default_timezone_set('Africa/Nairobi');

$processrequestUrl = 'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest';
$stkQueryUrl = 'https://sandbox.safaricom.co.ke/mpesa/stkpushquery/v1/query';
$callbackurl = 'https://greenlixtechnologies.co.ke/darajaapp/callback.php';
$passkey = "bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919";
$BusinessShortCode = '174379';
$Timestamp = date('YmdHis');
$Password = base64_encode($BusinessShortCode . $passkey . $Timestamp);
$ReceiverPhoneNumber = '254796092997'; // Your number
$FixedAmount = isset($_POST['amount']) ? (int)$_POST['amount'] : 50; // Default 50 if not set


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['phone_number'])) {
    $phone = preg_replace('/\D/', '', $_POST['phone_number']); // Sanitize input to allow only numbers
    
    if (!empty($phone)) {
        echo "<script>
                document.getElementById('paymentForm').style.display = 'none';
                document.getElementById('loadingPopup').style.display = 'block';
              </script>";

        sleep(5); // Simulate waiting before STK push starts

        $PartyA = $phone; // User's phone number
        $PartyB = $ReceiverPhoneNumber; // Your phone number (payee)
        $AccountReference = "Pool Table LTD";
        $TransactionDesc = "Payment to Pool Table LTD";

        $stkpushheader = [
            'Content-Type:application/json',
            'Authorization:Bearer ' . $access_token
        ];

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $processrequestUrl);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $stkpushheader);
        
        $curl_post_data = array(
            'BusinessShortCode' => $BusinessShortCode,
            'Password' => $Password,
            'Timestamp' => $Timestamp,
            'TransactionType' => 'CustomerPayBillOnline',
            'Amount' => $FixedAmount,
            'PartyA' => $PartyA,
            'PartyB' => $BusinessShortCode,
            'PhoneNumber' => $PartyA,
            'CallBackURL' => $callbackurl,
            'AccountReference' => $AccountReference,
            'TransactionDesc' => $TransactionDesc
        );

        $data_string = json_encode($curl_post_data);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data_string);
        
        $curl_response = curl_exec($curl);
        $data = json_decode($curl_response);
        $CheckoutRequestID = $data->CheckoutRequestID ?? null;
        $ResponseCode = $data->ResponseCode ?? null;

        if ($ResponseCode == "0") {
            sleep(40);
            echo "<script>
                    document.getElementById('loadingPopup').style.display = 'none';
                    alert('Do you want to pay Kshs. {$FixedAmount} to KEVNY TECHNOLOGIES Account Number 0796092997? Enter Mpesa PIN:');
                  </script>";
            verifyPayment($CheckoutRequestID, $BusinessShortCode, $Password, $Timestamp, $stkpushheader, $stkQueryUrl);
        } else {
            echo "<div id='mpesaError' style='
                position: fixed;
                top: 30%;
                left: 50%;
                transform: translate(-50%, -50%);
                background-color: #001f3f;
                color: white;
                padding: 20px;
                border: 2px solid #0074D9;
                border-radius: 10px;
                font-family: Arial, sans-serif;
                z-index: 9999;
                text-align: center;
                box-shadow: 0 0 15px black;
            '>
                <p><strong>Transaction failed!</strong></p>
                <p>Please check your M-Pesa messages and try again.</p>
                <button onclick=\"document.getElementById('mpesaError').style.display='none'\" 
                    style='margin-top: 10px; padding: 8px 16px; background-color: #0074D9; color: white; border: none; border-radius: 5px; cursor: pointer;'>
                    Close
                </button>
            </div>";
        }
    } else {
        echo "<script>alert('Invalid phone number. Please enter a valid Safaricom number.');</script>";
    }
} else {
    echo "<html><head><style>
            body {
                background-image: url('/librarydb/background.jpg');
                background-size: cover;
                font-family: 'Times New Roman', Times, serif;
                text-align: center;
                color: white;
            }
            .container {
                margin-top: 10%;
                background: rgba(0, 0, 0, 0.7);
                padding: 20px;
                border-radius: 10px;
                display: inline-block;
            }
            .loading-container {
                display: none;
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                background: rgba(0, 0, 0, 0.8);
                padding: 20px;
                border-radius: 10px;
                color: white;
                text-align: center;
            }
            .spinner {
                width: 50px;
                height: 50px;
                border: 5px solid rgba(255, 255, 255, 0.3);
                border-top: 5px solid white;
                border-radius: 50%;
                animation: spin 1s linear infinite;
            }
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
            input, button, select {
                padding: 10px;
                font-size: 16px;
            }
        </style></head><body>

        <div class='container' id='paymentForm'>
            <h2>You are about to make a payment</h2>
            <p>Enter phone number and amount below then click PAY NOW</p>
            <form action='process_payment.php' method='POST'>
                <input type='text' name='phone_number' id='phone_number' placeholder='2547XXXXXXXX' required><br><br>
                <input type='number' name='amount' placeholder='Enter Amount (e.g. 100)' required><br><br>
                <button type='submit'>PAY NOW</button>
            </form>
        </div>

        <div class='loading-container' id='loadingPopup'>
            <div class='spinner'></div>
            <p>Please wait... Kindly wait as we try to validate your transaction.</p>
            <p>This may take up to 40 sec. Ensure you have entered your PIN and confirmed the payment on your phone.</p>
        </div>

        </body></html>";
}

function verifyPayment($CheckoutRequestID, $BusinessShortCode, $Password, $Timestamp, $stkpushheader, $stkQueryUrl) {
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $stkQueryUrl);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $stkpushheader);

    $query_data = json_encode([
        'BusinessShortCode' => $BusinessShortCode,
        'Password' => $Password,
        'Timestamp' => $Timestamp,
        'CheckoutRequestID' => $CheckoutRequestID
    ]);

    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $query_data);
    
    $response = curl_exec($curl);
    $response_data = json_decode($response);
    
    if (isset($response_data->ResultCode) && $response_data->ResultCode == "0") {
        echo "<script>alert('Payment successful! Redirecting to dashboard.'); window.location.href='dashboard.php';</script>";
    } else {
        echo "<div id='mpesaError' style='
            position: fixed;
            top: 30%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #001f3f;
            color: white;
            padding: 20px;
            border: 2px solid #0074D9;
            border-radius: 10px;
            font-family: Arial, sans-serif;
            z-index: 9999;
            text-align: center;
            box-shadow: 0 0 15px black;
        '>
            <p><strong>Payment verification failed!</strong></p>
            <p>Please check your M-Pesa messages.</p>
            <button onclick=\"document.getElementById('mpesaError').style.display='none'\" 
                style='margin-top: 10px; padding: 8px 16px; background-color: #0074D9; color: white; border: none; border-radius: 5px; cursor: pointer;'>
                Close
            </button>
        </div>";
    }
}
?>
