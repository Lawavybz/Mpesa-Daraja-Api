<?php
// Include your access token script (provides $access_token)
include 'accessToken.php';

date_default_timezone_set('Africa/Nairobi');

// Sandbox STK Push Query endpoint & test credentials
$query_url = 'https://sandbox.safaricom.co.ke/mpesa/stkpushquery/v1/query';
$BusinessShortCode = '174379';
$passkey = 'bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919';
$Timestamp = date('YmdHis');

// Encrypt data to get password
$Password = base64_encode($BusinessShortCode . $passkey . $Timestamp);

// Paste a CheckoutRequestID returned by stkpush.php (e.g. ws_CO_...)
$CheckoutRequestID = 'ws_CO_071220262152537740790360';

$queryheader = [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $access_token
];

$curl_post_data = [
    'BusinessShortCode' => $BusinessShortCode,
    'Password' => $Password,
    'Timestamp' => $Timestamp,
    'CheckoutRequestID' => $CheckoutRequestID
];

$data_string = json_encode($curl_post_data);

$curl = curl_init($query_url);
curl_setopt($curl, CURLOPT_HTTPHEADER, $queryheader);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, $data_string);

echo $curl_response = curl_exec($curl);
curl_close($curl);

//$data_to = json_decode($curl_response);

//if (isset($data_to->ResultCode)) {
    //$ResultCode = $data_to->ResultCode;

    //if ($ResultCode == '1037') {
        //$message = "Timeout in completing transaction";
    //} elseif ($ResultCode == '1032') {
        //$message = "Transaction has cancelled by user";
    //} elseif ($ResultCode == '1') {
        //$message = "The balance is insufficient for the transaction";
    //} elseif ($ResultCode == '0') {
        //$message = "The transaction is successfully";
    //} else {
        //$message = $data_to->ResultDesc ?? "Transaction status code: " . $ResultCode;
    //}

    //echo $message;
//} else {
    // Print raw response if ResultCode isn't present (e.g., invalid CheckoutRequestID or still processing)
    //echo $curl_response;
//}
?>