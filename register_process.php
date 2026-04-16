<?php
require 'config/db.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: register.php");
    exit();
}


if (empty($_POST['username']) || empty($_POST['password'])) {
    header("Location: register.php?error=empty_fields");
    exit();
}


$username = trim($_POST['username']);
$password = $_POST['password'];


if (
    strlen($password) < 8 ||
    !preg_match('/[A-Z]/', $password) ||
    !preg_match('/[a-z]/', $password) ||
    !preg_match('/[0-9]/', $password) ||
    !preg_match('/[\W]/', $password)
) {
    header("Location: register.php?error=weak_password");
    exit();
}


$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$username]);

if ($stmt->fetch()) {
    header("Location: register.php?error=user_exists");
    exit();
}


$hashedPassword = password_hash($password, PASSWORD_DEFAULT);


try {
    $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->execute([$username, $hashedPassword]);

} catch (Exception $e) {
    header("Location: register.php?error=server_error");
    exit();
}


header("Location: index.php?success=1");
exit();