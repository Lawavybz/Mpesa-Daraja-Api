<?php
header("Content-Type: application/json");

// Capture raw JSON callback from Safaricom
$stkCallbackResponse = file_get_contents('php://input');

// Append raw response to MpesaResponse.json
$logFile = "MpesaResponse.json";
$log = fopen($logFile, "a");
fwrite($log, $stkCallbackResponse . PHP_EOL);
fclose($log);

$data = json_decode($stkCallbackResponse);

if (isset($data->Body->stkCallback)) {
    $callback = $data->Body->stkCallback;
    $MerchantRequestID = $callback->MerchantRequestID ?? null;
    $CheckoutRequestID = $callback->CheckoutRequestID ?? null;
    $ResultCode = $callback->ResultCode ?? null;
    $ResultDesc = $callback->ResultDesc ?? null;

    $Amount = null;
    $TransactionId = null;
    $UserPhoneNumber = null;

    // CallbackMetadata is only present on successful payments (ResultCode === 0)
    if ($ResultCode === 0 && isset($callback->CallbackMetadata->Item)) {
        foreach ($callback->CallbackMetadata->Item as $item) {
            if ($item->Name === 'Amount') {
                $Amount = $item->Value;
            } elseif ($item->Name === 'MpesaReceiptNumber') {
                $TransactionId = $item->Value;
            } elseif ($item->Name === 'PhoneNumber') {
                $UserPhoneNumber = $item->Value;
            }
        }

        // TODO: Store $MerchantRequestID, $CheckoutRequestID, $Amount, $TransactionId, $UserPhoneNumber in MySQL
    }
}

// Acknowledge receipt to Daraja
echo json_encode([
    "ResultCode" => 0,
    "ResultDesc" => "Accepted"
]);
?>