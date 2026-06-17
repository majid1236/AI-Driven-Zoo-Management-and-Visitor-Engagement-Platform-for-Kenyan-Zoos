<?php
// M-PESA Confirmation Callback Handler

// -----------------------------------------------------------------------------
// This script is the endpoint for Safaricom's Daraja API. 
// It MUST process the transaction and confirm the database update.
// -----------------------------------------------------------------------------

// Ensure error logging is robust for debugging silent callbacks
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/mpesa_callback_errors.log');

// Database Connection Details
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', ''); 
define('DB_NAME', 'zoomis'); // MUST be 'zoomis'

// Log file for the raw M-Pesa data received (for debugging)
$log_file = __DIR__ . '/mpesa_confirm_log.json';

// Get the raw JSON POST data from the M-Pesa API
$callback_data = file_get_contents('php://input');

// Log the raw data immediately for record keeping
file_put_contents($log_file, $callback_data . "\n", FILE_APPEND);

// Parse the JSON data
$data = json_decode($callback_data, true);

// 1. Extract essential data points
$result_code = $data['Body']['stkCallback']['ResultCode'] ?? null;
$callback_body = $data['Body']['stkCallback'] ?? [];
$checkoutRequestID = $callback_body['CheckoutRequestID'] ?? 'UNKNOWN_ID';
$result_desc = $callback_body['ResultDesc'] ?? 'N/A';


if ($result_code === 0) {
    // 2. Transaction was successful. Extract final confirmation details.

    $mpesa_receipt_number = 'N/A';
    $amount_paid = 0.00;
    $transaction_date = date('Y-m-d H:i:s'); // Default in case timestamp is missing
    
    // Extract Mpesa receipt number and amount from the CallbackMetadata Item array
    $callback_items = $callback_body['CallbackMetadata']['Item'] ?? [];
    foreach ($callback_items as $item) {
        if ($item['Name'] === 'MpesaReceiptNumber') {
            $mpesa_receipt_number = $item['Value'];
        } elseif ($item['Name'] === 'Amount') {
            $amount_paid = (float)$item['Value'];
        } elseif ($item['Name'] === 'TransactionDate') {
            // M-Pesa timestamp is in YYYYMMDDHHmmss format, convert to standard datetime
            $timestamp = $item['Value'];
            $transaction_date = date('Y-m-d H:i:s', strtotime($timestamp));
        }
    }

    // 3. DATABASE UPDATE: Find the PENDING ticket and set its status to SUCCESS
    $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

    if ($conn->connect_error) {
        error_log("FATAL ERROR: DB Connection Failed (Callback): " . $conn->connect_error);
        // Respond failure to Safaricom if DB connection fails
        echo json_encode(['ResultCode' => 1, 'ResultDesc' => 'DB Connection Failed']);
        exit;
    }

    // CRITICAL QUERY: Find the ticket using the CheckoutRequestID
    $sql = "UPDATE tickets SET 
                t_status = 'SUCCESS', 
                mpesa_receipt_number = ?, 
                total_amount = ?, 
                t_date = ? 
            WHERE mpesa_checkout_id = ?";

    $stmt = $conn->prepare($sql);
    
    // s=string (receipt), d=double (amount), s=string (date), s=string (checkoutID)
    $stmt->bind_param(
        "sdss", 
        $mpesa_receipt_number, 
        $amount_paid, 
        $transaction_date, 
        $checkoutRequestID
    );

    if ($stmt->execute()) {
        error_log("SUCCESS: Database updated for Checkout ID: " . $checkoutRequestID);
        // Successful response to Safaricom (MANDATORY)
        echo json_encode(['ResultCode' => 0, 'ResultDesc' => 'Confirmation received and database updated.']);
    } else {
        error_log("ERROR: Database update failed for Checkout ID: " . $checkoutRequestID . ". Error: " . $conn->error);
        // Respond failure to Safaricom if DB query fails
        echo json_encode(['ResultCode' => 1, 'ResultDesc' => 'Database Update Failed']);
    }

    $stmt->close();
    $conn->close();

} else {
    // 4. Transaction failed, was cancelled, or timed out.
    // Update the status to FAILED or CANCELLED based on ResultCode > 0
    
    $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
    if (!$conn->connect_error) {
        $sql = "UPDATE tickets SET t_status = 'FAILED', result_desc = ? WHERE mpesa_checkout_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $result_desc, $checkoutRequestID);
        $stmt->execute();
        $stmt->close();
        $conn->close();
    }
    
    error_log("FAILURE: M-Pesa transaction failed for Checkout ID: " . $checkoutRequestID . ". Reason: " . $result_desc);
    
    // Respond success (HTTP 200) to Safaricom, but indicate failure status in JSON
    echo json_encode(['ResultCode' => 1, 'ResultDesc' => 'Transaction failed or rejected.']);
}
?>
