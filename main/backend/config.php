<?php
// Start session for user login and favorites
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Database connection parameters
define('DB_HOST', 'localhost');
define('DB_NAME', 'recettesDB');  // Database created by install.php
define('DB_USER', 'root');
define('DB_PASS', '');

// Create a mysqli connection
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($mysqli->connect_errno) {
    die("MySQL connection failed: " . $mysqli->connect_error);
}

// Set UTF-8 charset
$mysqli->set_charset("utf8");

// -------------------- Utility functions --------------------

// Escape HTML output safely
function h($string)
{
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Redirect helper
function redirect($url)
{
    header("Location: $url");
    exit();
}

// Example: check if user is logged in
function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

// Example: get current user ID
function currentUserId()
{
    return $_SESSION['user_id'] ?? null;
}
?>