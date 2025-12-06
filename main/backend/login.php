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

$_SESSION['user_id'] = $user['id'];

redirect("../frontend/dashboard.php");
