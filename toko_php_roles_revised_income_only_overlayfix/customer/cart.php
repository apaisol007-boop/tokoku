<?php
require_once __DIR__ . '/../config/config.php';
require_role('customer');

$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $it) { $total += ((int)$it['price']) * ((int)$it['qty']); }

$msg = flash_get('msg');

include __DIR__ . '/../partials/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Keranjang</h3>
  <a class="btn btn-outline-secondary" href="<?php echo h(base_url('customer/shop.php')); ?>">Lanjut Belanja</a>
</div>

<?php if ($msg): ?><div class="alert alert-info"><?php echo h($msg); ?></div><?php endif; ?>

<?php if (empty($cart)): ?>
  <div class="alert alert-warning">Keranjang kosong.</div>
<?php else: ?>
  <div class="card shadow-sm">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr><th>Produk</th><th class="text-end">Harga</th><th class="text-center">Qty</th><th class="text-end">Subtotal</th><th></th></tr>
          </thead>
          <tbody>
            <?php foreach ($cart as $it): 
              $sub = ((int)$it['price']) * ((int)$it['qty']);
            ?>
            <tr>
              <td><?php echo h($it['name']); ?></td>
              <td class="text-end"><?php echo h($CURRENCY_PREFIX . number_format((int)$it['price'])); ?></td>
              <td class="text-center">
                <form class="d-flex justify-content-center gap-2" method="post" action="<?php echo h(base_url('customer/cart_update.php')); ?>">
                  <input type="hidden" name="product_id" value="<?php echo (int)$it['id']; ?>">
                  <input type="number" name="qty" min="1" class="form-control form-control-sm" style="width:90px" value="<?php echo (int)$it['qty']; ?>">
                  <button class="btn btn-sm btn-primary">Update</button>
                </form>
              </td>
              <td class="text-end"><?php echo h($CURRENCY_PREFIX . number_format($sub)); ?></td>
              <td class="text-end">
                <form method="post" action="<?php echo h(base_url('customer/cart_remove.php')); ?>">
                  <input type="hidden" name="product_id" value="<?php echo (int)$it['id']; ?>">
                  <button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div class="d-flex justify-content-between align-items-center">
        <form method="post" action="<?php echo h(base_url('customer/cart_clear.php')); ?>">
          <button class="btn btn-outline-danger">Kosongkan</button>
        </form>
        <div class="text-end">
          <div class="fw-semibold">Total</div>
          <div class="fs-4 fw-bold"><?php echo h($CURRENCY_PREFIX . number_format($total)); ?></div>
          <a class="btn btn-success mt-2" href="<?php echo h(base_url('customer/checkout.php')); ?>">Checkout</a>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>

<?php include __DIR__ . '/../partials/footer.php'; ?>
