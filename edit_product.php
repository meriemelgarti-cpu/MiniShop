<?php
require_once "config/db.php";
require_once "auth.php";
require_once "functions.php";

verifierAdmin();

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: admin.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
$stmt->execute([$id]);
$produit = $stmt->fetch();

if (!$produit) {
    header("Location: admin.php");
    exit();
}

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
            "SELECT id FROM produits WHERE slug = ? AND id != ?"
        );
        $stmt->execute([$slug, $id]);

        if ($stmt->fetch()) {
            $slug .= "-" . $id;
        }

        $stmt = $pdo->prepare(
            "UPDATE produits
             SET nom = ?, slug = ?, description = ?, prix = ?
             WHERE id = ?"
        );

        $stmt->execute([
            $nom,
            $slug,
            $description,
            $prix,
            $id
        ]);

        header("Location: admin.php");
        exit();
    }
}

require_once "header.php";
?>

<h2>Modifier le produit</h2>

<?php if ($erreur): ?>
    <p class="erreur"><?= e($erreur) ?></p>
<?php endif; ?>

<form method="POST">
    <label>Nom :</label>
    <input
        type="text"
        name="nom"
        value="<?= e($produit["nom"]) ?>"
        required
    >

    <label>Description :</label>
    <textarea name="description" required><?= e($produit["description"]) ?></textarea>

    <label>Prix :</label>
    <input
        type="number"
        name="prix"
        step="0.01"
        min="0"
        value="<?= e($produit["prix"]) ?>"
        required
    >

    <button type="submit">Enregistrer les modifications</button>
</form>

<?php require_once "footer.php"; 
?>
