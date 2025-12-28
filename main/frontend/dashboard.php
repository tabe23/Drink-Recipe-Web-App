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
    <script src="../javascript/search.js" defer></script>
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
                <form action="../backend/dashboard.php" method="POST" style="display:inline;">
                    <button name="action" value="panier">🛒</button>
                </form>
            <?php else: ?>
                <form action="../backend/dashboard.php" method="POST" style="display:inline;">
                    <button name="action" value="register">S'inscrire</button>
                </form>
                <form action="../backend/dashboard.php" method="POST" style="display:inline;">
                    <button name="action" value="login">Se connecter</button>
                </form>
                <form action="../backend/dashboard.php" method="POST" style="display:inline;">
                    <button name="action" value="panier">🛒</button>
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

                    <div class="search-bar">
                        <div class="tag-input" id="include-tags">
                            <input id="include-input" type="text" placeholder="Inclure..." />
                        </div>
                    </div>

                    <div class="search-bar">
                        <div class="tag-input" id="exclude-tags">
                            <input id="exclude-input" type="text" placeholder="Exclure..." />
                        </div>
                    </div>

                </div>
            </div>



            <!-- JS will populate this container -->
            <div class="cards-container" id="cards-container">
                <p>Chargement des recettes...</p>
            </div>
        </main>
    </div>

</body>
<script>
    const scrollContainer = document.querySelector(".dashboard-main");

    // Save scroll position on form submit (for favorites)
    document.addEventListener("submit", e => {
        if (e.target.tagName === "FORM") {
            localStorage.setItem("scrollTop", scrollContainer.scrollTop);
        }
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