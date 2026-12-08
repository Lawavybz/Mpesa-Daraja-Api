<?php
include 'dbconnection.php';
header("Content-Type: application/json");

$stkCallbackResponse = file_get_contents('php://input');
$logFile = "Mpesastkresponse.json";
$log = fopen($logFile, "a");
fwrite($log, $stkCallbackResponse . PHP_EOL);
fclose($log);

$data = json_decode($stkCallbackResponse);

if (isset($data->Body->stkCallback)) {
    $callback = $data->Body->stkCallback;
    $MerchantRequestID = $callback->MerchantRequestID ?? '';
    $CheckoutRequestID = $callback->CheckoutRequestID ?? '';
    $ResultCode = $callback->ResultCode ?? null;
    $ResultDesc = $callback->ResultDesc ?? '';

    if ($ResultCode == 0 && isset($callback->CallbackMetadata->Item)) {
        $items = [];
        foreach ($callback->CallbackMetadata->Item as $item) {
            if (isset($item->Name)) {
                $items[$item->Name] = $item->Value ?? null;
            }
        }

        $Amount = $items['Amount'] ?? 0;
        $TransactionId = $items['MpesaReceiptNumber'] ?? '';
        $UserPhoneNumber = $items['PhoneNumber'] ?? '';

        $stmt = mysqli_prepare(
            $db,
            "INSERT INTO transactions (MerchantRequestID, CheckoutRequestID, ResultCode, Amount, MpesaReceiptNumber, PhoneNumber) VALUES (?, ?, ?, ?, ?, ?)"
        );

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                "ssidss",
                $MerchantRequestID,
                $CheckoutRequestID,
                $ResultCode,
                $Amount,
                $TransactionId,
                $UserPhoneNumber
            );
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }
}

echo json_encode([
    "ResultCode" => 0,
    "ResultDesc" => "Accepted"
]);