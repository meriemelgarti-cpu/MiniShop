<?php
require_once "config/db.php";
require_once "functions.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
$stmt->execute([$id]);
$produit = $stmt->fetch();

if (!$produit) {
    header("Location: index.php");
    exit();
}

// Enregistrer les trois derniers produits consultés
$vus = [];

if (isset($_COOKIE["produits_vus"])) {
    $decoded = json_decode($_COOKIE["produits_vus"], true);

    if (is_array($decoded)) {
        $vus = $decoded;
    }
}

$vus = array_values(array_filter(
    $vus,
    fn($item) => (int)$item !== $id
));

array_unshift($vus, $id);
$vus = array_slice($vus, 0, 3);

setcookie("produits_vus", json_encode($vus), [
    "expires" => time() + 30 * 24 * 60 * 60,
    "path" => "/",
    "httponly" => true,
    "samesite" => "Lax"
]);

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $quantite = filter_input(
        INPUT_POST,
        "quantite",
        FILTER_VALIDATE_INT
    );

    if (!$quantite || $quantite < 1 || $quantite > 99) {
        $message = "Quantité invalide.";
    } else {
        if (!isset($_SESSION["panier"])) {
            $_SESSION["panier"] = [];
        }

        $ancienne = $_SESSION["panier"][$id] ?? 0;

        if ($ancienne + $quantite > 99) {
            $message = "Quantité maximale dépassée.";
        } else {
            $_SESSION["panier"][$id] = $ancienne + $quantite;
            header("Location: cart.php");
            exit();
        }
    }
}

require_once "header.php";
?>

<h2><?= e($produit["nom"]) ?></h2>

<p><?= e($produit["description"]) ?></p>

<p class="prix">
    <?= e(formaterPrix($produit["prix"])) ?>
</p>

<?php if ($message): ?>
    <p class="erreur"><?= e($message) ?></p>
<?php endif; ?>

<form method="POST">
    <label>Quantité :</label>
    <input
        type="number"
        name="quantite"
        value="1"
        min="1"
        max="99"
        required
    >

    <button type="submit">Ajouter au panier</button>
</form>

<a href="index.php">Retour aux produits</a>

<?php require_once "footer.php"; 
?>
