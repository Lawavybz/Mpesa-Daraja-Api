<?php
header("Content-Type: application/json");

// Capture the raw JSON callback from Safaricom
$stkCallbackResponse = file_get_contents('php://input');

// Save it to a log file in the same directory
$logFile = "MpesaResponse.json";
$log = fopen($logFile, "a");
fwrite($log, $stkCallbackResponse . PHP_EOL);
fclose($log);

// Acknowledge receipt to Daraja
echo json_encode([
    "ResultCode" => 0,
    "ResultDesc" => "Accepted"
]);
?>