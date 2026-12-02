<?php
require_once "config/db.php";
require_once "functions.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST["nom"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($nom === "" || $email === "" || $password === "") {
        $erreur = "Veuillez remplir tous les champs.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Adresse email invalide.";
    } elseif (strlen($password) < 8) {
        $erreur = "Le mot de passe doit contenir au moins 8 caractères.";
    } else {
        $stmt = $pdo->prepare(
            "SELECT id FROM utilisateurs WHERE email = ?"
        );
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $erreur = "Cet email existe déjà.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "INSERT INTO utilisateurs (nom, email, mot_de_passe)
                 VALUES (?, ?, ?)"
            );
            $stmt->execute([$nom, $email, $hash]);

            header("Location: login.php");
            exit();
        }
    }
}

require_once "header.php";
?>

<h2>Créer un compte</h2>

<?php if ($erreur): ?>
    <p class="erreur"><?= e($erreur) ?></p>
<?php endif; ?>

<form method="POST">
    <label>Nom :</label>
    <input type="text" name="nom" required>

    <label>Email :</label>
    <input type="email" name="email" required>

    <label>Mot de passe :</label>
    <input type="password" name="password" required minlength="8">

    <button type="submit">S'inscrire</button>
</form>

<?php require_once "footer.php"; ?>
