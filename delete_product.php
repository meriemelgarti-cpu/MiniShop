<?php
require_once "config/db.php";
require_once "auth.php";

verifierAdmin();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: admin.php");
    exit();
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if ($id && $id > 0) {
    try {
        $stmt = $pdo->prepare(
            "DELETE FROM produits WHERE id = ?"
        );
        $stmt->execute([$id]);

    } catch (PDOException $e) {
        die("Impossible de supprimer ce produit car il est lié à une commande.");
    }
}

header("Location: admin.php");
exit();
