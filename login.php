<?php
require_once "config/db.php";
require_once "functions.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$erreur = "";

// Lire l'email enregistré dans le cookie
$emailSauvegarde = $_COOKIE["remember_email"] ?? "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $remember = isset($_POST["remember_email"]);

    $stmt = $pdo->prepare(
        "SELECT * FROM utilisateurs WHERE email = ?"
    );
    $stmt->execute([$email]);

    $utilisateur = $stmt->fetch();

    if ($utilisateur && password_verify(
        $password,
        $utilisateur["mot_de_passe"]
    )) {
        session_regenerate_id(true);

        $_SESSION["utilisateur"] = [
            "id" => $utilisateur["id"],
            "nom" => $utilisateur["nom"],
            "email" => $utilisateur["email"],
            "role" => $utilisateur["role"]
        ];

        // Enregistrer ou supprimer le cookie
        if ($remember) {
            setcookie("remember_email", $email, [
                "expires" => time() + (30 * 24 * 60 * 60),
                "path" => "/",
                "httponly" => true,
                "samesite" => "Lax"
            ]);
        } else {
            setcookie("remember_email", "", [
                "expires" => time() - 3600,
                "path" => "/",
                "httponly" => true,
                "samesite" => "Lax"
            ]);
        }

        header("Location: index.php");
        exit();
    } else {
        $erreur = "Email ou mot de passe incorrect.";
    }
}

require_once "header.php";
?>

<h2>Connexion</h2>

<?php if ($erreur): ?>
    <p class="erreur"><?= e($erreur) ?></p>
<?php endif; ?>

<form method="POST">

    <label>Email :</label>
    <input
        type="email"
        name="email"
        value="<?= e($_POST["email"] ?? $emailSauvegarde) ?>"
        required
    >

    <label>Mot de passe :</label>
    <input type="password" name="password" required>

    <div class="remember-me">
    <input
        type="checkbox"
        id="remember_email"
        name="remember_email"
        <?= $emailSauvegarde !== "" ? "checked" : "" ?>
    >

    <label for="remember_email">
        Se souvenir de mon email
    </label>
    </div>
    <button type="submit">Se connecter</button>

</form>

<?php require_once "footer.php"; 
?>
