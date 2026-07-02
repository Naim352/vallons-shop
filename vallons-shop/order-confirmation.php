<?php
require_once __DIR__ . '/includes/functions.php';
$db = get_db();

$ref = $_GET['ref'] ?? '';
$stmt = $db->prepare("SELECT * FROM orders WHERE order_ref = ?");
$stmt->execute([$ref]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: /index.php');
    exit;
}

$itemsStmt = $db->prepare("SELECT * FROM order_items WHERE order_id = ?");
$itemsStmt->execute([$order['id']]);
$items = $itemsStmt->fetchAll();

$pageTitle = 'Commande confirmée';
require __DIR__ . '/includes/header.php';
?>

<div class="wrap">
    <div class="confirm-box">
        <div class="glyph" style="font-size:48px;">✓</div>
        <h1>Merci, <?= e($order['customer_name']) ?>.</h1>
        <p style="color:var(--stone);margin-top:10px;">Votre commande a bien été enregistrée. Un e-mail de confirmation serait envoyé à <?= e($order['customer_email']) ?> en production.</p>
        <div class="ref"><?= e($order['order_ref']) ?></div>

        <table class="cart-table" style="text-align:left;">
            <thead><tr><th>Article</th><th>Taille</th><th>Qté</th><th>Total</th></tr></thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= e($item['product_name']) ?></td>
                    <td><?= e($item['size']) ?></td>
                    <td><?= (int)$item['quantity'] ?></td>
                    <td class="mono"><?= format_price($item['unit_price_cents'] * $item['quantity']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <p style="font-family:'JetBrains Mono',monospace;font-size:20px;margin-top:10px;">
            Total : <?= format_price($order['total_cents']) ?>
        </p>

        <a href="/index.php" class="btn secondary" style="margin-top:24px;">Retour au catalogue</a>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
