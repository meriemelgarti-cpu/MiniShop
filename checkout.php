<?php
require_once "config/db.php";
require_once "auth.php";
require_once "functions.php";

verifierConnexion();

$panier = $_SESSION["panier"] ?? [];

if (empty($panier)) {
    header("Location: cart.php");
    exit();
}

// Récupérer les produits depuis la base
$ids = array_keys($panier);
$placeholders = implode(",", array_fill(0, count($ids), "?"));

$stmt = $pdo->prepare(
    "SELECT * FROM produits WHERE id IN ($placeholders)"
);
$stmt->execute($ids);
$produits = $stmt->fetchAll();

if (count($produits) !== count($panier)) {
    die("Un produit du panier n'existe plus.");
}

$total = 0;

foreach ($produits as $produit) {
    $id = (int)$produit["id"];
    $quantite = (int)$panier[$id];

    if ($quantite < 1 || $quantite > 99) {
        die("Quantité invalide.");
    }

    $total += $produit["prix"] * $quantite;
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        "INSERT INTO commandes (utilisateur_id, total)
         VALUES (?, ?)"
    );

    $stmt->execute([
        $_SESSION["utilisateur"]["id"],
        $total
    ]);

    $commandeId = $pdo->lastInsertId();

    $stmtLigne = $pdo->prepare(
        "INSERT INTO lignes_commande
        (commande_id, produit_id, quantite, prix_unitaire)
        VALUES (?, ?, ?, ?)"
    );

    foreach ($produits as $produit) {
        $id = (int)$produit["id"];

        $stmtLigne->execute([
            $commandeId,
            $id,
            $panier[$id],
            $produit["prix"]
        ]);
    }

    $pdo->commit();

    $_SESSION["panier"] = [];

    header("Location: orders.php?success=1");
    exit();

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    die("Erreur lors de la commande. Veuillez réessayer.");
}
