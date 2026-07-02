<?php
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = (int)($_POST['product_id'] ?? 0);
    $size = trim($_POST['size'] ?? '');
    $qty = max(1, min(10, (int)($_POST['qty'] ?? 1)));
    $redirect = $_POST['redirect'] ?? '/index.php';

    if ($productId > 0 && $size !== '') {
        cart_add($productId, $size, $qty);
    }

    header('Location: ' . $redirect . (str_contains($redirect, '?') ? '&' : '?') . 'added=1');
    exit;
}

header('Location: /index.php');
exit;
