<?php
require_once "config/db.php";
require_once "auth.php";
require_once "functions.php";

verifierConnexion();

$stmt = $pdo->prepare(
    "SELECT * FROM commandes
     WHERE utilisateur_id = ?
     ORDER BY date_commande DESC"
);

$stmt->execute([$_SESSION["utilisateur"]["id"]]);
$commandes = $stmt->fetchAll();

require_once "header.php";
?>

<h2>Mes commandes</h2>

<?php if (isset($_GET["success"])): ?>
    <p class="succes">Votre commande a été enregistrée avec succès.</p>
<?php endif; ?>

<?php if (empty($commandes)): ?>
    <p>Vous n'avez pas encore de commandes.</p>
<?php else: ?>

    <?php foreach ($commandes as $commande): ?>

        <div class="commande">
            <h3>
                Commande numéro #<?= (int)$commande["id"] ?>
            </h3>

            <p>
                Date :
                <?= e($commande["date_commande"]) ?>
            </p>

            <p>
                Total :
                <?= e(formaterPrix($commande["total"])) ?>
            </p>

            <?php
            $stmtLignes = $pdo->prepare(
                "SELECT lc.*, p.nom
                 FROM lignes_commande lc
                 JOIN produits p ON p.id = lc.produit_id
                 WHERE lc.commande_id = ?"
            );

            $stmtLignes->execute([$commande["id"]]);
            $lignes = $stmtLignes->fetchAll();
            ?>

            <ul>
                <?php foreach ($lignes as $ligne): ?>
                    <li>
                        <?= e($ligne["nom"]) ?>
                        - Quantité : <?= (int)$ligne["quantite"] ?>
                        - Prix :
                        <?= e(formaterPrix($ligne["prix_unitaire"])) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

    <?php endforeach; ?>

<?php endif; ?>

<?php require_once "footer.php"; 
?>
