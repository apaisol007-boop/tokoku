<?php
require_once __DIR__ . '/../config/config.php';
require_role('customer');

$pid = (int)($_POST['product_id'] ?? 0);
if ($pid > 0 && isset($_SESSION['cart'][$pid])) {
  unset($_SESSION['cart'][$pid]);
  flash_set('msg', 'Item dihapus.');
}
header('Location: ' . base_url('customer/cart.php'));
exit;
