<?php
require_once __DIR__ . '/../config/config.php';
require_role('admin');

$ok = flash_get('ok');
$err = flash_get('err');

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']==='status') {
  $id = (int)($_POST['id'] ?? 0);
  $status = $_POST['status'] ?? 'WAITING_PAYMENT';
  if ($id > 0) {
    $stmt = mysqli_prepare($conn, "UPDATE orders SET status=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "si", $status, $id);
    $okx = mysqli_stmt_execute($stmt);
    if (!$okx) flash_set('err', 'Gagal update status: ' . mysqli_error($conn));
    else flash_set('ok', 'Status diupdate.');
  }
  header('Location: ' . base_url('admin/orders.php')); exit;
}

$orders = [];
$q = mysqli_query($conn, "SELECT o.*, u.email FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.id DESC");
if ($q) { while ($r = mysqli_fetch_assoc($q)) $orders[] = $r; }

include __DIR__ . '/../partials/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Kelola Orders</h3>
  <a class="btn btn-outline-secondary" href="<?php echo h(base_url('admin/dashboard.php')); ?>">Kembali</a>
</div>

<?php if ($ok): ?><div class="alert alert-success"><?php echo h($ok); ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-danger"><?php echo h($err); ?></div><?php endif; ?>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead><tr><th>ID</th><th>User</th><th>Nama</th><th>WA</th><th>Total</th><th>Status</th><th>Tanggal</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($orders as $o): ?>
            <tr>
              <td>#<?php echo (int)$o['id']; ?></td>
              <td class="small text-muted"><?php echo h($o['email']); ?></td>
              <td><?php echo h($o['customer_name']); ?></td>
              <td><?php echo h($o['customer_phone']); ?></td>
              <td><?php echo h($CURRENCY_PREFIX . number_format((int)$o['total'])); ?></td>
              <td>
                <form class="d-flex gap-2" method="post">
                  <input type="hidden" name="action" value="status">
                  <input type="hidden" name="id" value="<?php echo (int)$o['id']; ?>">
                  <select class="form-select form-select-sm" name="status">
                    <?php
                      $opts = ['WAITING_PAYMENT','PAID','PROCESSING','DONE','CANCELLED'];
                      foreach ($opts as $st) {
                        $sel = ($o['status']===$st) ? 'selected' : '';
                        echo '<option value="'.h($st).'" '.$sel.'>'.h($st).'</option>';
                      }
                    ?>
                  </select>
                  <button class="btn btn-sm btn-primary">Simpan</button>
                </form>
              </td>
              <td class="small text-muted"><?php echo h($o['created_at']); ?></td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-primary" href="<?php echo h(base_url('shared/order_detail.php?id='.(int)$o['id'])); ?>">Detail</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
