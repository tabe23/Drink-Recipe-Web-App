<?php require_once "../backend/config.php"; ?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link rel="stylesheet" href="../css/login_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <header class="dashboard-header">
        <div class="header-left">
            <h1>SipCraft</h1>
        </div>
        <div class="header-right">
            <form action="../frontend/dashboard.php" method="GET" style="display:inline;">
                <button type="submit">Accueil</button>
            </form>
        </div>
    </header>
    <div class="main-content">
        <div class="login-container">
            <div class="login-card">
                <!-- Left side with background image -->
                <div class="login-left">
                    <div class="image-text">
                        <h1>SipCraft</h1>
                    </div>
                </div>

                <!-- Right side with form -->
                <div class="login-right">
                    <h2>Connexion</h2>
                    <form action="../backend/login.php" method="POST">
                        <div class="input-group">
                            <i class="fas fa-user"></i>
                            <input type="text" name="login" placeholder="Login" required>
                        </div>
                        <div class="input-group">
                            <i class="fas fa-lock"></i>
                            <input type="password" name="password" placeholder="Mot de passe" required>
                        </div>
                        <button type="submit" class="login-btn">Se connecter</button>
                        <p class="signup-text">Pas encore de compte? <a href="register_form.php">S'inscrire</a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>