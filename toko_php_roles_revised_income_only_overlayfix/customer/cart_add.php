<?php
require_once __DIR__ . '/../config/config.php';
require_role('customer');

$pid = (int)($_POST['product_id'] ?? 0);
if ($pid <= 0) { header('Location: ' . base_url('customer/shop.php')); exit; }

$stmt = mysqli_prepare($conn, "SELECT id, name, price FROM products WHERE id=? AND status='active' LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $pid);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$p = mysqli_fetch_assoc($res);

if (!$p) { flash_set('ok', 'Produk tidak ditemukan.'); header('Location: ' . base_url('customer/shop.php')); exit; }

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
if (!isset($_SESSION['cart'][$pid])) {
  $_SESSION['cart'][$pid] = ['id'=>$p['id'], 'name'=>$p['name'], 'price'=>(int)$p['price'], 'qty'=>1];
} else {
  $_SESSION['cart'][$pid]['qty'] += 1;
}
flash_set('ok', 'Produk ditambahkan ke keranjang.');
header('Location: ' . base_url('customer/shop.php'));
exit;
