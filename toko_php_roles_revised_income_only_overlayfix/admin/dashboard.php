<?php
require_once __DIR__ . '/../config/config.php';
require_role('admin');

include __DIR__ . '/../partials/header.php';
?>
<h3 class="mb-3">Admin Dashboard</h3>

<div class="row g-3">
  <div class="col-md-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5>Kelola Produk</h5>
        <p class="text-muted mb-3">Tambah, edit, hapus produk & atur stok.</p>
        <a class="btn btn-primary" href="<?php echo h(base_url('admin/products.php')); ?>">Buka Produk</a>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5>Pantau Pesanan</h5>
        <p class="text-muted mb-3">Lihat pesanan masuk & update status pesanan.</p>
        <a class="btn btn-primary" href="<?php echo h(base_url('admin/orders.php')); ?>">Buka Pesanan</a>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5>Pemasukan</h5>
        <p class="text-muted mb-3">Pemasukan dihitung otomatis dari pesanan lunas.</p>
        <a class="btn btn-primary" href="<?php echo h(base_url('admin/finance.php')); ?>">Lihat Pemasukan</a>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
