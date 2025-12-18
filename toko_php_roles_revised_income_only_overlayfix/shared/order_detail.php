<?php
require_once __DIR__ . '/../config/config.php';
require_any_role(['admin','owner']);

$order_id = (int)($_GET['id'] ?? 0);
if ($order_id <= 0) { header('Location: ' . base_url('index.php')); exit; }

$stmt = mysqli_prepare($conn, "SELECT o.*, u.name AS user_name, u.email AS user_email FROM orders o JOIN users u ON u.id=o.user_id WHERE o.id=? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($res);
if (!$order) { header('Location: ' . base_url('index.php')); exit; }

$items = [];
$q = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id=".(int)$order_id." ORDER BY id ASC");
if ($q) { while ($r = mysqli_fetch_assoc($q)) $items[] = $r; }

include __DIR__ . '/../partials/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Detail Pesanan #<?php echo (int)$order_id; ?></h3>
  <a class="btn btn-outline-secondary" href="<?php echo h(base_url(($order['user_email'] ? 'index.php' : 'index.php'))); ?>">Kembali</a>
</div>

<div class="row g-3">
  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="mb-2"><span class="text-muted">User</span><br><b><?php echo h($order['user_email']); ?></b></div>
        <div class="mb-2"><span class="text-muted">Nama Pembeli</span><br><b><?php echo h($order['customer_name']); ?></b></div>
        <div class="mb-2"><span class="text-muted">WhatsApp</span><br><b><?php echo h($order['customer_phone']); ?></b></div>
        <div class="mb-2"><span class="text-muted">Status</span><br><span class="badge bg-warning text-dark"><?php echo h($order['status']); ?></span></div>
        <div class="mb-2"><span class="text-muted">Total</span><br><b><?php echo h($CURRENCY_PREFIX . number_format((int)$order['total'])); ?></b></div>
        <div class="small text-muted">Dibuat: <?php echo h($order['created_at']); ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-7">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="mb-3">Item</h5>
        <ul class="list-group">
          <?php foreach ($items as $it): ?>
            <li class="list-group-item d-flex justify-content-between">
              <span><?php echo h($it['product_name']); ?> <span class="text-muted">(<?php echo (int)$it['qty']; ?>x)</span></span>
              <span class="fw-semibold"><?php echo h($CURRENCY_PREFIX . number_format((int)$it['subtotal'])); ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
