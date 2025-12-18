<?php
require_once __DIR__ . '/../config/config.php';
require_role('customer');

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
  flash_set('msg', 'Keranjang kosong.');
  header('Location: ' . base_url('customer/cart.php'));
  exit;
}

$total = 0;
foreach ($cart as $it) { $total += ((int)$it['price']) * ((int)$it['qty']); }

$err = flash_get('err');

include __DIR__ . '/../partials/header.php';
?>
<h3 class="mb-3">Checkout</h3>

<?php if ($err): ?><div class="alert alert-danger"><?php echo h($err); ?></div><?php endif; ?>

<div class="row g-3">
  <div class="col-md-7">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5>Data Pembeli</h5>
        <form method="post" action="<?php echo h(base_url('customer/checkout_process.php')); ?>">
          <div class="mb-3">
            <label class="form-label">Nama</label>
            <input class="form-control" name="customer_name" required>
          </div>
          <div class="mb-3">
            <label class="form-label">No. WhatsApp</label>
            <input class="form-control" name="customer_phone" placeholder="08xxxxxxxxxx" required>
            <div class="form-text">Gunakan format nomor Indonesia (contoh: 08...).</div>
          </div>
          <button class="btn btn-success w-100">Buat Pesanan</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5>Ringkasan</h5>
        <ul class="list-group mb-3">
          <?php foreach ($cart as $it): $sub = ((int)$it['price'])*((int)$it['qty']); ?>
            <li class="list-group-item d-flex justify-content-between">
              <div>
                <div class="fw-semibold"><?php echo h($it['name']); ?></div>
                <div class="small text-muted"><?php echo (int)$it['qty']; ?> x <?php echo h($CURRENCY_PREFIX . number_format((int)$it['price'])); ?></div>
              </div>
              <div class="fw-semibold"><?php echo h($CURRENCY_PREFIX . number_format($sub)); ?></div>
            </li>
          <?php endforeach; ?>
          <li class="list-group-item d-flex justify-content-between">
            <span class="fw-bold">Total</span>
            <span class="fw-bold"><?php echo h($CURRENCY_PREFIX . number_format($total)); ?></span>
          </li>
        </ul>

        <div class="alert alert-secondary mb-0">
          Setelah klik <b>Buat Pesanan</b>, kamu akan diarahkan ke halaman QRIS & WhatsApp untuk konfirmasi.
        </div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
