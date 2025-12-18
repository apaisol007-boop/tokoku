<?php
// Shared finance page (income only). Included by admin/finance.php and owner/finance.php
require_once __DIR__ . '/../config/config.php';

$u = current_user();
if (!$u || !in_array($u['role'], ['admin','owner'], true)) {
  header('Location: ' . base_url('auth/login.php'));
  exit;
}

$title = $PAGE_TITLE ?? 'Keuangan';
$ok = flash_get('ok');
$err = flash_get('err');

// Income is calculated automatically from paid orders (no manual input).
// Define which statuses count as "paid".
$paidStatuses = ["PAID","PROCESSING","DONE"];

// Optional date filter (YYYY-MM-DD)
$start = trim($_GET['start'] ?? '');
$end   = trim($_GET['end'] ?? '');

$where = "status IN ('" . implode("','", $paidStatuses) . "')";
$params = [];
$types = "";

if ($start !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $start)) {
  $where .= " AND DATE(created_at) >= ?";
  $params[] = $start;
  $types .= "s";
}
if ($end !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $end)) {
  $where .= " AND DATE(created_at) <= ?";
  $params[] = $end;
  $types .= "s";
}

// Summary
$sumIncome = 0;
$countPaid = 0;

$sqlSum = "SELECT COALESCE(SUM(total),0) AS s, COUNT(*) AS c FROM orders WHERE $where";
$stmt = mysqli_prepare($conn, $sqlSum);
if ($stmt && $types !== "") {
  mysqli_stmt_bind_param($stmt, $types, ...$params);
}
if ($stmt) {
  mysqli_stmt_execute($stmt);
  $res = mysqli_stmt_get_result($stmt);
  if ($res) {
    $row = mysqli_fetch_assoc($res);
    $sumIncome = (int)($row['s'] ?? 0);
    $countPaid = (int)($row['c'] ?? 0);
  }
}

// List paid orders (latest 50)
$orders = [];
$sqlList = "SELECT id, user_id, total, status, created_at, customer_name, customer_phone
            FROM orders WHERE $where ORDER BY id DESC LIMIT 50";
$stmt2 = mysqli_prepare($conn, $sqlList);
if ($stmt2 && $types !== "") {
  mysqli_stmt_bind_param($stmt2, $types, ...$params);
}
if ($stmt2) {
  mysqli_stmt_execute($stmt2);
  $res2 = mysqli_stmt_get_result($stmt2);
  if ($res2) {
    while ($r = mysqli_fetch_assoc($res2)) $orders[] = $r;
  }
}

include __DIR__ . '/../partials/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0"><?php echo h($title); ?></h3>
  <?php if ($u['role']==='admin'): ?>
    <a class="btn btn-outline-secondary" href="<?php echo h(base_url('admin/dashboard.php')); ?>">Kembali</a>
  <?php else: ?>
    <a class="btn btn-outline-secondary" href="<?php echo h(base_url('owner/dashboard.php')); ?>">Kembali</a>
  <?php endif; ?>
</div>

<?php if ($ok): ?><div class="alert alert-success"><?php echo h($ok); ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-danger"><?php echo h($err); ?></div><?php endif; ?>

<div class="row g-3 mb-3">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="text-muted small">Total Pemasukan (otomatis dari pesanan lunas)</div>
        <div class="fs-3 fw-bold"><?php echo h($CURRENCY_PREFIX . number_format($sumIncome)); ?></div>
        <div class="text-muted small">Jumlah pesanan dihitung: <?php echo (int)$countPaid; ?></div>
        <div class="mt-3">
          <form class="row g-2" method="get">
            <div class="col-6">
              <label class="form-label small">Dari</label>
              <input class="form-control" type="date" name="start" value="<?php echo h($start); ?>">
            </div>
            <div class="col-6">
              <label class="form-label small">Sampai</label>
              <input class="form-control" type="date" name="end" value="<?php echo h($end); ?>">
            </div>
            <div class="col-12 d-flex gap-2">
              <button class="btn btn-primary">Filter</button>
              <a class="btn btn-outline-secondary" href="<?php echo h(base_url($u['role']==='admin' ? 'admin/finance.php' : 'owner/finance.php')); ?>">Reset</a>
            </div>
          </form>
        </div>
        <div class="alert alert-info mt-3 mb-0">
          Pemasukan akan bertambah otomatis ketika status pesanan diubah menjadi <b>PAID/PROCESSING/DONE</b>.
        </div>
      </div>
    </div>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <h5 class="mb-3">Riwayat Pemasukan (Pesanan Lunas)</h5>
    <div class="table-responsive">
      <table class="table table-sm align-middle">
        <thead>
          <tr>
            <th>#</th>
            <th>Tanggal</th>
            <th>Customer</th>
            <th>Status</th>
            <th class="text-end">Total</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$orders): ?>
            <tr><td colspan="6" class="text-muted">Belum ada pesanan lunas pada filter ini.</td></tr>
          <?php else: ?>
            <?php foreach ($orders as $o): ?>
              <tr>
                <td><?php echo (int)$o['id']; ?></td>
                <td class="small text-muted"><?php echo h($o['created_at']); ?></td>
                <td><?php echo h(($o['customer_name'] ?? '') ?: ('User #' . (int)$o['user_id'])); ?></td>
                <td><span class="badge bg-success"><?php echo h($o['status']); ?></span></td>
                <td class="text-end fw-semibold"><?php echo h($CURRENCY_PREFIX . number_format((int)$o['total'])); ?></td>
                <td class="text-end">
                  <a class="btn btn-outline-primary btn-sm" href="<?php echo h(base_url('shared/order_detail.php?id='.(int)$o['id'])); ?>">Detail</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
