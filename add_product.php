<?php
require_once "config/db.php";
require_once "auth.php";
require_once "functions.php";

verifierAdmin();

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST["nom"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $prix = $_POST["prix"] ?? "";

    if ($nom === "" || $description === "" ||
        !is_numeric($prix) || (float)$prix < 0) {
        $erreur = "Veuillez saisir des informations valides.";
    } else {
        $slug = genererSlug($nom);

        $stmt = $pdo->prepare(
            "SELECT id FROM produits WHERE slug = ?"
        );
        $stmt->execute([$slug]);

        if ($stmt->fetch()) {
            $slug .= "-" . uniqid();
        }

        $stmt = $pdo->prepare(
            "INSERT INTO produits (nom, slug, description, prix)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->execute([
            $nom,
            $slug,
            $description,
            $prix
        ]);

        header("Location: admin.php");
        exit();
    }
}

require_once "header.php";
?>

<h2>Ajouter un produit</h2>

<?php if ($erreur): ?>
    <p class="erreur"><?= e($erreur) ?></p>
<?php endif; ?>

<form method="POST">
    <label>Nom du produit :</label>
    <input type="text" name="nom" required>

    <label>Description :</label>
    <textarea name="description" required></textarea>

    <label>Prix (MAD) :</label>
    <input type="number" name="prix" step="0.01" min="0" required>

    <button type="submit">Ajouter</button>
</form>

<?php require_once "footer.php"; 
?>
