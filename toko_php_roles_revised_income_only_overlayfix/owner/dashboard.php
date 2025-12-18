<?php
require_once __DIR__ . '/../config/config.php';
require_role('owner');

include __DIR__ . '/../partials/header.php';
?>
<h3 class="mb-3">Owner Dashboard</h3>
<div class="row g-3">
  <div class="col-md-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5>Analisis Pesanan</h5>
        <p class="text-muted mb-3">Ringkasan pesanan & top produk.</p>
        <a class="btn btn-primary" href="<?php echo h(base_url('owner/analytics.php')); ?>">Buka Analisis</a>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5>Kelola User</h5>
        <p class="text-muted mb-3">Tambah user, ubah role, reset password.</p>
        <a class="btn btn-primary" href="<?php echo h(base_url('owner/users.php')); ?>">Buka Users</a>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5>Pantau Stok</h5>
        <p class="text-muted mb-3">Lihat & update stok produk.</p>
        <a class="btn btn-primary" href="<?php echo h(base_url('owner/stock.php')); ?>">Buka Stok</a>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5>Kelola Keuangan</h5>
        <p class="text-muted mb-3">Cek pemasukan (otomatis) & kelola keuangan.</p>
        <a class="btn btn-primary" href="<?php echo h(base_url('owner/finance.php')); ?>">Buka Keuangan</a>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5>Pantau Pesanan</h5>
        <p class="text-muted mb-3">Lihat semua pesanan (monitor).</p>
        <a class="btn btn-primary" href="<?php echo h(base_url('owner/orders.php')); ?>">Buka Pesanan</a>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
