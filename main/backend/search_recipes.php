<?php
require_once "config.php";

$include = $_GET['include'] ?? '';
$exclude = $_GET['exclude'] ?? '';

$include = trim($mysqli->real_escape_string($include));
$exclude = trim($mysqli->real_escape_string($exclude));

$whereClauses = [];

// INCLUDE: recipe must have at least one ingredient (or descendant) matching
if ($include !== '') {
    $whereClauses[] = "
        r.id IN (
            SELECT ri.recipe_id
            FROM recipe_ingredient ri
            JOIN ingredients i ON ri.ingredient_id = i.id
            LEFT JOIN ingredient_children ic ON ic.child_id = i.id
            WHERE i.nom LIKE '%$include%'
               OR ic.parent_name LIKE '%$include%'
        )
    ";
}

// EXCLUDE: recipe must NOT have any ingredient (or descendant) matching
if ($exclude !== '') {
    $whereClauses[] = "
        r.id NOT IN (
            SELECT ri.recipe_id
            FROM recipe_ingredient ri
            JOIN ingredients i ON ri.ingredient_id = i.id
            LEFT JOIN ingredient_children ic ON ic.child_id = i.id
            WHERE i.nom LIKE '%$exclude%'
               OR ic.parent_name LIKE '%$exclude%'
        )
    ";
}

$sql = "SELECT DISTINCT r.* FROM recipes r";

if (!empty($whereClauses)) {
    $sql .= " WHERE " . implode(" AND ", $whereClauses);
}

$sql .= " ORDER BY r.id ASC";

$res = $mysqli->query($sql);

$recipes = [];
while ($row = $res->fetch_assoc()) {
    $recipes[] = $row;
}

header('Content-Type: application/json');
echo json_encode($recipes);
