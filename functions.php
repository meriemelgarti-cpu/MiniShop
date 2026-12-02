<?php

function e($texte) {
    return htmlspecialchars(
        (string)$texte,
        ENT_QUOTES,
        'UTF-8'
    );
}

function formaterPrix($prix) {
    return number_format(
        (float)$prix,
        2,
        ',',
        ' '
    ) . ' MAD';
}

function genererSlug($nom) {
    $slug = strtolower(trim($nom));
    $slug = iconv('UTF-8', 'ASCII//TRANSLIT', $slug);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    return trim($slug, '-');
}

function utilisateurConnecte() {
    return isset($_SESSION['utilisateur']);
}

function estAdmin() {
    return utilisateurConnecte()
        && $_SESSION['utilisateur']['role'] === 'admin';
}
