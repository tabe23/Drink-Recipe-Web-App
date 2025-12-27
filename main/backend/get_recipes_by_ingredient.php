<?php
require_once "config.php";

$ingredient = $_GET['ingredient'] ?? '';
$ingredient = $mysqli->real_escape_string($ingredient);

if ($ingredient === 'all') {
    $sql = "SELECT * FROM recipes ORDER BY id ASC";
} else {
    $sql = "
        SELECT DISTINCT r.*
        FROM recipes r
        JOIN recipe_ingredient ri ON r.id = ri.recipe_id
        JOIN ingredients i ON ri.ingredient_id = i.id
        LEFT JOIN ingredient_children ic ON ic.child_name = i.nom
        WHERE i.nom = '$ingredient' OR ic.parent_name = '$ingredient'
        ORDER BY r.id ASC
    ";
}

$res = $mysqli->query($sql);

$recipes = [];
while ($row = $res->fetch_assoc()) {
    $recipes[] = $row;
}

header('Content-Type: application/json');
echo json_encode($recipes);
