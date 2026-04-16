<?php
session_start();
require_once 'config/db.php';

// Vérifier que le formulaire est rempli
if (!empty($_POST['username']) && !empty($_POST['password'])) {

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$_POST['username']]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'], $user['password'])) {

        // Créer session SSO
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role_id']  = $user['role_id'];
        $_SESSION['last_activity'] = time();

        // Pages autorisées
        $allowed_pages = ['dashboard.php', 'coffre-fort.php', 'tickets_admin.php', 'select_app.php'];

        // Page de redirection
        $redirect = $_POST['redirect'] ?? 'select_app.php'; // <-- par défaut, choix applicatif

        if (!in_array($redirect, $allowed_pages)) {
            $redirect = 'select_app.php';
        }

        header("Location: $redirect");
        exit();

    } else {
        header("Location: index.php?error=1");
        exit();
    }

} else {
    header("Location: index.php?error=1");
    exit();
}
?>
