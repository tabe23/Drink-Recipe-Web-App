<?php
require_once "../backend/config.php";

if (!isLoggedIn()) {
    header("Location: login.php");
    exit;
}

$userId = currentUserId();
$stmt = $mysqli->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Mon Profil - SipCraft</title>
    <link rel="stylesheet" href="../css/profile.css">
</head>

<body>

    <header class="dashboard-header">
        <div class="header-left">
            <h1>SipCraft</h1>
        </div>
        <div class="header-right">
            <form action="dashboard.php" method="GET">
                <button>Accueil</button>
            </form>
            <form action="../backend/profile_actions.php" method="POST">
                <button name="action" value="logout">Se déconnecter</button>
            </form>
            <form action="../backend/dashboard.php" method="POST">
                <button name="action" value="panier">🛒</button>
            </form>
        </div>
    </header>

    <main class="profile-container">
        <h2>Mes informations</h2>

        <form action="../backend/profile_actions.php" method="POST" class="profile-form">
            <input type="hidden" name="action" value="update">

            <label>Login</label>
            <input type="text" value="<?= h($user['login']) ?>" disabled>

            <label>Email</label>
            <input type="email" name="email" value="<?= h($user['email']) ?>">

            <label>Nom</label>
            <input type="text" name="nom" value="<?= h($user['nom']) ?>">

            <label>Prénom</label>
            <input type="text" name="prenom" value="<?= h($user['prenom']) ?>">

            <label>Ville</label>
            <input type="text" name="ville" value="<?= h($user['ville']) ?>">

            <label>Téléphone</label>
            <input type="text" name="telephone" value="<?= h($user['telephone']) ?>">

            <button type="submit" class="btn-save">Enregistrer</button>
        </form>

        <form action="../backend/profile_actions.php" method="POST" class="danger-zone">
            <input type="hidden" name="action" value="delete">
            <button type="submit" onclick="return confirm('Supprimer définitivement votre compte ?')">
                Supprimer le compte
            </button>
        </form>
    </main>

</body>

</html>