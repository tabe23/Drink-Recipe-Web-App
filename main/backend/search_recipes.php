<?php
require_once "config.php";

$includeRaw = $_GET['include'] ?? '';
$excludeRaw = $_GET['exclude'] ?? '';

// Convert comma-separated strings to arrays
$includes = array_filter(array_map('trim', explode(',', $includeRaw)));
$excludes = array_filter(array_map('trim', explode(',', $excludeRaw)));

$whereClauses = [];

/**
 * INCLUDE LOGIC
 * A recipe must satisfy ALL include ingredients
 */
foreach ($includes as $inc) {
    $inc = $mysqli->real_escape_string($inc);

    $whereClauses[] = "
        r.id IN (
            SELECT ri.recipe_id
            FROM recipe_ingredient ri
            JOIN ingredients i ON i.id = ri.ingredient_id
            LEFT JOIN ingredient_children ic ON ic.child_id = i.id
            WHERE i.nom LIKE '%$inc%'
               OR ic.parent_name LIKE '%$inc%'
        )
    ";
}

/**
 * EXCLUDE LOGIC
 * A recipe must NOT satisfy ANY exclude ingredient
 */
foreach ($excludes as $exc) {
    $exc = $mysqli->real_escape_string($exc);

    $whereClauses[] = "
        r.id NOT IN (
            SELECT ri.recipe_id
            FROM recipe_ingredient ri
            JOIN ingredients i ON i.id = ri.ingredient_id
            LEFT JOIN ingredient_children ic ON ic.child_id = i.id
            WHERE i.nom LIKE '%$exc%'
               OR ic.parent_name LIKE '%$exc%'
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
