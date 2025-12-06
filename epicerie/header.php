<?php session_start(); ?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Épicerie en ligne</title>
</head>

<body>
    <header>
        <h1>Épicerie Municipale</h1>
        <!-- Affichage des coordonnées si l'utilisateur est connecté -->
        <?php if (isset($_SESSION['nom'])): ?>
            <p><strong>Client :</strong> <?= $_SESSION['prenom'] ?>     <?= $_SESSION['nom'] ?> - <?= $_SESSION['adresse'] ?>
            </p>
        <?php endif; ?>
    </header>
    <div id="content">
        <nav>
            <ul>
                <li><a href="accueil.php">Accueil</a></li>
                <li><a href="facture.php">Facturation</a></li>
                <?php foreach ($Rubriques as $r => $val): ?>
                    <li><a href="rubrique.php?name=<?= urlencode($r) ?>"><?= $r ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>
        <main>