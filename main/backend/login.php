<?php
require_once "config.php";

if (!isset($_POST['login'], $_POST['password'])) {
    redirect("../frontend/login_form.php?error=missing");
}

$login = $mysqli->real_escape_string($_POST['login']);
$password = $_POST['password'];

// Fetch user
$res = $mysqli->query("SELECT * FROM users WHERE login='$login' LIMIT 1");
$user = $res->fetch_assoc();

if (!$user || !password_verify($password, $user['password'])) {
    redirect("../frontend/login_form.php?error=invalid");
}

// Login success
$_SESSION['user_id'] = $user['id'];
$userId = $user['id'];

/* ==============================
   MERGE GUEST FAVORITES
   ============================== */
if (!empty($_COOKIE['panier'])) {
    $ids = array_filter(array_map('intval', explode(',', $_COOKIE['panier'])));

    foreach ($ids as $recipeId) {
        // Check if favorite already exists
        $check = $mysqli->query(
            "SELECT 1 FROM favorites 
             WHERE user_id=$userId AND recipe_id=$recipeId"
        );

        if ($check->num_rows === 0) {
            $mysqli->query(
                "INSERT INTO favorites (user_id, recipe_id)
                 VALUES ($userId, $recipeId)"
            );
        }
    }

    // Clear cookie after merge
    setcookie('panier', '', time() - 3600, "/");
}

redirect("../frontend/dashboard.php");
