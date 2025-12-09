<?php
require_once "config.php";

$parent = $mysqli->real_escape_string($_GET['parent']);

$sql = "
SELECT child_name
FROM ingredient_children
WHERE parent_name = '$parent'
ORDER BY child_name ASC
";

$result = $mysqli->query($sql);

$children = [];
while ($row = $result->fetch_assoc()) {
    $children[] = $row['child_name'];
}

header('Content-Type: application/json');
echo json_encode($children);
