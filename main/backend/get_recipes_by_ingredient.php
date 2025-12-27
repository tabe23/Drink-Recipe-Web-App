<?php
require_once "config.php";

$ingredient = $_GET['ingredient'] ?? '';
$ingredient = $mysqli->real_escape_string($ingredient);

// 'all' should return all recipes
if ($ingredient === 'all') {
    $sql = "SELECT * FROM recipes ORDER BY id ASC";
} else {
    // Recursive CTE to get all ancestors of each ingredient in recipes
    $sql = "
    WITH RECURSIVE ancestors AS (
        SELECT i.id AS ingredient_id, i.nom AS ingredient_name, ih.parent_id
        FROM ingredients i
        LEFT JOIN ingredient_hierarchy ih ON i.id = ih.child_id
        UNION ALL
        SELECT a.ingredient_id, a.ingredient_name, ih.parent_id
        FROM ancestors a
        JOIN ingredient_hierarchy ih ON a.parent_id = ih.child_id
    )
    SELECT DISTINCT r.*
    FROM recipes r
    JOIN recipe_ingredient ri ON r.id = ri.recipe_id
    JOIN ancestors a ON ri.ingredient_id = a.ingredient_id
    JOIN ingredients top_ingredient ON a.parent_id = top_ingredient.id
    WHERE top_ingredient.nom = '$ingredient'
       OR ri.ingredient_id IN (
            SELECT id FROM ingredients WHERE nom = '$ingredient'
       )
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
