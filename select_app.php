<?php
require_once __DIR__ . '/config/auth.php'; // vérifie que l'utilisateur est connecté
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Choix applicatif | SafeMairie 74</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">

    <!-- LOGO -->
    <img src="images/logo-adm74.png" alt="ADM 74" class="logo">

    <h2>Bienvenue, <?= htmlspecialchars($_SESSION['username']) ?> !</h2>
    <p class="subtitle">Veuillez choisir l'application à utiliser :</p>

    <div class="app-buttons">

        <!-- Coffre-fort -->
        <a href="dashboard.php" class="app-button">
            Coffre-fort numérique
        </a>

        <!-- Support / Tickets -->
        <a href="tickets_admin.php" class="app-button">
            Support / Tickets
        </a>

        <!-- Exemple futur appli -->
        <!--
        <a href="autre_app.php" class="app-button">
            Autre application
        </a>
        -->

    </div>

    <!-- Déconnexion -->
    <a href="logout.php">
        <button class="danger" style="margin-top: 30px;">Déconnexion</button>
    </a>
</div>
</body>
</html>
