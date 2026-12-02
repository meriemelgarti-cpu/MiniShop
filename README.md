# MiniShop - Application e-commerce (PHP 8 / MySQL / PDO)

Mini-projet PHP 8 - Licence IDAI - Travail individuel
Réalisé par : **El Garti Meriem**

## 1. Présentation

MiniShop est une petite boutique en ligne permettant de consulter des produits,
de les rechercher, de gérer un panier et d'enregistrer des commandes.
Un espace administrateur permet de gérer les produits (ajout, modification, suppression).

## 2. Technologies utilisées

- PHP 8 (sans framework PHP)
- MySQL / MariaDB avec PDO
- HTML5, CSS3, JavaScript
- XAMPP (Apache + MySQL)

## 3. Installation

1. Installer et démarrer **XAMPP** (Apache et MySQL).
2. Copier le dossier `MiniShop` dans `C:\xampp\htdocs`.
3. Ouvrir **phpMyAdmin**.
4. Importer le fichier `minishop.sql` (il crée la base `minishop`, les tables et les données de test).
5. Vérifier la connexion dans `config/db.php` :
   - Serveur : `localhost`
   - Port : `3307`
   - Base : `minishop`
   - Utilisateur : `root`
   - Mot de passe : *(vide)*
6. Ouvrir le navigateur : `http://localhost/MiniShop/`

## 4. Comptes de test

| Rôle           | E-mail                          | Mot de passe          |
|----------------|---------------------------------|-----------------------|
| Administrateur | elgarti.meriem@etu.uae.ac.ma    | `meriem123456789`     |
| Client         | azizmahboub@gmail.com           | `meriem123`           |

## 5. Fonctionnalités réalisées

### Authentification (sessions)
- Inscription (nom, e-mail, mot de passe d'au moins 8 caractères), connexion, déconnexion.
- Mots de passe hachés (`password_hash` / `password_verify`).
- Régénération de l'identifiant de session à la connexion (`session_regenerate_id`).
- Déconnexion : session et cookie de session détruits.
- Pages protégées : panier, commandes (connexion obligatoire), administration (rôle admin).

### Catalogue (PDO + chaînes de caractères)
- Liste des produits lue depuis la base.
- Recherche par mot-clé (insensible à la casse).
- Description raccourcie à 100 caractères suivis de « … ».
- Slug généré automatiquement à partir du nom du produit.
- Prix formatés (ex. `1 250,00 MAD`).

### Gestion des produits (admin)
- Ajouter, modifier et supprimer un produit (CRUD avec requêtes préparées).

### Panier (sessions + tableaux)
- Panier stocké dans `$_SESSION['panier']` : `id_produit => quantité`.
- Ajouter, modifier la quantité, retirer un produit, vider le panier.
- Détail du panier : prix unitaire, quantité, sous-total, total général.
- Validation de la commande avec **transaction PDO** (tables `commandes` et `lignes_commande`), puis vidage du panier.
- Historique des commandes de l'utilisateur.

### Préférences (cookies, 30 jours)
- Thème clair / sombre (cookie `minishop_theme`).
- Dernière recherche (cookie `derniere_recherche`).
- 3 derniers produits consultés (cookie `produits_vus`, encodé en JSON).
- « Se souvenir de mon e-mail » sur la page de connexion (cookie `remember_email`).
- Cookies créés avec `expires`, `path`, `httponly` et `samesite` (sauf le thème, écrit en JavaScript).

## 6. Sécurité

- Requêtes préparées PDO (protection contre les injections SQL).
- Échappement de l'affichage avec `htmlspecialchars` (protection XSS).
- Mots de passe hachés.
- Validation des données (e-mail, quantités, identifiants, prix).
- Prix et totaux recalculés côté serveur à partir de la base lors de la commande.

## 7. Structure du projet

```
MiniShop/
├── config/db.php          Connexion PDO centralisée
├── functions.php          Fonctions utilitaires (e, formaterPrix, genererSlug, ...)
├── auth.php               Protection des pages (connexion / admin)
├── header.php, footer.php Éléments communs des pages
├── index.php              Catalogue, recherche, derniers produits consultés
├── product.php            Fiche produit et ajout au panier
├── cart.php               Panier
├── checkout.php           Validation de la commande (transaction)
├── orders.php             Historique des commandes
├── login.php, register.php, logout.php
├── admin.php, add_product.php, edit_product.php, delete_product.php
├── style.css, images/
├── screenshots/           Captures d'écran du site
└── minishop.sql           Structure + données de test
```

## 8. Captures d'écran

| Page                             | Capture                                          |
|----------------------------------|--------------------------------------------------|
| Accueil (catalogue et recherche) | ![Accueil](screenshots/accueil.png)              |
| Connexion                        | ![Connexion](screenshots/connexion.png)          |
| Inscription                      | ![Inscription](screenshots/inscription.png)      |
| Panier                           | ![Panier](screenshots/panier.png)                |
| Mes commandes                    | ![Mes commandes](screenshots/mes_commandes.png)  |
| Administration                   | ![Administration](screenshots/Administration.png)|
