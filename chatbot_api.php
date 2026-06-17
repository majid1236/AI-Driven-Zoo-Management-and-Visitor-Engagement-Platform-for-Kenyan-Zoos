<?php
// chatbot_api.php - Secure backend script to fetch rules using PDO

header('Content-Type: application/json');

// 1. CORRECTED PATH: Load the database connection setup from the same 'includes' directory.
// Uses db_config.php which defines the $pdo connection object.
require_once 'db_config.php'; 

// The PDO connection object ($pdo) is now available.

try {
    // 2. Prepare and execute the query to fetch all rules from the chatbot_rules table
    $sql = "SELECT keyword_trigger, response_text FROM chatbot_rules";
    $stmt = $pdo->query($sql);

    $rules = [];
    
    // 3. Fetch all rules and structure the response for the frontend
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        // Keywords are split (by comma) and normalized (uppercase, trimmed)
        $rules[] = [
            'keywords' => array_map('trim', explode(',', strtoupper($row['keyword_trigger']))),
            'response' => $row['response_text']
        ];
    }

    // 4. Return the rules array as a JSON response
    echo json_encode($rules);

} catch (PDOException $e) {
    // 5. Handle database query errors gracefully
    http_response_code(500);
    error_log("Chatbot DB Error: " . $e->getMessage());
    echo json_encode(["error" => "Database Query Failed. Check log for details."]);
}

?>
