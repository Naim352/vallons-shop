<?php
require_once __DIR__ . '/includes/functions.php';
$db = get_db();

// Traitement des mises à jour de quantité / suppression
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['remove_key'])) {
        cart_remove($_POST['remove_key']);
    } elseif (isset($_POST['action']) && $_POST['action'] === 'update') {
        foreach ($_POST['qty'] ?? [] as $key => $qty) {
            cart_set_qty($key, max(0, (int)$qty));
        }
    }
    header('Location: /cart.php');
    exit;
}

$details = cart_details($db);
$total = cart_total_cents($details);

$pageTitle = 'Panier';
require __DIR__ . '/includes/header.php';
?>

<div class="wrap">
    <div class="page-title">
        <span class="eyebrow">Étape 1 sur 2</span>
        <h1>Votre panier</h1>
    </div>

    <?php if (empty($details)): ?>
        <div class="empty-state">
            <div class="glyph">🧺</div>
            <h2>Le panier est vide.</h2>
            <p style="margin-top:10px"><a href="/index.php" class="btn secondary">Parcourir le catalogue</a></p>
        </div>
    <?php else: ?>
        <form method="post" action="/cart.php">
            <input type="hidden" name="action" value="update">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Article</th>
                        <th>Taille</th>
                        <th>Prix</th>
                        <th>Qté</th>
                        <th>Sous-total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($details as $line): ?>
                    <tr>
                        <td>
                            <div class="cart-line-product">
                                <div class="emoji"><?= e($line['product']['image_emoji']) ?></div>
                                <div>
                                    <div class="name"><?= e($line['product']['name']) ?></div>
                                    <div class="meta mono"><?= e($line['product']['sku']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td><?= e($line['size']) ?></td>
                        <td class="mono"><?= format_price($line['product']['price_cents']) ?></td>
                        <td>
                            <input type="number" name="qty[<?= e($line['key']) ?>]" value="<?= (int)$line['qty'] ?>" min="0" max="10">
                        </td>
                        <td class="mono"><?= format_price($line['line_total_cents']) ?></td>
                        <td>
                            <button type="submit" name="remove_key" value="<?= e($line['key']) ?>" formnovalidate class="remove-link">Retirer</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <button type="submit" class="btn secondary">Mettre à jour les quantités</button>
        </form>

        <div class="cart-summary">
            <div class="row"><span>Sous-total</span><span class="mono"><?= format_price($total) ?></span></div>
            <div class="row"><span>Livraison</span><span class="mono">Offerte</span></div>
            <div class="row total"><span>Total</span><span class="mono"><?= format_price($total) ?></span></div>
            <a href="/checkout.php" class="btn full" style="margin-top:20px;">Passer commande</a>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
