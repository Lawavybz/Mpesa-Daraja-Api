<?php
include 'accessToken.php';
include 'securitycridential.php';

$TaxRemittanceUrl = 'https://sandbox.safaricom.co.ke/mpesa/b2b/v1/remittax';
$CommandID = 'PayTaxToKRA';
$BusinessShortCode = "600995";
$KRA_SHORT_CODE ='600000';
$KRA_PIN ='353353';
$Amount = '1';
$request_data = array(
    'Initiator' => 'testapi',
    'SecurityCredential' => $SecurityCredential,
    'CommandID' => $CommandID,
    'SenderIdentifierType' => '4',
    'RecieverIdentifierType' => '4',
    'Amount' => $Amount,
    'PartyA' => $BusinessShortCode,
    'PartyB' => $KRA_SHORT_CODE,
    'AccountReference' => $KRA_PIN,
    'Remarks' => "OK",
    'QueueTimeOutURL' => 'https://your-live-tunnel.trycloudflare.com/Mpesa-Daraja-Api/QueueTimeOutURL.php',
    'ResultURL' => 'https://your-live-tunnel.trycloudflare.com/Mpesa-Daraja-Api/ResultURL.php',
);

$data_string = json_encode($request_data);
$headers = array(
    'Content-Type: application/json',
    'Authorization:Bearer ' . $access_token
);

$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $TaxRemittanceUrl);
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