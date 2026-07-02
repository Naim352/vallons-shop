<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($pageTitle) ? e($pageTitle) . ' — ' . SITE_NAME : SITE_NAME ?></title>
<link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header class="site-header">
    <div class="wrap">
        <a href="/index.php" class="logo">VALL<span>O</span>NS</a>
        <nav class="main-nav">
            <a href="/index.php">Catalogue</a>
            <a href="/index.php?cat=manteaux">Manteaux</a>
            <a href="/index.php?cat=pulls">Pulls</a>
            <a href="/index.php?cat=chemises">Chemises</a>
            <a href="/cart.php" class="cart-badge">Panier <span class="count"><?= cart_count() ?></span></a>
        </nav>
    </div>
</header>
