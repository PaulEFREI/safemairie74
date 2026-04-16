<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion | SafeMairie 74</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <img src="images/logo-adm74.png" alt="ADM 74" class="logo">

    <h2>Accès sécurisé</h2>

    <?php if (isset($_GET['error'])): ?>
        <div class="error">Identifiants incorrects</div>
    <?php endif; ?>

    <?php if (isset($_GET['success'])): ?>
        <div class="success">Compte créé avec succès</div>
    <?php endif; ?>

    <?php
        // récupérer la page de redirection si elle existe
        $redirect = isset($_GET['redirect']) ? htmlspecialchars($_GET['redirect']) : '';
    ?>

    <form action="login.php" method="POST">
        <div class="input-group">
            <label>Nom d'utilisateur</label>
            <input type="text" name="username" required>
        </div>

        <div class="input-group">
            <label>Mot de passe</label>
            <input type="password" name="password" required>
        </div>

        <!-- champ caché pour la page cible -->
        <input type="hidden" name="redirect" value="<?= $redirect ?>">

        <button type="submit">Se connecter</button>
    </form>

    <!-- Création de compte -->
    <div class="register-link">
        <p>Pas encore de compte ?</p>
        <a href="register.php">
            <button type="button" class="secondary">Créer un compte</button>
        </a>
    </div>
</div>

</body>
</html>
