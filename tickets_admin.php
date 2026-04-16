<?php
session_start();
require 'config/db.php';
require 'config/crypto.php';



// Vérifier connexion
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Vérifier rôle admin
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    die("⛔ Accès refusé : réservé aux administrateurs.");
}


if (isset($_POST['action'], $_POST['ticket_id'])) {

    $id = (int) $_POST['ticket_id'];

    // Supprimer ticket
    if ($_POST['action'] === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM tickets WHERE id = ?");
        $stmt->execute([$id]);
    }

    // Modifier statut
    if ($_POST['action'] === 'update_status' && isset($_POST['statut'])) {
        $stmt = $pdo->prepare("UPDATE tickets SET statut = ? WHERE id = ?");
        $stmt->execute([$_POST['statut'], $id]);
    }

    header('Location: tickets_admin.php');
    exit;
}


$stmt = $pdo->query("SELECT * FROM tickets ORDER BY created_at DESC");
$tickets = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration | SafeMairie 74</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <img src="images/logo-adm74.png" class="logo">

    <h2>Centre de support (ADMIN)</h2>
    <p class="subtitle">Gestion des tickets</p>

    
    <?php if (empty($tickets)): ?>
        <p class="empty">Aucun ticket enregistré</p>
    <?php endif; ?>

    
    <?php foreach ($tickets as $t): ?>

        <?php
            $nom     = decryptData($t['nom']);
            $email   = decryptData($t['email']);
            $sujet   = decryptData($t['sujet']);
            $message = decryptData($t['message']);

            $statut = $t['statut'] ?? 'Nouveau';

            switch ($statut) {
                case 'Nouveau':
                    $color = '#007bff';
                    break;
                case 'En cours':
                    $color = '#ff9800';
                    break;
                case 'Traité':
                    $color = '#28a745';
                    break;
                default:
                    $color = '#6c757d';
            }
        ?>

        <div class="card">

            <strong><?= htmlspecialchars($sujet) ?></strong>

            <div>
                <span class="label">Client :</span>
                <?= htmlspecialchars($nom) ?> (<?= htmlspecialchars($email) ?>)
            </div>

            <div>
                <span class="label">Créé le :</span>
                <?= date('d/m/Y H:i', strtotime($t['created_at'])) ?>
            </div>

            <div style="margin: 8px 0;">
                <?= nl2br(htmlspecialchars($message)) ?>
            </div>

           
            <div style="margin-top:10px;">
                <span class="label">Statut :</span>
                <span style="
                    background: <?= $color ?>;
                    color: white;
                    padding: 4px 8px;
                    border-radius: 6px;
                    font-size: 0.85em;
                ">
                    <?= htmlspecialchars($statut) ?>
                </span>
            </div>

            
            <form method="POST" style="margin-top:10px;">
                <input type="hidden" name="ticket_id" value="<?= $t['id'] ?>">
                <input type="hidden" name="action" value="update_status">

                <select name="statut">
                    <option value="Nouveau" <?= $statut=='Nouveau'?'selected':'' ?>>Nouveau</option>
                    <option value="En cours" <?= $statut=='En cours'?'selected':'' ?>>En cours</option>
                    <option value="Traité" <?= $statut=='Traité'?'selected':'' ?>>Traité</option>
                </select>

                <button class="secondary" style="margin-top:8px;">
                    Mettre à jour
                </button>
            </form>

            
            <form method="POST"
                  onsubmit="return confirm('Supprimer ce ticket ?')"
                  style="margin-top:10px;">

                <input type="hidden" name="ticket_id" value="<?= $t['id'] ?>">
                <input type="hidden" name="action" value="delete">

                <button class="danger">
                    Supprimer
                </button>
            </form>

        </div>

    <?php endforeach; ?>

    
    <a href="logout.php">
        <button class="danger">Déconnexion</button>
    </a>

</div>

</body>
</html>