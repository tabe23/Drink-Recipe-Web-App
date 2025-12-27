<?php
require_once "config.php";

$q = $_GET['q'] ?? '';
$q = $mysqli->real_escape_string($q);

$sql = "
    SELECT nom
    FROM ingredients
    WHERE nom LIKE '$q%'
    ORDER BY nom
    LIMIT 10
";

$res = $mysqli->query($sql);

$data = [];
while ($row = $res->fetch_assoc()) {
    $data[] = $row['nom'];
}

header('Content-Type: application/json');
echo json_encode($data);
