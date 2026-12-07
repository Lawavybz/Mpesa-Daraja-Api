<?php
// Include your access token file to get the access token
include 'accessToken.php';

date_default_timezone_set('Africa/Nairobi');

// Sandbox STK Push endpoint & test credentials
$processrequestUrl = 'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest';
$passkey = "bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919";
$BusinessShortCode = '174379';
$Timestamp = date('YmdHis');
$Password = base64_encode($BusinessShortCode . $passkey . $Timestamp);

// Transaction details (replace with your Safaricom number in 2547XXXXXXXX format)
$PartyA = '254740790360';
$PartyB = $BusinessShortCode;
$AccountReference = 'DarajaTest';
$TransactionDesc = 'STK Push Test';
$Amount = 1; // 1 KES for testing
$CallBackURL = 'https://interactive-ownership-comply-ascii.trycloudflare.com/callback.php';

$stkpushheader = [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $access_token
];

$curl_post_data = [
    'BusinessShortCode' => $BusinessShortCode,
    'Password' => $Password,
    'Timestamp' => $Timestamp,
    'TransactionType' => 'CustomerPayBillOnline',
    'Amount' => $Amount,
    'PartyA' => $PartyA,
    'PartyB' => $PartyB,
    'PhoneNumber' => $PartyA,
    'CallBackURL' => $CallBackURL,
    'AccountReference' => $AccountReference,
    'TransactionDesc' => $TransactionDesc
];

$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $processrequestUrl);
curl_setopt($curl, CURLOPT_HTTPHEADER, $stkpushheader);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($curl_post_data));

echo $curl_response = curl_exec($curl);
curl_close($curl);

// Decode response and output CheckoutRequestID when accepted
$data = json_decode($curl_response);
$CheckoutRequestID = $data->CheckoutRequestID;
$ResponseCode = $data->ResponseCode;

if ($ResponseCode == "0") {
    echo "The CheckoutRequestID for this transaction is:" .$CheckoutRequestID;
} else {
    echo "Error initiating STK Push: " . $data->ResponseDescription;
}
?>