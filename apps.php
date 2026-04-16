<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['sso_user_id'])) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("
    SELECT a.code, a.name
    FROM applications a
    JOIN user_applications ua ON ua.application_id = a.id
    WHERE ua.user_id = ?
");
$stmt->execute([$_SESSION['sso_user_id']]);
$apps = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes applications</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h2>Choisissez une application</h2>

    <?php foreach ($apps as $app): ?>
        <a href="/apps/<?= $app['code'] ?>/index.php">
            <button><?= htmlspecialchars($app['name']) ?></button>
        </a>
    <?php endforeach; ?>

    <a href="logout.php">
        <button class="danger">Déconnexion</button>
    </a>
</div>

</body>
</html>
