<?php
// Ensure this script is accessed only by the form submission
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    die("Method Not Allowed.");
}

session_start();
// Load configuration
require_once 'config.php';
require_once 'db_connect.php'; // Ensure this file establishes $db_connection

// --- 1. Get Payment Data from Session and POST ---
$ticket_id = $_SESSION['ticket_id'] ?? null;
$phone_number = $_POST['phone_number'] ?? null;

if (!$ticket_id || !$phone_number) {
    http_response_code(400);
    die("Missing ticket ID or phone number.");
}

// Fetch the amount from the database based on ticket_id
$sql_amount = "SELECT total_amount FROM tickets WHERE id = ?";
$stmt_amount = $db_connection->prepare($sql_amount);
$stmt_amount->bind_param("i", $ticket_id);
$stmt_amount->execute();
$result_amount = $stmt_amount->get_result();

if ($result_amount->num_rows === 0) {
    http_response_code(404);
    die("Ticket not found in database.");
}

$ticket_data = $result_amount->fetch_assoc();
$amount = $ticket_data['total_amount'];

// Clean up phone number: remove '+' and ensure it starts with 254
$phone_number = preg_replace('/[^0-9]/', '', $phone_number);
if (substr($phone_number, 0, 3) !== '254') {
    if (substr($phone_number, 0, 1) === '0') {
        $phone_number = '254' . substr($phone_number, 1);
    } else {
        // Assume missing country code and prepend 254
        $phone_number = '254' . $phone_number;
    }
}

// --- 2. M-PESA STK Push Initialization ---

$access_token = getAccessToken($consumerKey, $consumerSecret, $apiURL);

$stk_push_url = $apiURL . '/mpesa/stkpush/v1/processrequest';
$timestamp = date('YmdHis');
$password = base64_encode($businessShortCode . $passKey . $timestamp);

$stk_payload = [
    'BusinessShortCode' => $businessShortCode,
    'Password' => $password,
    'Timestamp' => $timestamp,
    'TransactionType' => 'CustomerBuyGoodsOnline', // Correct type for B2C
    'Amount' => $amount,
    'PartyA' => $phone_number,
    'PartyB' => $businessShortCode,
    'PhoneNumber' => $phone_number,
    'CallBackURL' => $callbackURL,
    'AccountReference' => 'ZooTicket_' . $ticket_id,
    'TransactionDesc' => 'Zoo Ticket Purchase for ID: ' . $ticket_id
];

$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $stk_push_url);
curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type:application/json', 'Authorization:Bearer ' . $access_token]);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($stk_payload));

$response = curl_exec($curl);
$http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
curl_close($curl);

$response_data = json_decode($response);

// Log the STK Push Response
error_log("[php:notice] STK Push Response (HTTP $http_code): " . $response, 0);

// --- 3. Process STK Push Response ---

if ($http_code == 200 && isset($response_data->ResponseCode) && $response_data->ResponseCode == "0") {
    // SUCCESSFUL STK INITIATION
    $checkout_request_id = $response_data->CheckoutRequestID;

    // --- CRITICAL STEP: Store CheckoutRequestID in Database ---
    $sql_update = "UPDATE tickets SET mpesa_checkout_id = ?, payment_status = 'Pending' WHERE id = ?";
    $stmt_update = $db_connection->prepare($sql_update);
    $stmt_update->bind_param("si", $checkout_request_id, $ticket_id);

    if ($stmt_update->execute()) {
        error_log("[STK-DB-DEBUG] SUCCESS: Checkout ID stored: $checkout_request_id for Ticket ID: $ticket_id", 0);
        
        // --- MODIFIED: Show success message directly instead of redirecting to confirm ticket ID ---
        http_response_code(200);
        die("
            <div style='background: #eef; border: 1px solid #00f; padding: 20px; font-family: sans-serif; text-align: center; max-width: 600px; margin: 50px auto; border-radius: 8px;'>
                <h2>✅ STK Push Request Sent & Database Updated!</h2>
                <p>The M-Pesa prompt has been sent to your phone. The system is now waiting for the final payment confirmation.</p>
                <div style='background: #f0f8ff; padding: 15px; border-radius: 5px; margin: 15px 0;'>
                    <strong>Ticket ID Processed:</strong> <span style='color: #d9534f; font-weight: bold; font-size: 1.5em;'>$ticket_id</span><br>
                    <strong>Checkout Request ID:</strong> <code style='display: block; background: #fff; padding: 5px; border: 1px solid #ccc; margin-top: 5px; border-radius: 3px;'>$checkout_request_id</code>
                </div>
                <p><strong>ACTION REQUIRED:</strong> Please check your database for **Ticket ID $ticket_id** (you may need to scroll or go to the next page) and confirm the <strong>mpesa_checkout_id</strong> column is now filled.</p>
                <a href='../../visitor/book_tickets.php' style='display: inline-block; margin-top: 15px; padding: 10px 20px; background: #5cb85c; color: white; text-decoration: none; border-radius: 5px;'>Return to Booking Page</a>
            </div>
        ");
        // The die() covers the exit
    } else {
        $db_error = $db_connection->error;
        error_log("[STK-DB-DEBUG] DB UPDATE ERROR: Ticket ID: $ticket_id. MySQL Error: " . $db_error, 0);

        // Display the specific MySQL error if it somehow failed despite the previous success report.
        http_response_code(500);
        die("
            <div style='background: #fee; border: 1px solid #f00; padding: 20px; font-family: sans-serif;'>
                <h2>CRITICAL DEBUG ERROR: Database Update Failed!</h2>
                <p>The system reported a failure to save the transaction ID. This is the root of the problem.</p>
                <strong>Ticket ID:</strong> $ticket_id<br>
                <strong>MYSQL ERROR MESSAGE:</strong><br>
                <code style='display: block; background: #fff; padding: 10px; border: 1px solid #ccc; white-space: pre-wrap;'>$db_error</code>
                <p>Please copy this exact MySQL Error Message and share it with me.</p>
            </div>
        ");
    }

} else {
    // Failed STK initiation (e.g., invalid phone number, insufficient funds, configuration error)
    $error_message = $response_data->CustomerMessage ?? $response_data->ResponseDescription ?? 'Unknown M-Pesa error.';
    error_log("[php:error] STK Initiation Failed for Ticket $ticket_id: " . $error_message, 0);
    
    // Redirect back with an error status
    header("Location: ../../visitor/book_tickets.php?status=stk_fail&message=" . urlencode($error_message));
    exit;
}

// Helper function to get the access token
function getAccessToken($consumerKey, $consumerSecret, $apiURL) {
    $auth_url = $apiURL . '/oauth/v1/generate?grant_type=client_credentials';
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $auth_url);
    $credentials = base64_encode($consumerKey . ':' . $consumerSecret);
    curl_setopt($curl, CURLOPT_HTTPHEADER, ['Authorization: Basic ' . $credentials]);
    curl_setopt($curl, CURLOPT_HEADER, false);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    $curl_response = curl_exec($curl);
    curl_close($curl);
    $result = json_decode($curl_response);
    return $result->access_token ?? null;
}
?>
