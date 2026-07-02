# VALLONS — boutique e-commerce en PHP

Site e-commerce fonctionnel : catalogue, fiches produits (tailles, stock), panier en session, tunnel de commande avec écriture en base MySQL, page de confirmation, et un mini back-office pour consulter les commandes.

## Prérequis

- PHP 8.0+ avec l'extension `pdo_mysql`
- MySQL ou MariaDB
- Aucun framework, aucune dépendance Composer — du PHP simple, lisible, à modifier librement

## Installation

1. **Créer la base de données** :
   ```bash
   mysql -u root -p < schema.sql
   ```
   Cela crée la base `vallons_shop`, les tables, et insère 8 produits de démonstration avec leurs tailles.

2. **Configurer la connexion** — ouvre `config.php` et renseigne tes identifiants MySQL :
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'vallons_shop');
   define('DB_USER', 'root');
   define('DB_PASS', 'ton_mot_de_passe');
   ```

3. **Lancer le serveur de dev PHP** depuis la racine du projet :
   ```bash
   php -S localhost:8000
   ```
   Puis ouvre `http://localhost:8000` dans le navigateur.

   (En production, pointe simplement le DocumentRoot de ton serveur — Apache/Nginx — vers ce dossier.)

## Structure du projet

```
vallons-shop/
├── config.php              # Identifiants base de données
├── schema.sql               # Schéma + données de démo
├── index.php                 # Catalogue (avec filtre par catégorie)
├── product.php                # Fiche produit (taille, quantité, ajout panier)
├── cart-add.php                # Traite l'ajout au panier (POST)
├── cart.php                     # Panier (modification qté, suppression)
├── checkout.php                  # Formulaire de commande + écriture en base
├── order-confirmation.php         # Page de remerciement / récap commande
├── admin/orders.php                # Liste des commandes reçues (démo, sans auth)
├── includes/
│   ├── db.php                        # Connexion PDO
│   ├── functions.php                  # Panier (session), formatage prix, helpers
│   ├── header.php / footer.php         # Gabarits communs
└── assets/style.css                     # Feuille de style (identité VALLONS)
```

## Comment le panier fonctionne

Le panier est stocké en session PHP (`$_SESSION['cart']`), sous forme `"produit_id:taille" => quantité`. Rien n'est écrit en base tant que la commande n'est pas validée sur `/checkout.php` — à ce moment, une ligne est créée dans `orders` et une ligne par article dans `order_items`, dans une transaction MySQL.

## Pour aller plus loin (non inclus, volontairement, pour rester lisible)

- **Authentification** admin/client (le panel `/admin/orders.php` est ouvert à tous en l'état — à protéger avant toute mise en ligne réelle)
- **Paiement réel** (Stripe, PayPal…) — le tunnel s'arrête à l'enregistrement de la commande
- **Gestion de stock** décrémentée automatiquement à la commande
- **Upload de vraies photos produits** — les emoji sont des espaces réservés visuels, à remplacer par `<img>` pointant vers `/assets/products/`

## Sécurité déjà en place

- Toutes les requêtes SQL utilisent des requêtes préparées PDO (pas d'injection SQL)
- Tous les affichages passent par `e()` (`htmlspecialchars`) contre les failles XSS
- Le formulaire de commande valide nom, e-mail et adresse côté serveur
