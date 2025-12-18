<?php
require_once __DIR__ . '/../config/config.php';
require_role('customer');

$pid = (int)($_POST['product_id'] ?? 0);
$qty = (int)($_POST['qty'] ?? 1);
if ($pid <= 0) { header('Location: ' . base_url('customer/cart.php')); exit; }
if ($qty < 1) $qty = 1;

if (isset($_SESSION['cart'][$pid])) {
  $_SESSION['cart'][$pid]['qty'] = $qty;
  flash_set('msg', 'Qty diupdate.');
}
header('Location: ' . base_url('customer/cart.php'));
exit;
