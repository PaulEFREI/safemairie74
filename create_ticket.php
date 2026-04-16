<?php
require 'config/db.php';
require 'config/crypto.php'; // <-- ajout pour le chiffrement

$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("
        INSERT INTO tickets (nom, email, sujet, message, priorite)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        encryptData($_POST['nom']),
        encryptData($_POST['email']),
        encryptData($_POST['sujet']),
        encryptData($_POST['message']),
        $_POST['priorite'] // priorité reste en clair
    ]);

    $success = true;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Support | SafeMairie 74</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <img src="images/logo-adm74.png" class="logo">

    <h2>Demande de support</h2>
    <p class="subtitle">Ouverture d’un ticket d’assistance</p>

    <?php if ($success): ?>
        <div class="success">Votre ticket a bien été créé</div>
    <?php endif; ?>

    <form method="POST">
        <div class="input-group">
            <label>Nom</label>
            <input type="text" name="nom" required>
        </div>

        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="input-group">
            <label>Sujet</label>
            <input type="text" name="sujet" required>
        </div>

        <div class="input-group">
            <label>Priorité</label>
            <select name="priorite" class="input">
                <option>Normale</option>
                <option>Haute</option>
                <option>Basse</option>
            </select>
        </div>

        <div class="input-group">
            <label>Message</label>
            <textarea name="message" rows="5" required></textarea>
        </div>

        <button type="submit">Envoyer le ticket</button>
    </form>
</div>

</body>
</html>
