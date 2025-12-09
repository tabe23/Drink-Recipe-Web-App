<?php
require_once "config.php";

$action = $_POST['action'] ?? null;

switch ($action) {
    case "login":
        redirect("../frontend/login_form.php");
        break;
    case "register":
        redirect("../frontend/register_form.php");
        break;
    case "logout":
        session_destroy();
        redirect("../frontend/dashboard.php");
        break;
    case "profile":
        if (!isLoggedIn())
            redirect("../frontend/login_form.php");
        redirect("../frontend/user_profile.php");
        break;
    case "panier":
        redirect("../frontend/panier.php");
        break;
    case "favoris":
        $recipeId = (int) ($_POST['recipe_id'] ?? 0);
        $userId = currentUserId() ?? null;

        if ($recipeId > 0) {
            if ($userId) {
                $res = $mysqli->query("SELECT * FROM favorites WHERE user_id=$userId AND recipe_id=$recipeId");
                if ($res->num_rows == 0) {
                    $mysqli->query("INSERT INTO favorites (user_id, recipe_id) VALUES ($userId, $recipeId)");
                }
            } else {
                // Store in cookie for guests
                $cookiePanier = $_COOKIE['panier'] ?? '';
                $ids = array_filter(explode(',', $cookiePanier));
                if (!in_array($recipeId, $ids))
                    $ids[] = $recipeId;
                setcookie('panier', implode(',', $ids), time() + 3600 * 24 * 7, "/");
            }
        }
        redirect("../frontend/dashboard.php");
        break;
    default:
        redirect("../frontend/dashboard.php");
}
