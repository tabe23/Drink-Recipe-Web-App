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

function currentUserName($mysqli)
{
    $id = currentUserId();

    if ($id === null) {
        return null;
    }

    $id = (int) $id;

    $query = "SELECT nom FROM users WHERE id = $id LIMIT 1";

    $result = $mysqli->query($query);

    if ($result && $row = $result->fetch_assoc()) {
        return $row['nom'];
    }

    return null;
}

function generateImageName($titre)
{
    // Keep only the first 1 or 2 words
    $words = preg_split('/\s+/', trim($titre));
    $base = $words[0];
    if (isset($words[1])) {
        $base .= " " . $words[1];
    }

    // Remove accents
    $base = iconv('UTF-8', 'ASCII//TRANSLIT', $base);

    // Remove special characters except letters, numbers, spaces
    $base = preg_replace('/[^a-zA-Z0-9 ]/', '', $base);

    // Replace spaces with underscore
    $base = str_replace(' ', '_', $base);

    // Lowercase then capitalize first letter
    $base = strtolower($base);
    $base = ucfirst($base);

    return $base . ".jpg";
}

?>