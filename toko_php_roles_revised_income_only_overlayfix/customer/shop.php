<?php
require_once __DIR__ . '/../config/config.php';
require_role('customer');

// Fetch products
$products = [];
$q = mysqli_query($conn, "SELECT * FROM products WHERE status='active' ORDER BY id DESC");
if ($q) { while ($row = mysqli_fetch_assoc($q)) { $products[] = $row; } }

$ok = flash_get('ok');

include __DIR__ . '/../partials/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h3 class="mb-0">Produk</h3>
    <div class="text-muted small">Pilih topping, tambah ke keranjang, lalu checkout QRIS.</div>
  </div>
  <a class="btn btn-dark" href="<?php echo h(base_url('customer/cart.php')); ?>">
    Keranjang (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)
  </a>
</div>

<?php if ($ok): ?>
  <div class="alert alert-success"><?php echo h($ok); ?></div>
<?php endif; ?>

<?php if (empty($products)): ?>
  <div class="alert alert-warning">
    Produk belum ada. Jalankan SQL di <code>sql/schema_extra.sql</code> untuk membuat tabel <code>products</code> dan contoh data.
  </div>
<?php endif; ?>

<div class="row g-3">
  <?php foreach ($products as $p): 
    $img = $p['image'] ? $p['image'] : 'assets/img/placeholder.jpg';
  ?>
    <div class="col-6 col-md-3">
      <div class="card h-100 shadow-sm">
        <div class="ratio ratio-4x3 bg-white">
          <img src="<?php echo h(base_url($img)); ?>" alt="" class="object-fit-contain p-2">
        </div>
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start gap-2">
            <h6 class="mb-1"><?php echo h($p['name']); ?></h6>
            <?php if (!empty($p['badge'])): ?>
              <span class="badge bg-success"><?php echo h($p['badge']); ?></span>
            <?php endif; ?>
          </div>
          <div class="fw-semibold"><?php echo h($CURRENCY_PREFIX . number_format((int)$p['price'])); ?></div>
          <form class="mt-2" method="post" action="<?php echo h(base_url('customer/cart_add.php')); ?>">
            <input type="hidden" name="product_id" value="<?php echo (int)$p['id']; ?>">
            <button class="btn btn-outline-primary btn-sm w-100">Tambah</button>
          </form>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
