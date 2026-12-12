<?php
session_start();
require 'config/db.php';   // PDO ដូច login.php

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$id = $_POST['id'] ?? '';

if ($id === '' || !isset($_SESSION['cart'][$id])) {
    echo json_encode(['success' => false, 'message' => 'Product not found in cart']);
    exit;
}

// លុបចេញពី session
unset($_SESSION['cart'][$id]);

// លុបចេញពី database ផង (បើ login)
if (isset($_SESSION['user_id'])) {
    $conn->prepare('DELETE FROM cart WHERE user_id = ? AND product_id = ?')
         ->execute([(int) $_SESSION['user_id'], (int) $id]);
}

// គណនាចំនួន និងតម្លៃសរុបឡើងវិញ
$cartCount = 0;
$total = 0;

foreach ($_SESSION['cart'] ?? [] as $item) {
    $qty = (int) ($item['quantity'] ?? 0);
    $cartCount += $qty;
    $total += (float) ($item['price'] ?? 0) * $qty;
}

echo json_encode([
    'success'   => true,
    'cartCount' => $cartCount,
    'total'     => number_format($total, 2, '.', ''),
    'cart'      => array_values($_SESSION['cart'] ?? [])
]);
exit;


