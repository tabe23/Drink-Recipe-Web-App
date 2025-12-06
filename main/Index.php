<?php
require_once "backend/config.php";

// Check if the user is logged in and redirect accordingly
if (isLoggedIn()) {
    redirect("frontend/dashboard.php");
} else {
    redirect("frontend/login_form.php");
}

?>