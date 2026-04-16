<?php
session_start();
require 'config/db.php';
require 'config/crypto.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$service = $_POST['service'] ?? '';
$login = $_POST['login'] ?? '';
$password = $_POST['password'] ?? '';

if ($service && $login && $password) {
    $encryptedPassword = encryptPassword($password);

    $stmt = $pdo->prepare(
        "INSERT INTO passwords (service, login, password, user_id)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->execute([
        htmlspecialchars($service),
        htmlspecialchars($login),
        $encryptedPassword,
        $_SESSION['user_id']
    ]);
}

header("Location: dashboard.php");
exit();
