<?php
require_once __DIR__ . '/includes/functions.php';
$db = get_db();

$slug = $_GET['slug'] ?? '';
$stmt = $db->prepare("SELECT * FROM products WHERE slug = ?");
$stmt->execute([$slug]);
$product = $stmt->fetch();

if (!$product) {
    http_response_code(404);
    $pageTitle = 'Produit introuvable';
    require __DIR__ . '/includes/header.php';
    echo '<div class="wrap"><div class="empty-state"><div class="glyph">🧭</div><h2>Cette pièce n\'existe pas (ou plus).</h2><p><a href="/index.php" class="btn secondary" style="margin-top:16px;">Retour au catalogue</a></p></div></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$sizeStmt = $db->prepare("SELECT * FROM product_sizes WHERE product_id = ? ORDER BY id");
$sizeStmt->execute([$product['id']]);
$sizes = $sizeStmt->fetchAll();

$pageTitle = $product['name'];
require __DIR__ . '/includes/header.php';
?>

<div class="wrap">
    <div class="product-detail">
        <div class="visual-large"><?= e($product['image_emoji']) ?></div>

        <div class="detail-panel">
            <span class="eyebrow mono"><?= e($product['sku']) ?></span>
            <h1><?= e($product['name']) ?></h1>
            <div class="price mono"><?= format_price($product['price_cents']) ?></div>

            <?php if (isset($_GET['added'])): ?>
                <div class="alert success">Ajouté au panier. <a href="/cart.php" style="text-decoration:underline">Voir le panier →</a></div>
            <?php endif; ?>

            <p class="description"><?= e($product['description']) ?></p>

            <div class="spec-row"><span class="label">Matière</span><span><?= e($product['material']) ?></span></div>
            <div class="spec-row"><span class="label">Coloris</span><span><?= e($product['color']) ?></span></div>
            <div class="spec-row"><span class="label">Disponibilité</span><span><?= $product['stock'] > 0 ? 'En stock' : 'Épuisé' ?></span></div>

            <form method="post" action="/cart-add.php">
                <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                <input type="hidden" name="redirect" value="/product.php?slug=<?= e($product['slug']) ?>">

                <div class="size-select">
                    <?php foreach ($sizes as $s): ?>
                        <label>
                            <input type="radio" name="size" value="<?= e($s['size']) ?>" <?= $s === $sizes[0] ? 'checked' : '' ?> required>
                            <span><?= e($s['size']) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>

                <div class="qty-row">
                    <label for="qty" class="mono" style="font-size:13px;color:var(--stone)">Quantité</label>
                    <input type="number" id="qty" name="qty" value="1" min="1" max="10">
                </div>

                <button type="submit" class="btn full" <?= $product['stock'] <= 0 ? 'disabled' : '' ?>>
                    Ajouter au panier
                </button>
            </form>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
