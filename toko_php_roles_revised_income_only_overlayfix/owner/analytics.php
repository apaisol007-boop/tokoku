<?php
require_once __DIR__ . '/../config/config.php';
require_role('owner');

$stats = [
  'orders_total' => 0,
  'orders_waiting' => 0,
  'orders_paid' => 0,
  'revenue_paid' => 0
];

$r = mysqli_query($conn, "SELECT COUNT(*) c FROM orders");
if ($r) $stats['orders_total'] = (int)mysqli_fetch_assoc($r)['c'];
$r = mysqli_query($conn, "SELECT COUNT(*) c FROM orders WHERE status='WAITING_PAYMENT'");
if ($r) $stats['orders_waiting'] = (int)mysqli_fetch_assoc($r)['c'];
$r = mysqli_query($conn, "SELECT COUNT(*) c, COALESCE(SUM(total),0) s FROM orders WHERE status='PAID'");
if ($r) { $row=mysqli_fetch_assoc($r); $stats['orders_paid']=(int)$row['c']; $stats['revenue_paid']=(int)$row['s']; }

// Top products (by qty)
$top = [];
$q = mysqli_query($conn, "SELECT product_name, SUM(qty) AS qty_sum, SUM(subtotal) AS subtotal_sum
  FROM order_items GROUP BY product_name ORDER BY qty_sum DESC LIMIT 10");
if ($q) { while ($row=mysqli_fetch_assoc($q)) $top[] = $row; }

include __DIR__ . '/../partials/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Analisis Pesanan</h3>
  <a class="btn btn-outline-secondary" href="<?php echo h(base_url('owner/dashboard.php')); ?>">Kembali</a>
</div>

<div class="row g-3">
  <div class="col-md-3">
    <div class="card shadow-sm"><div class="card-body">
      <div class="text-muted small">Total Pesanan</div>
      <div class="fs-3 fw-bold"><?php echo (int)$stats['orders_total']; ?></div>
    </div></div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm"><div class="card-body">
      <div class="text-muted small">Menunggu Bayar</div>
      <div class="fs-3 fw-bold"><?php echo (int)$stats['orders_waiting']; ?></div>
    </div></div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm"><div class="card-body">
      <div class="text-muted small">Sudah Bayar</div>
      <div class="fs-3 fw-bold"><?php echo (int)$stats['orders_paid']; ?></div>
    </div></div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm"><div class="card-body">
      <div class="text-muted small">Pendapatan (PAID)</div>
      <div class="fs-5 fw-bold"><?php echo h($CURRENCY_PREFIX . number_format((int)$stats['revenue_paid'])); ?></div>
    </div></div>
  </div>
</div>

<div class="card shadow-sm mt-3">
  <div class="card-body">
    <h5 class="mb-3">Top Produk (berdasarkan jumlah dibeli)</h5>
    <div class="table-responsive">
      <table class="table align-middle">
        <thead><tr><th>Produk</th><th>Qty</th><th>Omzet</th></tr></thead>
        <tbody>
          <?php foreach ($top as $t): ?>
            <tr>
              <td><?php echo h($t['product_name']); ?></td>
              <td class="fw-semibold"><?php echo (int)$t['qty_sum']; ?></td>
              <td><?php echo h($CURRENCY_PREFIX . number_format((int)$t['subtotal_sum'])); ?></td>
            </tr>
          <?php endforeach; ?>
          <?php if (count($top)===0): ?>
            <tr><td colspan="3" class="text-muted">Belum ada data item pesanan.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
