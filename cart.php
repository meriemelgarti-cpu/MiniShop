<?php
require_once "config/db.php";
require_once "functions.php";
require_once "auth.php";
verifierConnexion();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["panier"])) {
    $_SESSION["panier"] = [];
}

// Modifier la quantité
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "modifier") {
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
        $quantite = filter_input(
            INPUT_POST,
            "quantite",
            FILTER_VALIDATE_INT
        );

        if ($id && $quantite && $quantite >= 1 && $quantite <= 99) {
            if (isset($_SESSION["panier"][$id])) {
                $_SESSION["panier"][$id] = $quantite;
            }
        }
    }
//Supprimer un produit du panier 
    if ($action === "supprimer") {
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

        if ($id) {
            unset($_SESSION["panier"][$id]);
        }
    }
//vide panier
    if ($action === "vider") {
        $_SESSION["panier"] = [];
    }

    header("Location: cart.php");
    exit();
}

$panier = $_SESSION["panier"];
$produits = [];
$total = 0;

if (!empty($panier)) {
    $ids = array_keys($panier);
    $placeholders = implode(",", array_fill(0, count($ids), "?"));

    $stmt = $pdo->prepare(
        "SELECT * FROM produits WHERE id IN ($placeholders)"
    );
    $stmt->execute($ids);
    $produits = $stmt->fetchAll();
}

require_once "header.php";
?>

<h2>Mon panier</h2>

<?php if (empty($produits)): ?>
    <p>Votre panier est vide.</p>
<?php else: ?>

<table>
    <thead>
        <tr>
            <th>Produit</th>
            <th>Prix unitaire</th>
            <th>Quantité</th>
            <th>Sous-total</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($produits as $produit): ?>
            <?php
            $id = (int)$produit["id"];
            $quantite = (int)$panier[$id];
            $sousTotal = $produit["prix"] * $quantite;
            $total += $sousTotal;
            ?>

            <tr>
                <td><?= e($produit["nom"]) ?></td>

                <td><?= e(formaterPrix($produit["prix"])) ?></td>

                <td>
                    <form method="POST">
                        <input type="hidden" name="action" value="modifier">
                        <input type="hidden" name="id" value="<?= $id ?>">
                        <input
                            type="number"
                            name="quantite"
                            value="<?= $quantite ?>"
                            min="1"
                            max="99"
                            required
                        >
                        <button type="submit">Modifier</button>
                    </form>
                </td>

                <td><?= e(formaterPrix($sousTotal)) ?></td>

                <td>
                    <form method="POST">
                        <input type="hidden" name="action" value="supprimer">
                        <input type="hidden" name="id" value="<?= $id ?>">
                        <button type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h3>Total : <?= e(formaterPrix($total)) ?></h3>

<form method="POST">
    <input type="hidden" name="action" value="vider">
    <button type="submit">Vider le panier</button>
</form>

<a href="checkout.php">Passer la commande</a>

<?php endif; ?>

<?php require_once "footer.php"; 
?>
