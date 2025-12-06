<?php require_once "../backend/config.php"; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
</head>

<body>

    <h2>Créer un compte</h2>

    <form action="../backend/register.php" method="POST">

        <label>Login:</label>
        <input type="text" name="login" required>

        <label>Mot de passe:</label>
        <input type="password" name="password" required>

        <label>Nom:</label>
        <input type="text" name="nom">

        <label>Prénom:</label>
        <input type="text" name="prenom">

        <label>Sexe:</label>
        <select name="sexe">
            <option value="">--</option>
            <option value="H">Homme</option>
            <option value="F">Femme</option>
        </select>

        <label>Email:</label>
        <input type="email" name="email">

        <label>Date de naissance:</label>
        <input type="date" name="date_naissance">

        <label>Adresse:</label>
        <input type="text" name="adresse">

        <label>Code postal:</label>
        <input type="text" name="code_postal">

        <label>Ville:</label>
        <input type="text" name="ville">

        <label>Téléphone:</label>
        <input type="text" name="telephone">

        <button type="submit">S'inscrire</button>
    </form>

</body>

</html>