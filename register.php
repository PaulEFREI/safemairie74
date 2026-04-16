<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un compte | SafeMairie 74</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <img src="images/logo-adm74.png" alt="ADM 74" class="logo">

    <h2>Création de compte</h2>

    
    <?php if (isset($_GET['error'])): ?>

        <?php if ($_GET['error'] === 'weak_password'): ?>
            <div class="error">
                ⚠️ Mot de passe trop faible<br>
                (8 caractères, majuscule, minuscule, chiffre et symbole obligatoires)
            </div>
        <?php endif; ?>

        <?php if ($_GET['error'] === 'user_exists'): ?>
            <div class="error">
                ⚠️ Nom d'utilisateur déjà utilisé
            </div>
        <?php endif; ?>

        <?php if ($_GET['error'] === 'empty_fields'): ?>
            <div class="error">
                ⚠️ Tous les champs doivent être remplis
            </div>
        <?php endif; ?>

        <?php if ($_GET['error'] === 'server_error'): ?>
            <div class="error">
                ⚠️ Erreur serveur, veuillez réessayer
            </div>
        <?php endif; ?>

    <?php endif; ?>

    
    <form action="register_process.php" method="POST">

        <div class="input-group">
            <label>Nom d'utilisateur</label>
            <input type="text" name="username" required>
        </div>

        <div class="input-group">
            <label>Mot de passe</label>
            <input type="password" name="password" id="password" required>

            
            <ul id="password-rules">
                <li id="length">❌ 8 caractères minimum</li>
                <li id="upper">❌ Une majuscule</li>
                <li id="lower">❌ Une minuscule</li>
                <li id="number">❌ Un chiffre</li>
                <li id="special">❌ Un caractère spécial</li>
            </ul>
        </div>

        <button type="submit">Créer le compte</button>
    </form>

    <a href="index.php">
        <button type="button" class="secondary">Retour à la connexion</button>
    </a>

</div>


<script>
const password = document.getElementById("password");

const rules = {
    length: document.getElementById("length"),
    upper: document.getElementById("upper"),
    lower: document.getElementById("lower"),
    number: document.getElementById("number"),
    special: document.getElementById("special")
};

password.addEventListener("input", function () {
    const v = password.value;

    update(rules.length, v.length >= 8);
    update(rules.upper, /[A-Z]/.test(v));
    update(rules.lower, /[a-z]/.test(v));
    update(rules.number, /[0-9]/.test(v));
    update(rules.special, /[\W]/.test(v));
});

function update(el, ok) {
    if (ok) {
        el.textContent = "✅ " + el.textContent.slice(2);
        el.style.color = "green";
    } else {
        el.textContent = "❌ " + el.textContent.slice(2);
        el.style.color = "red";
    }
}
</script>

</body>
</html>