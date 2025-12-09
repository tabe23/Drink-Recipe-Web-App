<?php
require_once "config.php";

$sql = "
SELECT i.*
FROM ingredients i
LEFT JOIN ingredient_hierarchy h ON i.id = h.child_id
WHERE h.parent_id IS NULL
ORDER BY i.nom ASC
";

$result = $mysqli->query($sql);

$categories = [];
while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}

header('Content-Type: application/json');
echo json_encode($categories);
