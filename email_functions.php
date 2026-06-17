<?php
// Ensure this file is included ONLY ONCE.

// --- CRITICAL FIX: MANUAL PHPMailer REQUIREMENT ---
// These paths load the necessary core classes from your PHPMailer-master folder.
require_once __DIR__ . '/PHPMailer-master/src/Exception.php';
require_once __DIR__ . '/PHPMailer-master/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer-master/src/SMTP.php';
// ----------------------------------------------------

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include the configuration file for SMTP settings
require_once __DIR__ . '/email_config.php'; 

/**
 * Core function to send an email using PHPMailer.
 */
function sendCoreEmail($recipientEmail, $recipientName, $subject, $body) {
    try {
        // The PHPMailer class is now available due to the fix above.
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_SECURE;
        $mail->Port       = SMTP_PORT;

        $mail->setFrom(MAIL_FROM_EMAIL, MAIL_FROM_NAME);
        $mail->addAddress($recipientEmail, $recipientName);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email Error to {$recipientEmail}: " . $e->getMessage());
        return false;
    }
}

/**
 * Generates the HTML body for the 6-digit OTP reset email. (Matching your screenshot)
 */
function generateResetEmailBody($username, $verificationCode) {
    // BASE_URL is defined in email_config.php
    $resetPageLink = BASE_URL . "visitor/auth/reset_password.php"; 
    
    return "
        <div style='font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px;'>
            <h2 style='text-align: center; color: #0056b3; font-weight: 700;'>Password Reset Request</h2>
            <p>Hello " . htmlspecialchars($username) . ",</p>
            <p>This is your important security notification regarding your Zoo account password reset request. Your 6-digit verification code is below:</p>
            
            <!-- OTP Code Box (Big and Centered) -->
            <div style='background-color: #e9ecef; border: 2px solid #dc3545; border-radius: 10px; padding: 20px; text-align: center; margin: 25px auto; width: fit-content; max-width: 250px;'>
                <p style='font-size: 2.5em; font-weight: bold; color: #dc3545; margin: 0; padding: 0; letter-spacing: 2px;'>" . htmlspecialchars($verificationCode) . "</p>
            </div>
            
            <p style='text-align: center; font-weight: bold;'>This code is valid for 15 minutes.</p>
            <p style='text-align: center;'>Please use this code along with your new password on the reset page:</p>
            
            <!-- Reset Button -->
            <div style='text-align: center; margin-top: 25px;'>
                <a href=\"" . htmlspecialchars($resetPageLink) . "\" 
                   style='display: inline-block; padding: 15px 30px; background-color: #28a745; color: #ffffff; text-decoration: none; 
                          font-weight: bold; border-radius: 10px; font-size: 1.2em; border: 1px solid #218838;'>
                    Reset Password Now
                </a>
            </div>
            
            <p style='margin-top: 30px; font-size: 0.9em; color: #666;'>If you did not request a password reset, please ignore this email.</p>
            <p style='margin-top: 20px; font-weight: bold;'>Thank you,</p>
            <p style='font-weight: bold;'>The ZooMIS Security Team</p>
        </div>
    ";
}


/**
 * Sends a security alert email when a password is changed successfully. (Matching your screenshot)
 */
function sendPasswordChangedAlert($recipientEmail, $recipientName) {
    $timestamp = date('Y-m-d H:i:s');
    $ipAddress = getClientIp(); // getClientIp() is defined in email_config.php
    $userAgent = htmlspecialchars($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown');
    
    // Attempt to determine browser (very basic detection)
    $browser = 'Unknown Browser/Device';
    if (strpos($userAgent, 'Chrome') !== false) $browser = 'Chrome';
    elseif (strpos($userAgent, 'Firefox') !== false) $browser = 'Firefox';
    elseif (strpos($userAgent, 'MSIE') !== false) $browser = 'Internet Explorer';
    elseif (strpos($userAgent, 'Edge') !== false) $browser = 'Edge';
    elseif (strpos($userAgent, 'Safari') !== false) $browser = 'Safari';

    $subject = "ZooMIS Security Alert: Your Password Was Changed";
    
    $body = "
        <div style='font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px;'>
            <h2 style='text-align: center; color: #dc3545; font-weight: 700;'>SECURITY ALERT!</h2>
            <p>Hello " . htmlspecialchars($recipientName) . ",</p>
            <p>This is an **important security notification** regarding your Zoo account with us.</p>
            <p style='font-weight: bold;'>Your password was successfully reset on " . htmlspecialchars($timestamp) . " EAT.</p>
            
            <p>Details of the access:</p>
            <ul style='list-style-type: none; padding-left: 0;'>
                <li style='margin-bottom: 5px;'><strong>Time & Date:</strong> " . htmlspecialchars($timestamp) . " EAT</li>
                <li style='margin-bottom: 5px;'><strong>IP Address:</strong> " . htmlspecialchars($ipAddress) . " (Server Location: XAMPP)</li>
                <li style='margin-bottom: 5px;'><strong>Browser/Device:</strong> " . htmlspecialchars($browser) . "</li>
            </ul>
            
            <p style='margin-top: 20px; font-weight: bold; color: #dc3545;'>
                If you did NOT authorize this change, please contact our administrator immediately!
            </p>
            <p style='margin-top: 20px;'>Best regards,</p>
            <p>The ZooMIS Security Team</p>
        </div>
    ";
    
    return sendCoreEmail($recipientEmail, $recipientName, $subject, $body);
}

// Exported wrapper function for the reset email
function sendPasswordResetNotification($recipientEmail, $recipientName, $verificationCode) {
    $body = generateResetEmailBody($recipientName, $verificationCode);
    return sendCoreEmail($recipientEmail, $recipientName, "ZooMIS: Password Reset Code", $body);
}
?>