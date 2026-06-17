<?php

/**
 * Checks if the current user has the required roles to access a page.
 * Redirects to the admin login page if not logged in, or to the dashboard if access is denied.
 *
 * @param array $required_roles Array of roles allowed (e.g., ['admin', 'manager']).
 */
function check_access(array $required_roles = []) {
    // Check if session has started (already done in db_config.php, but safe to check)
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    $admin_role = $_SESSION['admin_role'] ?? 'guest';
    $login_path = '/zoo/admin/login.php'; // Define your admin login path

    // 1. Check if the user is logged in at all (admin_id set)
    if (!isset($_SESSION['admin_id'])) {
        header("Location: " . $login_path);
        exit();
    }

    // 2. Check if the logged-in user has the required role
    if (!empty($required_roles) && !in_array($admin_role, $required_roles)) {
        // Redirect to dashboard if the user is logged in but lacks permission
        header("Location: /zoo/admin/dashboard.php"); 
        exit();
    }
}

/**
 * Protects Sponsor area pages by checking for a valid sponsor session.
 * * FIX: This function now correctly checks for the 'sponsor_id' session key, 
 * which is set when a sponsor successfully logs in.
 * * Redirects to the sponsor login page if the session variable is not set.
 */
function protect_sponsor_page() {
    // Ensure session is started before accessing session variables
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    // CRITICAL FIX: Checking for 'sponsor_id' which is set in login.php
    if (!isset($_SESSION['sponsor_id'])) {
        
        // Confirmed Correct Path: Redirecting to the correct path /zoo/sponsors/auth/login.php
        header('Location: /zoo/sponsors/auth/login.php'); 
        exit(); // Crucial: Stop script execution after redirect.
    }
}

?>