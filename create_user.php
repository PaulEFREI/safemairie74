<?php
// Mot de passe que tu veux utiliser
$password_plain = "admin123";

// Génère un mot de passe hashé
$password_hashed = password_hash($password_plain, PASSWORD_DEFAULT);

echo "Mot de passe hashé : " . $password_hashed;
?>
