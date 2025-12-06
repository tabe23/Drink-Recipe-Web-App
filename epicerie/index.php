<?php
// Page d'identification
session_start();
if (isset($_POST['nom'])) {
    $_SESSION['nom'] = $_POST['nom'];
    $_SESSION['prenom'] = $_POST['prenom'];
    $_SESSION['adresse'] = $_POST['adresse'];
    header("Location: accueil.php");
    exit();
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Connexion</title>
</head>

<body>
    <h2>Connexion utilisateur</h2>
    <form method="POST">
        Nom: <input type="text" name="nom" required><br>
        Prénom: <input type="text" name="prenom" required><br>
        Adresse: <input type="text" name="adresse" required><br>
        <input type="submit" value="Entrer">
    </form>
</body>

</html>