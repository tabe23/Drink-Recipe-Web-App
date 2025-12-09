<?php require_once "../backend/config.php"; ?>

<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <link rel="stylesheet" href="../css/register_style.css">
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
        <div class="register-container">
            <!-- Left side -->
            <div class="register-left">
                <!-- <div class="image-text"> Bienvenue</div> -->
            </div>

            <!-- Right side form -->
            <div class="register-right">
                <h2>Créer un compte</h2>
                <form action="../backend/register.php" method="POST">
                    <div class="input-group">
                        <input type="text" name="login" placeholder="Login" required>
                    </div>
                    <div class="input-group">
                        <input type="password" name="password" placeholder="Mot de passe" required>
                    </div>
                    <div class="input-group">
                        <input type="text" name="nom" placeholder="Nom">
                    </div>
                    <div class="input-group">
                        <input type="text" name="prenom" placeholder="Prénom">
                    </div>
                    <div class="input-group">
                        <select name="sexe">
                            <option value="">Sexe</option>
                            <option value="H">Homme</option>
                            <option value="F">Femme</option>
                        </select>
                    </div>
                    <div class="input-group">
                        <input type="email" name="email" placeholder="Email">
                    </div>
                    <div class="input-group">
                        <input type="date" name="date_naissance" placeholder="Date de naissance">
                    </div>
                    <div class="input-group">
                        <input type="text" name="adresse" placeholder="Adresse">
                    </div>
                    <div class="input-group">
                        <input type="text" name="code_postal" placeholder="Code postal">
                    </div>
                    <div class="input-group">
                        <input type="text" name="ville" placeholder="Ville">
                    </div>
                    <div class="input-group">
                        <input type="text" name="telephone" placeholder="Téléphone">
                    </div>

                    <button type="submit">S'inscrire</button>
                </form>

                <p class="login-text">Déjà un compte ? <a href="login_form.php">Se connecter</a></p>
            </div>
        </div>
    </div>
</body>
<!-- Font Awesome -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>