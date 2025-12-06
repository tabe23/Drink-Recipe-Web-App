<?php
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Collect and escape the data
    $login = $mysqli->real_escape_string($_POST['login']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $nom = $mysqli->real_escape_string($_POST['nom']);
    $prenom = $mysqli->real_escape_string($_POST['prenom']);
    $sexe = $mysqli->real_escape_string($_POST['sexe']);
    $email = $mysqli->real_escape_string($_POST['email']);
    $date_naissance = $mysqli->real_escape_string($_POST['date_naissance']);
    $adresse = $mysqli->real_escape_string($_POST['adresse']);
    $code_postal = $mysqli->real_escape_string($_POST['code_postal']);
    $ville = $mysqli->real_escape_string($_POST['ville']);
    $telephone = $mysqli->real_escape_string($_POST['telephone']);

    // SQL Insert
    $sql = "
    INSERT INTO users 
    (login, password, nom, prenom, sexe, email, date_naissance, adresse, code_postal, ville, telephone)
    VALUES 
    ('$login', '$password', '$nom', '$prenom', '$sexe', '$email', '$date_naissance', '$adresse', '$code_postal', '$ville', '$telephone')
    ";


    if ($mysqli->query($sql)) {
        redirect("../frontend/login_form.php");
    } else {
        die("Erreur SQL: " . $mysqli->error);
    }
}
