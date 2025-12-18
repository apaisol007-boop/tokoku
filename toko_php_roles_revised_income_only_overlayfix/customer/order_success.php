<?php
require_once __DIR__ . '/../config/config.php';
require_role('customer');

$order_id = (int)($_GET['id'] ?? 0);
if ($order_id <= 0) { header('Location: ' . base_url('customer/shop.php')); exit; }

$stmt = mysqli_prepare($conn, "SELECT o.*, u.name AS user_name, u.email AS user_email FROM orders o JOIN users u ON u.id=o.user_id WHERE o.id=? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($res);

if (!$order) { header('Location: ' . base_url('customer/shop.php')); exit; }

$items = [];
$q = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id=" . (int)$order_id . " ORDER BY id ASC");
if ($q) { while ($r = mysqli_fetch_assoc($q)) $items[] = $r; }

$total = (int)$order['total'];

// Build WhatsApp message
$lines = [];
$lines[] = "Halo, saya sudah membuat pesanan.";
$lines[] = "Order ID: #" . $order_id;
$lines[] = "Nama: " . $order['customer_name'];
$lines[] = "No WA: " . $order['customer_phone'];
$lines[] = "Item:";
foreach ($items as $it) {
  $lines[] = "- " . $it['product_name'] . " (" . $it['qty'] . "x) = " . $CURRENCY_PREFIX . number_format((int)$it['subtotal']);
}
$lines[] = "Total: " . $CURRENCY_PREFIX . number_format($total);
$lines[] = "Status: " . $order['status'];
$wa_text = rawurlencode(implode("\n", $lines));
$wa_link = "https://wa.me/" . $WA_NUMBER . "?text=" . $wa_text;

include __DIR__ . '/../partials/header.php';
?>
<h3 class="mb-3">Pembayaran</h3>

<div class="row g-3">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="mb-2">Scan QRIS</h5>
        <div class="bg-white border rounded p-3 d-flex justify-content-center">
          <img src="<?php echo h(base_url('assets/qris.png')); ?>" alt="QRIS" style="max-width:260px; width:100%; height:auto">
        </div>
        <div class="mt-3">
          <div class="fw-semibold">Total bayar</div>
          <div class="fs-4 fw-bold"><?php echo h($CURRENCY_PREFIX . number_format($total)); ?></div>
        </div>
        <div class="alert alert-info mt-3 mb-0">
          Setelah bayar, klik tombol WhatsApp untuk kirim konfirmasi + detail pesanan.
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5>Detail Pesanan #<?php echo (int)$order_id; ?></h5>
        <div class="small text-muted mb-2">Status: <span class="badge bg-warning text-dark"><?php echo h($order['status']); ?></span></div>
        <ul class="list-group mb-3">
          <?php foreach ($items as $it): ?>
            <li class="list-group-item d-flex justify-content-between">
              <span><?php echo h($it['product_name']); ?> <span class="text-muted">(<?php echo (int)$it['qty']; ?>x)</span></span>
              <span class="fw-semibold"><?php echo h($CURRENCY_PREFIX . number_format((int)$it['subtotal'])); ?></span>
            </li>
          <?php endforeach; ?>
          <li class="list-group-item d-flex justify-content-between">
            <span class="fw-bold">Total</span>
            <span class="fw-bold"><?php echo h($CURRENCY_PREFIX . number_format($total)); ?></span>
          </li>
        </ul>

        <a class="btn btn-success w-100" href="<?php echo h($wa_link); ?>" target="_blank">Kirim Konfirmasi via WhatsApp</a>
        <a class="btn btn-outline-secondary w-100 mt-2" href="<?php echo h(base_url('customer/my_orders.php')); ?>">Lihat Pesanan Saya</a>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
