<?php
require_once "config.php";

$action = $_POST['action'] ?? null;
$recipeId = (int) ($_POST['recipe_id'] ?? 0);
$userId = currentUserId() ?? null;

if ($action === 'remove' && $recipeId > 0) {
    if ($userId) {
        $mysqli->query("DELETE FROM favorites WHERE user_id=$userId AND recipe_id=$recipeId");
    } else {
        $cookiePanier = $_COOKIE['panier'] ?? '';
        $ids = array_filter(explode(',', $cookiePanier));
        $ids = array_diff($ids, [$recipeId]);
        setcookie('panier', implode(',', $ids), time() + 3600 * 24 * 7, "/");
    }
}

redirect("../frontend/panier.php");
