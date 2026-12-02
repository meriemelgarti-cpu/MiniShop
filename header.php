<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "functions.php";

// Lire le thème sauvegardé dans le cookie
$theme = $_COOKIE['minishop_theme'] ?? 'light';

if (!in_array($theme, ['light', 'dark'], true)) {
    $theme = 'light';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MiniShop</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="<?= htmlspecialchars($theme) ?>">

<header>
    <h1>MiniShop</h1>

    <nav>
        <a href="index.php">Accueil</a>
        <a href="cart.php">Panier</a>

        <?php if (utilisateurConnecte()): ?>
            <a href="orders.php">Mes commandes</a>

            <?php if (estAdmin()): ?>
                <a href="admin.php">Administration</a>
            <?php endif; ?>

            <a href="logout.php">Déconnexion</a>
        <?php else: ?>
            <a href="login.php">Connexion</a>
            <a href="register.php">Inscription</a>
        <?php endif; ?>

        <button type="button" id="themeToggle">
            <?= $theme === "dark" ? "Mode clair" : "Mode sombre" ?>
        </button>
    </nav>
</header>

<main>


<script>
document.getElementById("themeToggle").addEventListener("click", function () {

    const body = document.body;

    let newTheme;

    if (body.classList.contains("dark")) {
        newTheme = "light";
    } else {
        newTheme = "dark";
    }

    // Changer le thème
    body.classList.remove("light", "dark");
    body.classList.add(newTheme);

    // Sauvegarder le choix dans Cookie
    document.cookie = "minishop_theme=" + newTheme +
        "; max-age=2592000; path=/; SameSite=Lax";

    // Changer le texte du bouton
    this.textContent =
        newTheme === "dark" ? "Mode clair" : "Mode sombre";

});
</script>

