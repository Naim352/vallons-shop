<?php
require_once __DIR__ . '/includes/functions.php';
$db = get_db();

$details = cart_details($db);
if (empty($details)) {
    header('Location: /cart.php');
    exit;
}
$total = cart_total_cents($details);

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['customer_name'] ?? '');
    $email = trim($_POST['customer_email'] ?? '');
    $address = trim($_POST['shipping_address'] ?? '');

    if ($name === '') $errors[] = 'Le nom est requis.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Adresse e-mail invalide.';
    if ($address === '') $errors[] = 'L\'adresse de livraison est requise.';

    if (empty($errors)) {
        try {
            $db->beginTransaction();

            $ref = generate_order_ref();
            $stmt = $db->prepare("INSERT INTO orders (order_ref, customer_name, customer_email, shipping_address, total_cents, status) VALUES (?, ?, ?, ?, ?, 'en attente')");
            $stmt->execute([$ref, $name, $email, $address, $total]);
            $orderId = (int)$db->lastInsertId();

            $itemStmt = $db->prepare("INSERT INTO order_items (order_id, product_id, product_name, size, unit_price_cents, quantity) VALUES (?, ?, ?, ?, ?, ?)");
            foreach ($details as $line) {
                $itemStmt->execute([
                    $orderId,
                    $line['product']['id'],
                    $line['product']['name'],
                    $line['size'],
                    $line['product']['price_cents'],
                    $line['qty'],
                ]);
            }

            $db->commit();
            cart_clear();

            header('Location: /order-confirmation.php?ref=' . urlencode($ref));
            exit;
        } catch (Exception $e) {
            $db->rollBack();
            $errors[] = 'Une erreur est survenue lors de l\'enregistrement de la commande.';
        }
    }
}

$pageTitle = 'Commande';
require __DIR__ . '/includes/header.php';
?>

<div class="wrap">
    <div class="page-title">
        <span class="eyebrow">Étape 2 sur 2</span>
        <h1>Finaliser la commande</h1>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert error">
            <?php foreach ($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="/checkout.php">
        <div class="form-grid">
            <div class="field full">
                <label for="customer_name">Nom complet</label>
                <input type="text" id="customer_name" name="customer_name" value="<?= e($_POST['customer_name'] ?? '') ?>" required>
            </div>
            <div class="field full">
                <label for="customer_email">E-mail</label>
                <input type="email" id="customer_email" name="customer_email" value="<?= e($_POST['customer_email'] ?? '') ?>" required>
            </div>
            <div class="field full">
                <label for="shipping_address">Adresse de livraison</label>
                <textarea id="shipping_address" name="shipping_address" required><?= e($_POST['shipping_address'] ?? '') ?></textarea>
            </div>
        </div>

        <div class="cart-summary" style="margin-left:0;max-width:100%;">
            <?php foreach ($details as $line): ?>
                <div class="row">
                    <span><?= e($line['product']['name']) ?> (<?= e($line['size']) ?>) × <?= (int)$line['qty'] ?></span>
                    <span class="mono"><?= format_price($line['line_total_cents']) ?></span>
                </div>
            <?php endforeach; ?>
            <div class="row total"><span>Total</span><span class="mono"><?= format_price($total) ?></span></div>
        </div>

        <button type="submit" class="btn full" style="margin-top:24px;">Confirmer la commande</button>
        <p style="text-align:center;margin-top:14px;font-size:13px;color:var(--stone)">
            Démo pédagogique — aucun paiement réel n'est traité.
        </p>
    </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
