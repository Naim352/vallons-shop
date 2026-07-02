<?php
require_once __DIR__ . '/includes/functions.php';
$db = get_db();

$categories = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();

$activeCat = $_GET['cat'] ?? '';
if ($activeCat !== '') {
    $stmt = $db->prepare("SELECT p.* FROM products p JOIN categories c ON c.id = p.category_id WHERE c.slug = ? ORDER BY p.name");
    $stmt->execute([$activeCat]);
} else {
    $stmt = $db->query("SELECT * FROM products ORDER BY created_at DESC");
}
$products = $stmt->fetchAll();

$pageTitle = 'Catalogue';
require __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="wrap">
        <span class="eyebrow">Confection alpine — depuis Grenoble</span>
        <h1>Des vêtements pensés pour<br>durer une décennie, pas une saison.</h1>
        <p>Laines des Alpes, coupes sobres, séries limitées. Vallons habille le quotidien avec ce que la montagne fait de mieux : la résistance tranquille.</p>
    </div>
</section>

<div class="wrap">
    <nav class="filters">
        <a href="/index.php" class="<?= $activeCat === '' ? 'active' : '' ?>">Tout voir</a>
        <?php foreach ($categories as $cat): ?>
            <a href="/index.php?cat=<?= e($cat['slug']) ?>" class="<?= $activeCat === $cat['slug'] ? 'active' : '' ?>">
                <?= e($cat['name']) ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="product-grid">
        <?php foreach ($products as $p): ?>
            <a href="/product.php?slug=<?= e($p['slug']) ?>" class="product-card">
                <div class="product-visual">
                    <span class="tag-hole"></span>
                    <?= e($p['image_emoji']) ?>
                </div>
                <div class="product-info">
                    <div class="sku mono"><?= e($p['sku']) ?></div>
                    <h3><?= e($p['name']) ?></h3>
                    <div class="color"><?= e($p['color']) ?></div>
                    <div class="price"><?= format_price($p['price_cents']) ?></div>
                </div>
            </a>
        <?php endforeach; ?>

        <?php if (empty($products)): ?>
            <p>Aucun produit dans cette catégorie pour le moment.</p>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
