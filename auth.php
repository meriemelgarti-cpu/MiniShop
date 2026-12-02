<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function verifierConnexion() {
    if (!isset($_SESSION['utilisateur'])) {
        header("Location: login.php");
        exit();
    }
}

function verifierAdmin() {
    verifierConnexion();

    if ($_SESSION['utilisateur']['role'] !== 'admin') {
        header("Location: index.php");
        exit();
    }
}
