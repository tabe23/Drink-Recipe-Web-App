<?php
session_start();
if (!isset($_SESSION['nom'])) {
    header("Location: index.php");
    exit();
}
include 'donnees.php';
include 'header.php';
?>
<h2>Bienvenue sur l'épicerie !</h2>
<p>Sélectionnez une rubrique à gauche.</p>
<?php include 'footer.php'; ?>