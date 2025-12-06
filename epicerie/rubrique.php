<?php
session_start();
if (!isset($_SESSION['nom'])) {
    header("Location: index.php");
    exit();
}
include 'donnees.php';
include 'header.php';


$rub = $_GET['name'];


echo "<h2>$rub</h2>";


foreach ($Rubriques[$rub] as $prod => $info) {
    echo "<p><strong>$prod</strong> : {$info['Prix']} € / {$info['Unite']}";
    echo "<form method='POST' action='ajout.php' style='display:inline;'>";
    echo "<input type='hidden' name='rub' value='$rub'>";
    echo "<input type='hidden' name='prod' value='$prod'>";
    echo " Qté: <input type='number' name='qte' min='1' required> ";
    echo "<input type='submit' value='Ajouter'>";
    echo "</form></p>";
}


include 'footer.php';
?>