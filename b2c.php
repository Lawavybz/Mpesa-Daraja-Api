<?php
include 'accessToken.php';
//include 'securitycridential.php';
$b2c_url = 'https://sandbox.safaricom.co.ke/mpesa/b2c/v1/paymentrequest';
$InitiatorName = 'testapi';
$pass = "Safaricom123!!";
$BusinessShortCode = "600997";
$phone = "254708374149";
$amountsend = '1';
$SecurityCredential = "hnDhQBOdTI2IiTf0P+8vR8kg5MO/2e551ftfrQZtxq0ni6+geEq6Lb7hTZtMyaaFTU0wNWPqZBCqJhPvokCKP+YsrGx/An5wUiIh4YsucAhRGedI52Hbjy6Hsa/rRZnAMSVOKs4WkohylGikOMkcSvJhpzTjhqkn4XdSHDXEE5FDwGv3+26P8pX8BbOjQKTxQoypGjgJ/jbqQ8aEs3GmqesgJwAy0GEVVjlMaWL4CzbhxPnOgWE5kzYep+/3Dt1/sI5sRgutWtpc9A2Q5sidAEZx0hv+svQliAFVXx9udoxTJTUMSO5OJUWs+PW/ai5+xcj0k3r+uTKWtexCMr3Vkw==";
$CommandID = 'SalaryPayment'; // SalaryPayment, BusinessPayment, PromotionPayment
$Amount = $amountsend;
$PartyA = $BusinessShortCode;
$PartyB = $phone;
$Remarks = 'Umeskia Withdrawal';

//The public endpoint Safaricom POSTs to if the request sits in Daraja's processing queue too long and times out before being processed
$QueueTimeOutURL = 'https://1c95-105-161-14-223.ngrok-free.app/MPEsa-Daraja-Api/b2cCallbackurl.php';

//The public endpoint Safaricom POSTs to once the B2C transfer finishes processing
$ResultURL = 'https://1c95-105-161-14-223.ngrok-free.app/MPEsa-Daraja-Api/dataMaxcallbackurl.php';
$Occasion = 'Online Payment';
/* Main B2C Request to the API */
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $b2c_url);
curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type:application/json', 'Authorization:Bearer ' . $access_token]);
$curl_post_data = array(
    'InitiatorName' => $InitiatorName,
    'SecurityCredential' => $SecurityCredential,
    'CommandID' => $CommandID,
    'Amount' => $Amount,
    'PartyA' => $PartyA,
    'PartyB' => $PartyB,
    'Remarks' => $Remarks,
    'QueueTimeOutURL' => $QueueTimeOutURL,
    'ResultURL' => $ResultURL,
    'Occasion' => $Occasion
);
$data_string = json_encode($curl_post_data);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, $data_string);
$curl_response = curl_exec($curl);
echo $curl_response;
