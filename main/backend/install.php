<?php
/*
 * install.php
 * Self-contained installer.
 * Creates the database, tables, and inserts initial data from Donnees.inc.php
 */

// Enable full error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'Donnees.inc.php'; // Provided recipes & hierarchy

// -------------------- MySQL connection --------------------
$host = 'localhost';
$user = 'root';
$pass = '';
$dbName = 'recettesDB';

$mysqli = new mysqli($host, $user, $pass);
if ($mysqli->connect_errno) {
    die("MySQL connection failed: " . $mysqli->connect_error);
}

// -------------------- Create database --------------------
if (!$mysqli->query("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8 COLLATE utf8_general_ci")) {
    die("Error creating database: " . $mysqli->error);
}
echo "<p>Database `$dbName` created or already exists.</p>";

// Select the database
$mysqli->select_db($dbName);

// -------------------- Create tables --------------------

// Users table
$createUsers = "
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nom VARCHAR(50),
    prenom VARCHAR(50),
    sexe ENUM('H','F'),
    email VARCHAR(100),
    date_naissance DATE,
    adresse VARCHAR(255),
    code_postal VARCHAR(10),
    ville VARCHAR(50),
    telephone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
";
if (!$mysqli->query($createUsers))
    die("Error creating users table: " . $mysqli->error);

