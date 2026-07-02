<?php
require_once __DIR__ . '/db.php';

/** Formate un prix stocké en centimes vers un affichage lisible, ex: 12900 -> "129,00 €" */
function format_price(int $cents): string {
    return number_format($cents / 100, 2, ',', ' ') . CURRENCY_SUFFIX;
}

/** Retourne le panier courant (tableau associatif "productId:size" => quantité) */
function &cart(): array {
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    return $_SESSION['cart'];
}

function cart_add(int $productId, string $size, int $qty): void {
    $cart = &cart();
    $key = $productId . ':' . $size;
    $cart[$key] = ($cart[$key] ?? 0) + $qty;
}

function cart_set_qty(string $key, int $qty): void {
    $cart = &cart();
    if ($qty <= 0) {
        unset($cart[$key]);
    } else {
        $cart[$key] = $qty;
    }
}

function cart_remove(string $key): void {
    $cart = &cart();
    unset($cart[$key]);
}

function cart_count(): int {
    $total = 0;
    foreach (cart() as $qty) {
        $total += $qty;
    }
    return $total;
}

function cart_clear(): void {
    $_SESSION['cart'] = [];
}

/**
 * Récupère le détail complet du panier (jointure produits) prêt à afficher.
 * Chaque ligne contient : key, product (row), size, qty, line_total_cents
 */
function cart_details(PDO $db): array {
    $cart = cart();
    if (empty($cart)) return [];

    $ids = [];
    foreach (array_keys($cart) as $key) {
        [$pid,] = explode(':', $key, 2);
        $ids[] = (int)$pid;
    }
    $ids = array_unique($ids);
    if (empty($ids)) return [];

    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $db->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $products = [];
    foreach ($stmt->fetchAll() as $row) {
        $products[$row['id']] = $row;
    }

    $details = [];
    foreach ($cart as $key => $qty) {
        [$pid, $size] = explode(':', $key, 2);
        $pid = (int)$pid;
        if (!isset($products[$pid])) continue;
        $product = $products[$pid];
        $details[] = [
            'key' => $key,
            'product' => $product,
            'size' => $size,
            'qty' => $qty,
            'line_total_cents' => $product['price_cents'] * $qty,
        ];
    }
    return $details;
}

function cart_total_cents(array $details): int {
    $total = 0;
    foreach ($details as $line) {
        $total += $line['line_total_cents'];
    }
    return $total;
}

/** Génère une référence de commande lisible, ex: VL-7F3K9A */
function generate_order_ref(): string {
    return 'VL-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
}

function e(?string $str): string {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}
