<?php
require_once "../backend/config.php";
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Dashboard - SipCraft</title>
    <link rel="stylesheet" href="../css/dashboard_style.css">
    <script src="../javascript/sidemenu.js" defer></script>
</head>

<body>

    <header class="dashboard-header">
        <div class="header-left">
            <h1>SipCraft</h1>
        </div>
        <div class="header-right">
            <?php if (isLoggedIn()): ?>
                <form action="../backend/dashboard.php" method="POST" style="display:inline;">
                    <button name="action" value="profile"><?= h(currentUserName($mysqli)) ?></button>
                </form>
                <form action="../backend/dashboard.php" method="POST" style="display:inline;">
                    <button name="action" value="logout">Se déconnecter</button>
                </form>
            <?php else: ?>
                <form action="../backend/dashboard.php" method="POST" style="display:inline;">
                    <button name="action" value="register">S'inscrire</button>
                </form>
                <form action="../backend/dashboard.php" method="POST" style="display:inline;">
                    <button name="action" value="login">Se connecter</button>
                </form>
            <?php endif; ?>
        </div>
    </header>

    <div class="dashboard-container">
        <nav class="sidebar-menu">
            <div class="sidebar-items">
                <ul id="ingredient-list" class="sidebar-root"></ul>
            </div>
            <form action="../backend/dashboard.php" method="POST">
                <button name="action" value="panier" class="btn-panier">Panier</button>
            </form>
        </nav>

        <main class="dashboard-main">
            <div class="search-layer">
                <div class="search-bars">
                    <input type="text" placeholder="Inclure...">
                    <input type="text" placeholder="Exclure...">
                </div>
            </div>

            <div class="cards-container">
                <?php
                $res = $mysqli->query("SELECT * FROM recipes ORDER BY id ASC");
                while ($recipe = $res->fetch_assoc()):
                    $recipeId = (int) $recipe['id'];
                    $ingRes = $mysqli->query("
                        SELECT i.nom 
                        FROM recipe_ingredient ri 
                        JOIN ingredients i ON ri.ingredient_id = i.id 
                        WHERE ri.recipe_id = $recipeId
                    ");
                    $ingredients = [];
                    while ($ing = $ingRes->fetch_assoc()) {
                        $ingredients[] = $ing['nom'];
                    }

                    $imageName = generateImageName($recipe['titre']);
                    $imagePath = "../Photos/" . $imageName;
                    if (!file_exists($imagePath))
                        $imagePath = "../../ressources/empty.jpg";
                    ?>
                    <div class="card">
                        <div class="card-image"><img src="<?= $imagePath ?>" alt="<?= h($recipe['titre']) ?>"></div>
                        <h3><?= h($recipe['titre']) ?></h3>
                        <p><strong>Préparation:</strong> <?= h($recipe['preparation']) ?></p>
                        <p><strong>Ingrédients:</strong> <?= h($recipe['ingredients']) ?></p>
                        <p><strong>Index:</strong> <?= h(implode(", ", $ingredients)) ?></p>

                        <form action="../backend/dashboard.php" method="POST">
                            <input type="hidden" name="recipe_id" value="<?= $recipeId ?>">
                            <button name="action" value="favoris" class="btn-favoris">Ajouter aux favoris</button>
                        </form>
                    </div>
                <?php endwhile; ?>
            </div>
        </main>
    </div>
</body>

</html>