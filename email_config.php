<?php
// --- LEVEL 1: CRITICAL SMTP CREDENTIALS ---
// Configuration based on Gmail/Google App Password settings.

define('SMTP_HOST', 'smtp.gmail.com');    // Gmail's SMTP server
define('SMTP_USERNAME', 'osmansuleiman466@gmail.com'); // The email you used to generate the App Password
define('SMTP_PASSWORD', 'hyzp xpif qwua fxjs'); // THE 16-CHARACTER APP PASSWORD
define('SMTP_PORT', 587);                   // Standard port for STARTTLS (TLS)
define('SMTP_SECURE', 'tls');               // Use 'tls' for port 587

// --- EMAIL DEFAULTS (Used as the "From" address) ---
// This must match your SMTP_USERNAME for PHPMailer to authenticate correctly.
define('MAIL_FROM_EMAIL', 'osmansuleiman466@gmail.com');
define('MAIL_FROM_NAME', 'ZooMIS Security');

// --- BASE PATH ---
// This is essential for links within the emails (e.g., 'http://localhost/zoo/visitor/auth/...')
define('BASE_URL', 'http://localhost/zoo/');

/**
 * Gets the client's actual IP address.
 * (Essential for the security alert email)
 */
function getClientIp() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}
?>