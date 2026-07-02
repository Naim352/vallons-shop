<?php
require_once __DIR__ . '/../includes/functions.php';
$db = get_db();

$orders = $db->query("SELECT * FROM orders ORDER BY created_at DESC")->fetchAll();
$pageTitle = 'Commandes (admin)';
require __DIR__ . '/../includes/header.php';
?>
<div class="wrap">
    <div class="page-title">
        <span class="eyebrow">Back-office</span>
        <h1>Commandes reçues</h1>
    </div>

    <table class="cart-table">
        <thead>
            <tr><th>Référence</th><th>Client</th><th>E-mail</th><th>Total</th><th>Statut</th><th>Date</th></tr>
        </thead>
        <tbody>
        <?php foreach ($orders as $o): ?>
            <tr>
                <td class="mono"><?= e($o['order_ref']) ?></td>
                <td><?= e($o['customer_name']) ?></td>
                <td><?= e($o['customer_email']) ?></td>
                <td class="mono"><?= format_price($o['total_cents']) ?></td>
                <td><?= e($o['status']) ?></td>
                <td><?= e($o['created_at']) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($orders)): ?>
            <tr><td colspan="6">Aucune commande pour le moment.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    <p style="color:var(--stone);font-size:13px;margin-top:20px;">
        ⚠️ Page de démo sans authentification — à protéger avant toute mise en production.
    </p>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
