<?php
require_once "../backend/config.php";

$userId = isLoggedIn() ? currentUserId() : null;

if ($userId) {
    $res = $mysqli->query("
        SELECT r.*
        FROM favorites f
        JOIN recipes r ON f.recipe_id = r.id
        WHERE f.user_id = $userId
        ORDER BY r.id ASC
    ");
    $panierItems = $res->fetch_all(MYSQLI_ASSOC);
} else {
    $cookiePanier = $_COOKIE['panier'] ?? '';
    $ids = array_filter(explode(',', $cookiePanier));
    $panierItems = [];
    if ($ids) {
        $idsList = implode(',', array_map('intval', $ids));
        $res = $mysqli->query("SELECT * FROM recipes WHERE id IN ($idsList) ORDER BY id ASC");
        $panierItems = $res->fetch_all(MYSQLI_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Panier - SipCraft</title>
    <link rel="stylesheet" href="../css/panier.css">
</head>

<body>
    <!-- HEADER -->
    <header class="dashboard-header">
        <div class="header-left">
            <h1>SipCraft</h1>
        </div>
        <div class="header-right">
            <form action="../frontend/dashboard.php" method="GET" style="display:inline;">
                <button type="submit">Accueil</button>
            </form>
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

    <main class="dashboard-main">
        <div class="cards-container">
            <?php foreach ($panierItems as $recipe):
                $recipeId = (int) $recipe['id'];
                $imageName = generateImageName($recipe['titre']);
                $imagePath = "../Photos/" . $imageName;
                if (!file_exists($imagePath))
                    $imagePath = "../../ressources/empty.jpg";
                ?>
                <div class="card">
                    <div class="card-image">
                        <img src="<?= $imagePath ?>" alt="<?= h($recipe['titre']) ?>">
                    </div>
                    <h3><?= h($recipe['titre']) ?></h3>
                    <p><strong>Préparation:</strong> <?= h($recipe['preparation']) ?></p>
                    <p><strong>Ingrédients:</strong> <?= h($recipe['ingredients']) ?></p>

                    <form action="../backend/panier.php" method="POST">
                        <input type="hidden" name="recipe_id" value="<?= $recipeId ?>">
                        <button name="action" value="remove" class="btn-favoris">Retirer du panier</button>
                    </form>
                </div>
            <?php endforeach; ?>
            <?php if (empty($panierItems)): ?>
                <p>Votre panier est vide.</p>
            <?php endif; ?>
        </div>
    </main>
</body>
<script>
    const scrollContainer = document.querySelector(".dashboard-main");

    // Save scroll position
    document.querySelectorAll("form").forEach(form => {
        form.addEventListener("submit", () => {
            localStorage.setItem("scrollTop", scrollContainer.scrollTop);
        });
    });

    // Restore scroll position
    window.addEventListener("load", () => {
        const scrollTop = localStorage.getItem("scrollTop");
        if (scrollTop !== null) {
            scrollContainer.scrollTop = parseInt(scrollTop, 10);
            localStorage.removeItem("scrollTop");
        }
    });
</script>

</html>