// Recipes table
$createRecipes = "
CREATE TABLE IF NOT EXISTS recipes (
    id INT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    ingredients TEXT NOT NULL,
    preparation TEXT NOT NULL,
    INDEX(titre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
";
if (!$mysqli->query($createRecipes))
    die("Error creating recipes table: " . $mysqli->error);

// Ingredients table
$createIngredients = "
CREATE TABLE IF NOT EXISTS ingredients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) UNIQUE NOT NULL,
    INDEX(nom)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
";
if (!$mysqli->query($createIngredients))
    die("Error creating ingredients table: " . $mysqli->error);

// Ingredient hierarchy table (multi-parent support)
$createHierarchy = "
CREATE TABLE IF NOT EXISTS ingredient_hierarchy (
    parent_id INT NOT NULL,
    child_id INT NOT NULL,
    PRIMARY KEY(parent_id, child_id),
    FOREIGN KEY(parent_id) REFERENCES ingredients(id) ON DELETE CASCADE,
    FOREIGN KEY(child_id) REFERENCES ingredients(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
";
if (!$mysqli->query($createHierarchy))
    die("Error creating ingredient_hierarchy table: " . $mysqli->error);

// Recipe-ingredient link table
$createRecipeIngredient = "
CREATE TABLE IF NOT EXISTS recipe_ingredient (
    recipe_id INT NOT NULL,
    ingredient_id INT NOT NULL,
    PRIMARY KEY(recipe_id, ingredient_id),
    FOREIGN KEY(recipe_id) REFERENCES recipes(id) ON DELETE CASCADE,
    FOREIGN KEY(ingredient_id) REFERENCES ingredients(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
";
if (!$mysqli->query($createRecipeIngredient))
    die("Error creating recipe_ingredient table: " . $mysqli->error);

// Favorites table
$createFavorites = "
CREATE TABLE IF NOT EXISTS favorites (
    user_id INT NOT NULL,
    recipe_id INT NOT NULL,
    PRIMARY KEY(user_id, recipe_id),
    FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY(recipe_id) REFERENCES recipes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
";
if (!$mysqli->query($createFavorites))
    die("Error creating favorites table: " . $mysqli->error);

// -------------------- Insert ingredients with hierarchy --------------------
$ingredientIdMap = []; // map name => id

function insertIngredientsRecursive($hierarchy, $mysqli, &$ingredientIdMap)
{
    foreach ($hierarchy as $name => $data) {
        $nameEsc = $mysqli->real_escape_string($name);

        // Insert ingredient if not exists
        if (!$mysqli->query("INSERT IGNORE INTO ingredients (nom) VALUES ('$nameEsc')")) {
            echo "<p>Error inserting ingredient '$name': " . $mysqli->error . "</p>";
        }

        // Get ID of ingredient
        $res = $mysqli->query("SELECT id FROM ingredients WHERE nom='$nameEsc' LIMIT 1");
        $currentId = ($res && $row = $res->fetch_assoc()) ? $row['id'] : null;
        $ingredientIdMap[$name] = $currentId;

        // Link to super-categories
        if (isset($data['super-categorie'])) {
            foreach ($data['super-categorie'] as $parentName) {
                // Ensure parent exists first
                if (!isset($ingredientIdMap[$parentName])) {
                    // Insert parent recursively with empty super-category to avoid infinite recursion
                    insertIngredientsRecursive([$parentName => ['sous-categorie' => [], 'super-categorie' => []]], $mysqli, $ingredientIdMap);
                }
                $parentId = $ingredientIdMap[$parentName];
                if (!$mysqli->query("INSERT IGNORE INTO ingredient_hierarchy (parent_id, child_id) VALUES ($parentId, $currentId)")) {
                    echo "<p>Error linking '$parentName' -> '$name': " . $mysqli->error . "</p>";
                }
            }
        }

        // Recursively process sub-categories
        if (isset($data['sous-categorie'])) {
            foreach ($data['sous-categorie'] as $childName) {
                insertIngredientsRecursive([$childName => ['super-categorie' => [$name]]], $mysqli, $ingredientIdMap);
            }
        }
    }
}

insertIngredientsRecursive($Hierarchie, $mysqli, $ingredientIdMap);
echo "<p>Ingredients and hierarchy inserted.</p>";

// -------------------- Create helper views --------------------
$mysqli->query("
CREATE OR REPLACE VIEW ingredient_parents AS
WITH RECURSIVE ancestors AS (
    SELECT child_id, parent_id
    FROM ingredient_hierarchy
    UNION ALL
    SELECT h.child_id, h.parent_id
    FROM ingredient_hierarchy h
    JOIN ancestors a ON h.child_id = a.parent_id
)
SELECT DISTINCT a.child_id, a.parent_id, c.nom AS child_name, p.nom AS parent_name
FROM ancestors a
JOIN ingredients c ON a.child_id = c.id
JOIN ingredients p ON a.parent_id = p.id;
");

$mysqli->query("
CREATE OR REPLACE VIEW ingredient_children AS
WITH RECURSIVE descendants AS (
    SELECT parent_id, child_id
    FROM ingredient_hierarchy
    UNION ALL
    SELECT h.parent_id, h.child_id
    FROM ingredient_hierarchy h
    JOIN descendants d ON h.parent_id = d.child_id
)
SELECT DISTINCT d.parent_id, d.child_id, p.nom AS parent_name, c.nom AS child_name
FROM descendants d
JOIN ingredients c ON d.child_id = c.id
JOIN ingredients p ON d.parent_id = p.id;
");

$mysqli->query("
CREATE OR REPLACE VIEW view_recipe_ingredients AS
SELECT 
    r.id AS recipe_id,
    r.titre AS recipe_title,
    i.id AS ingredient_id,
    i.nom AS ingredient_name
FROM recipes r
JOIN recipe_ingredient ri ON r.id = ri.recipe_id
JOIN ingredients i ON ri.ingredient_id = i.id;
");

echo "<p>Helper views for hierarchy created.</p>";


// -------------------- Insert recipes --------------------
foreach ($Recettes as $recipeId => $recette) {
    // Make sure recipeId is an integer
    $recipeId = (int) $recipeId;

    // Escape strings to prevent SQL errors
    $titre = $mysqli->real_escape_string($recette['titre']);
    $ingredientsText = $mysqli->real_escape_string($recette['ingredients']);
    $preparation = $mysqli->real_escape_string($recette['preparation']);

    // Insert recipe
    if (
        !$mysqli->query("INSERT INTO recipes (id, titre, ingredients, preparation) 
                         VALUES ($recipeId, '$titre', '$ingredientsText', '$preparation')")
    ) {
        echo "<p>Error inserting recipe '$titre': " . $mysqli->error . "</p>";
        continue;
    }

    // Link recipe to ingredients
    foreach ($recette['index'] as $ingredientName) {
        $ingredientNameEsc = $mysqli->real_escape_string($ingredientName);
        // Get the ingredient ID from the ingredients table
        $res = $mysqli->query("SELECT id FROM ingredients WHERE nom = '$ingredientNameEsc' LIMIT 1");
        if ($res && $row = $res->fetch_assoc()) {
            $ingredientId = $row['id'];
            if (
                !$mysqli->query("INSERT IGNORE INTO recipe_ingredient (recipe_id, ingredient_id) 
                                 VALUES ($recipeId, $ingredientId)")
            ) {
                echo "<p>Error linking recipe '$titre' to ingredient '$ingredientName': " . $mysqli->error . "</p>";
            }
        } else {
            echo "<p>Ingredient '$ingredientName' not found in ingredients table.</p>";
        }
    }
}


echo "<h2>Installation complete! Database '$dbName' created and fully populated.</h2>";
$mysqli->close();
?>