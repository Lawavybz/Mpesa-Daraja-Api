<?php
include 'accessToken.php';
include 'securitycridential.php';
$TreansactionStatusUrl = 'https://sandbox.safaricom.co.ke/mpesa/transactionstatus/v1/query';
$InitiatorName = 'testapi';
$pass = "Safaricom123!!";
$TransactionID = "OEI2AK4Q16";
$BusinessShortCode = "600426";
$phone = "254708374149";
$OriginatorConversationID = '4e7d-425c-aa3e-9b62f1dcf8a23234234';
$request_data = array(
    'Initiator' => $InitiatorName,
    'SecurityCredential' => $SecurityCredential,
    'CommandID' => 'TransactionStatusQuery',
    'TransactionID' => $TransactionID,
    'OriginatorConversationID' => $OriginatorConversationID,
    'PartyA' => $BusinessShortCode,
    'IdentifierType' => '4',
    'ResultURL' => 'https://wow-vehicle-villa-ruled.trycloudflare.com/Mpesa-Daraja-Api/ResultURL.php',
    'QueueTimeOutURL' => 'https://wow-vehicle-villa-ruled.trycloudflare.com/Mpesa-Daraja-Api/QueueTimeOutURL.php',
    'Remarks' => 'OK',
    'Occasion' => 'OK',
);
$data_string = json_encode($request_data);
$headers = array(
    'Content-Type: application/json',
    'Authorization:Bearer ' . $access_token
);
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $TreansactionStatusUrl);
curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, $data_string);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($curl);
if (curl_errno($curl)) {
    echo 'Error: ' . curl_error($curl);
}
curl_close($curl);
echo $response;

