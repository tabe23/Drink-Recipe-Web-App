<?php
session_start();
if (!isset($_SESSION['panier']))
    $_SESSION['panier'] = array();


$prod = $_POST['prod'];
$qte = intval($_POST['qte']);


if (!isset($_SESSION['panier'][$prod]))
    $_SESSION['panier'][$prod] = 0;


$_SESSION['panier'][$prod] += $qte;


header("Location: facture.php");
exit();
?>