<?php
require_once __DIR__ . '/../config/config.php';
require_role('customer');

$uid = (int)($_SESSION['user']['id'] ?? 0);
$orders = [];
$q = mysqli_query($conn, "SELECT * FROM orders WHERE user_id=$uid ORDER BY id DESC");
if ($q) { while ($r = mysqli_fetch_assoc($q)) $orders[] = $r; }

include __DIR__ . '/../partials/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Pesanan Saya</h3>
  <a class="btn btn-outline-secondary" href="<?php echo h(base_url('customer/shop.php')); ?>">Kembali</a>
</div>

<?php if (empty($orders)): ?>
  <div class="alert alert-warning">Belum ada pesanan.</div>
<?php else: ?>
  <div class="card shadow-sm">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table align-middle">
          <thead><tr><th>ID</th><th>Total</th><th>Status</th><th>Tanggal</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($orders as $o): ?>
              <tr>
                <td>#<?php echo (int)$o['id']; ?></td>
                <td><?php echo h($CURRENCY_PREFIX . number_format((int)$o['total'])); ?></td>
                <td><?php echo h($o['status']); ?></td>
                <td class="text-muted small"><?php echo h($o['created_at']); ?></td>
                <td class="text-end">
                  <a class="btn btn-sm btn-outline-primary" href="<?php echo h(base_url('customer/order_success.php?id='.(int)$o['id'])); ?>">Detail</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
<?php endif; ?>

<?php include __DIR__ . '/../partials/footer.php'; ?>
