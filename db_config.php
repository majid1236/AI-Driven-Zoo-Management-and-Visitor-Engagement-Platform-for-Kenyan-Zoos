<?php
// Fix: Only start the session if one hasn't been started yet.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// CRITICAL FIX: Define the base path for loading CSS/JS assets.
// Since your project is in /zoo/, the base path is /zoo/
$base_path = '/zoo/';

// Database credentials
$host = 'localhost';
$dbname = 'zoomis'; // Assuming this is the correct database name from your previous setup
$user = 'root'; 
$pass = ''; 

try {
    // Create a new PDO instance
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    
    // Set PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // If connection fails, display error and stop script execution
    die("Database connection failed: " . $e->getMessage());
}
?>
