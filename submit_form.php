<?php
/**
 * Guest Contact Form Handler
 * Processes contact form submissions from public/guest visitors 
 * and inserts the data into the 'contact_list' table.
 * Provides feedback via URL parameters for redirection.
 */

// Path: /zoo/frontend/public/submit_form.php -> /zoo/includes/db_config.php
// Include database configuration (Assumed to define $pdo - using PDO standard)
include_once('../../includes/db_config.php'); 

// Define the subjects array, matching the database ENUM structure
$subjects = [
    'New Booking',
    'Enquiry',
    'Sponsorship and Partnership',
    'General Question',
    'Website Issue',
    'Other'
];

// Default redirect target (attempts to redirect back to the submitting page)
$redirect_url = 'index.php';
if (isset($_SERVER['HTTP_REFERER'])) {
    $redirect_url = $_SERVER['HTTP_REFERER'];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // --- 1. Sanitize and Validate Inputs ---
    $full_name = filter_input(INPUT_POST, 'full_name', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $subject = filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_SPECIAL_CHARS);
    $user_message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_SPECIAL_CHARS);

    // Create a function to handle redirection with feedback
    $sendFeedback = function($type, $msg) use ($redirect_url) {
        $param = ($type === 'success') ? 'success' : 'error';
        $feedback = $param . "=1&msg=" . urlencode($msg);
        // Use & or ? depending on if the URL already contains query parameters
        $separator = strpos($redirect_url, '?') === false ? '?' : '&';
        header("Location: " . $redirect_url . $separator . $feedback);
        exit;
    };

    // --- 2. Combined Validation ---
    if (!$full_name || !$email || !in_array($subject, $subjects) || !trim($user_message)) {
        // Validation for required fields failed
        $sendFeedback('error', "Please fill in all required fields with valid information.");
    } 
    
    // Check if database connection is available before proceeding
    if (!isset($pdo)) {
        $sendFeedback('error', "System error: Database connection is unavailable. Check db_config.php.");
    }

    // --- 3. Database Insertion (Only runs if all previous checks passed) ---
    try {
        $sql_insert = "INSERT INTO contact_list (full_name, email, subject, message) 
                       VALUES (?, ?, ?, ?)";
        
        $stmt_insert = $pdo->prepare($sql_insert);
        
        if ($stmt_insert->execute([$full_name, $email, $subject, $user_message])) {
            // Success feedback
            $sendFeedback('success', "Thank you! Your message has been sent successfully. We will get back to you soon.");
        } else {
            // Insertion failed feedback (e.g., PDO error during execution)
            $sendFeedback('error', "We could not send your message due to a database issue. Please try again.");
        }
    } catch (PDOException $e) {
        // Catch exceptions (like syntax errors in SQL or connection failure)
        error_log("Guest Contact Form Submission Error: " . $e->getMessage());
        $sendFeedback('error', "A critical system error occurred while submitting your message.");
    }
} else {
    // Handle direct access to the script without POST data by redirecting back
    header("Location: " . $redirect_url);
    exit;
}

?>