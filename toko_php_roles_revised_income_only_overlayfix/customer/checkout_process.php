<?php
require_once __DIR__ . '/../config/config.php';
require_role('customer');

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
  flash_set('err', 'Keranjang kosong.');
  header('Location: ' . base_url('customer/checkout.php'));
  exit;
}

$customer_name = trim($_POST['customer_name'] ?? '');
$customer_phone = trim($_POST['customer_phone'] ?? '');

if ($customer_name === '' || $customer_phone === '') {
  flash_set('err', 'Nama dan WhatsApp wajib diisi.');
  header('Location: ' . base_url('customer/checkout.php'));
  exit;
}

$total = 0;
foreach ($cart as $it) { $total += ((int)$it['price']) * ((int)$it['qty']); }

// create order
$uid = (int)($_SESSION['user']['id'] ?? 0);

// Ensure orders table exists (avoid fatal)
$chk = mysqli_query($conn, "SHOW TABLES LIKE 'orders'");
if (!$chk || mysqli_num_rows($chk) == 0) {
  flash_set('err', 'Tabel orders belum ada. Jalankan SQL di sql/schema_extra.sql dulu.');
  header('Location: ' . base_url('customer/checkout.php'));
  exit;
}

$stmt = mysqli_prepare($conn, "INSERT INTO orders (user_id, customer_name, customer_phone, total, status) VALUES (?,?,?,?, 'WAITING_PAYMENT')");
mysqli_stmt_bind_param($stmt, "issi", $uid, $customer_name, $customer_phone, $total);
$ok = mysqli_stmt_execute($stmt);

if (!$ok) {
  flash_set('err', 'Gagal membuat pesanan: ' . mysqli_error($conn));
  header('Location: ' . base_url('customer/checkout.php'));
  exit;
}

$order_id = mysqli_insert_id($conn);

// items
$chk2 = mysqli_query($conn, "SHOW TABLES LIKE 'order_items'");
if (!$chk2 || mysqli_num_rows($chk2) == 0) {
  flash_set('err', 'Tabel order_items belum ada. Jalankan SQL di sql/schema_extra.sql dulu.');
  header('Location: ' . base_url('customer/checkout.php'));
  exit;
}

$stmt2 = mysqli_prepare($conn, "INSERT INTO order_items (order_id, product_id, product_name, price, qty, subtotal) VALUES (?,?,?,?,?,?)");
foreach ($cart as $it) {
  $pid = (int)$it['id'];
  $name = (string)$it['name'];
  $price = (int)$it['price'];
  $qty = (int)$it['qty'];
  $sub = $price * $qty;
  mysqli_stmt_bind_param($stmt2, "iisiii", $order_id, $pid, $name, $price, $qty, $sub);
  mysqli_stmt_execute($stmt2);
}

// clear cart
unset($_SESSION['cart']);

header('Location: ' . base_url('customer/order_success.php?id=' . $order_id));
exit;
