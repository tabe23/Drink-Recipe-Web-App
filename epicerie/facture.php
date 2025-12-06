<?php
session_start();
include 'donnees.php';
include 'header.php';


echo "<h2>Facturation</h2>";


if (!isset($_SESSION['panier']) || count($_SESSION['panier']) == 0) {
    echo "<p>Aucun article commandé.</p>";
    include 'footer.php';
    exit();
}


$total = 0;


echo "<table border='1'><tr><th>Produit</th><th>Quantité</th><th>Prix</th><th>Total</th></tr>";


foreach ($_SESSION['panier'] as $prod => $qte) {
    foreach ($Rubriques as $rub => $items) {
        if (isset($items[$prod])) {
            $p = $items[$prod]['Prix'];
            $t = $p * $qte;
            $total += $t;
            echo "<tr><td>$prod</td><td>$qte</td><td>$p €</td><td>$t €</td></tr>";
        }
    }
}


echo "</table>";
echo "<h3>Total : $total €</h3>";


include 'footer.php';
?>