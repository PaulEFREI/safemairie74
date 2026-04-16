<?php
require 'auth.php'; // vérifier que l'admin est connecté

if ($_SESSION['role_id'] != 1) {
    die("Accès réservé aux administrateurs !");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role_id = $_POST['role_id'];
    $application = $_POST['application'];
    $can_read = isset($_POST['can_read']) ? 1 : 0;
    $can_write = isset($_POST['can_write']) ? 1 : 0;

    $stmt = $pdo->prepare("
        INSERT INTO permissions (role_id, application, can_read, can_write)
        VALUES (?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE can_read=?, can_write=?
    ");
    $stmt->execute([$role_id, $application, $can_read, $can_write, $can_read, $can_write]);
}

// Récupérer les rôles et permissions pour l’affichage
$roles = $pdo->query("SELECT * FROM roles")->fetchAll();
$permissions = $pdo->query("SELECT * FROM permissions")->fetchAll();
?>
