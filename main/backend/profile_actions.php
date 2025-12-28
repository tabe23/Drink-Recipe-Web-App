<?php
require_once "config.php";

if (!isLoggedIn())
    exit;

$userId = currentUserId();
$action = $_POST['action'] ?? '';

if ($action === 'update') {
    $stmt = $mysqli->prepare("
        UPDATE users SET email=?, nom=?, prenom=?, ville=?, telephone=?
        WHERE id=?
    ");
    $stmt->bind_param(
        "sssssi",
        $_POST['email'],
        $_POST['nom'],
        $_POST['prenom'],
        $_POST['ville'],
        $_POST['telephone'],
        $userId
    );
    $stmt->execute();
    header("Location: ../frontend/infos.php");
    exit;
}

if ($action === 'delete') {
    $stmt = $mysqli->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    session_destroy();
    header("Location: ../frontend/login.php");
    exit;
}

if ($action === 'logout') {
    session_destroy();
    header("Location: ../frontend/login.php");
    exit;
}
