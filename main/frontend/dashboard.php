<?php
require_once "../backend/config.php";

if (!isLoggedIn()) {
    redirect("login_form.php");
}

echo "<h1>Bienvenue " . currentUserName($mysqli) . "</h1>";
echo "<a href=\"../backend/logout.php\">Se déconnecter</a>";

