<?php
require_once "config/db.php";
require_once "auth.php";
require_once "functions.php";

verifierAdmin();

$stmt = $pdo->query("SELECT * FROM produits ORDER BY id DESC");
$produits = $stmt->fetchAll();

require_once "header.php";
?>

<h2>Administration</h2>

<a href="add_product.php" class="bouton">
    Ajouter un produit
</a>

<h3>Liste des produits</h3>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prix</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($produits as $produit): ?>
            <tr>
                <td><?= (int)$produit["id"] ?></td>
                <td><?= e($produit["nom"]) ?></td>
                <td><?= e(formaterPrix($produit["prix"])) ?></td>
                <td>
                    <a href="edit_product.php?id=<?= (int)$produit["id"] ?>">
                        Modifier
                    </a>

                    <form method="POST" action="delete_product.php"
                          onsubmit="return confirm('Supprimer ce produit ?');">
                        <input type="hidden" name="id"
                               value="<?= (int)$produit["id"] ?>">
                        <button type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once "footer.php"; 
?>
