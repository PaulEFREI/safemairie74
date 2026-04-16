<?php
session_start();

require 'config/db.php';
require 'config/crypto.php';

/* =======================
   SÉCURITÉ : ACCÈS PROTÉGÉ
   ======================= */
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

/* =======================
   RÉCUPÉRATION DES DONNÉES
   ======================= */
$stmt = $pdo->prepare(
    "SELECT * FROM passwords 
     WHERE user_id = ? 
     ORDER BY created_at DESC"
);
$stmt->execute([$_SESSION['user_id']]);
$passwords = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>SafeMairie 74 | Coffre-fort</title>

    <!-- CSS principal -->
    <link rel="stylesheet" href="css/style.css">

    <!-- Générateur JS -->
    <script defer src="js/generator.js"></script>
</head>
<body>

<div class="container">

    <!-- LOGO -->
    <img src="images/logo-adm74.png" alt="ADM 74" class="logo">

    <h2>Coffre-fort numérique</h2>
    <p class="subtitle">
        Centralisation et sécurisation des identifiants
    </p>

    <!-- =======================
         FORMULAIRE D'AJOUT
         ======================= -->
    <form method="POST" action="save_password.php">

        <div class="input-group">
            <label>Service / Application</label>
            <input type="text" name="service" required>
        </div>

        <div class="input-group">
            <label>Identifiant</label>
            <input type="text" name="login" required>
        </div>

        <div class="input-group">
            <label>Mot de passe</label>
            <input type="text" name="password" id="password" required>
        </div>

        <!-- GÉNÉRATEUR -->
        <div class="generator">
            <strong>Générateur de mot de passe</strong>

            <label>
                Longueur :
                <span id="lengthValue">12</span>
            </label>

            <input
                type="range"
                id="length"
                min="8"
                max="24"
                value="12"
            >

            <div class="checkboxes">
                <label>
                    <input type="checkbox" id="upper" checked>
                    Majuscules
                </label>
                <label>
                    <input type="checkbox" id="numbers" checked>
                    Chiffres
                </label>
                <label>
                    <input type="checkbox" id="symbols" checked>
                    Symboles
                </label>
            </div>

            <button
                type="button"
                class="secondary"
                onclick="generatePassword()"
            >
                Générer
            </button>
        </div>

        <button type="submit">
            Enregistrer
        </button>

    </form>

    <!-- =======================
         LISTE DES MOTS DE PASSE
         ======================= -->
    <h3>Identifiants enregistrés</h3>

    <?php if (empty($passwords)): ?>
        <p class="empty">
            Aucun mot de passe enregistré.
        </p>
    <?php endif; ?>

    <?php foreach ($passwords as $p): ?>
        <?php $clearPassword = decryptPassword($p['password']); ?>

        <div class="card">
            <strong><?= htmlspecialchars($p['service']) ?></strong>

            <div>
                <span class="label">Identifiant :</span>
                <?= htmlspecialchars($p['login']) ?>
            </div>

            <div class="password-line">
                <span class="label">Mot de passe :</span>

                <span class="password-hidden">
                    ••••••••
                </span>

                <span class="password-clear hidden">
                    <?= htmlspecialchars($clearPassword) ?>
                </span>

                <button
                    type="button"
                    class="eye"
                    onclick="togglePassword(this)"
                >
                    👁
                </button>
            </div>
        </div>
    <?php endforeach; ?>

    <!-- DÉCONNEXION -->
    <a href="logout.php">
        <button class="danger">
            Déconnexion
        </button>
    </a>

</div>

<!-- =======================
     SCRIPT AFFICHAGE
     ======================= -->
<script>
function togglePassword(button) {
    const container = button.parentElement;

    const hidden = container.querySelector('.password-hidden');
    const clear = container.querySelector('.password-clear');

    hidden.classList.toggle('hidden');
    clear.classList.toggle('hidden');
}
</script>

<script>
// Déconnexion automatique après 15 secondes
setTimeout(function() {
    window.location.href = 'auto_logout.php';
}, 15000000); // 15000 ms = 15 secondes
</script>


</body>
</html>

