<?php
require_once "config/db.php";
require_once "functions.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$recherche = trim($_GET["q"] ?? "");

if ($recherche !== "") {
    $stmt = $pdo->prepare(
        "SELECT * FROM produits
         WHERE nom LIKE ? OR description LIKE ?
         ORDER BY id DESC"
    );

    $mot = "%" . $recherche . "%";
    $stmt->execute([$mot, $mot]);
} else {
    $stmt = $pdo->query(
        "SELECT * FROM produits ORDER BY id DESC"
    );
}

$produits = $stmt->fetchAll();

if ($recherche !== "") {
    setcookie("derniere_recherche", $recherche, [
        "expires" => time() + 30 * 24 * 60 * 60,
        "path" => "/",
        "httponly" => true,
        "samesite" => "Lax"
    ]);
}

require_once "header.php";
?>

<h2>Bienvenue dans MiniShop</h2>

<form method="GET">
    <input
        type="search"
        name="q"
        placeholder="Rechercher un produit..."
        value="<?= e($recherche) ?>"
    >
    <button type="submit">Rechercher</button>
</form>

<h2>Nos produits</h2>

<div class="produits">

    <?php foreach ($produits as $produit): ?>

        <div class="produit">

            <!-- Image du produit -->
            <img
                src="<?= e($produit["image"] ?? "images/default.jpg") ?>"
                alt="<?= e($produit["nom"]) ?>"
                class="image-produit"
            >

            <h3><?= e($produit["nom"]) ?></h3>

            <p>
                <?php
                $description = $produit["description"];

                if (mb_strlen($description) > 100) {
                    $description = mb_substr($description, 0, 100) . "…";
                }

                echo e($description);
                ?>
            </p>

            <p class="prix">
                <?= e(formaterPrix($produit["prix"])) ?>
            </p>

            <a href="product.php?id=<?= (int)$produit["id"] ?>">
                Voir le produit
            </a>

        </div>

    <?php endforeach; ?>

    <?php if (empty($produits)): ?>
        <p>Aucun produit trouvé.</p>
    <?php endif; ?>

</div>

<?php
$produitsVus = [];

if (isset($_COOKIE["produits_vus"])) {
    $idsVus = json_decode($_COOKIE["produits_vus"], true);

    if (is_array($idsVus)) {
        $idsVus = array_values(array_filter(
            $idsVus,
            fn($id) => filter_var($id, FILTER_VALIDATE_INT) !== false && (int)$id > 0
        ));

        if (!empty($idsVus)) {
            $placeholders = implode(",", array_fill(0, count($idsVus), "?"));

            $stmtVus = $pdo->prepare(
                "SELECT id, nom, prix FROM produits
                 WHERE id IN ($placeholders)"
            );

            $stmtVus->execute($idsVus);
            $resultats = $stmtVus->fetchAll(PDO::FETCH_ASSOC);

            // Garder l'ordre des produits consultés
            $parId = [];

            foreach ($resultats as $p) {
                $parId[$p["id"]] = $p;
            }

            foreach ($idsVus as $idVu) {
                if (isset($parId[$idVu])) {
                    $produitsVus[] = $parId[$idVu];
                }
            }
        }
    }
}
?>

<section class="derniers-produits">
    <h2>Les 3 derniers produits consultés</h2>

    <?php if (!empty($produitsVus)): ?>
        <div class="produits">
            <?php foreach ($produitsVus as $p): ?>
                <div class="produit">
                    <h3><?= e($p["nom"]) ?></h3>

                    <p>
                        <?= e(formaterPrix($p["prix"])) ?>
                    </p>

                    <a href="product.php?id=<?= (int)$p["id"] ?>">
                        Voir le produit
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>Aucun produit consulté récemment.</p>
    <?php endif; ?>
</section>

<?php require_once "footer.php"; 
?>
