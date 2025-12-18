<?php
require_once __DIR__ . '/../config/config.php';
require_role('owner');

$ok = flash_get('ok');
$err = flash_get('err');

// create/update product
if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action'] ?? '')==='save') {
  $id = (int)($_POST['id'] ?? 0);
  $name = trim($_POST['name'] ?? '');
  $price = (int)($_POST['price'] ?? 0);
  $stock = (int)($_POST['stock'] ?? 0);
  $image = trim($_POST['image'] ?? '');
  $badge = trim($_POST['badge'] ?? '');
  $status = $_POST['status'] ?? 'active';
  if ($name==='') { flash_set('err', 'Nama produk wajib.'); header('Location: ' . base_url('owner/products.php')); exit; }

  if ($id > 0) {
    $stmt = mysqli_prepare($conn, "UPDATE products SET name=?, price=?, stock=?, image=?, badge=?, status=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "siisssi", $name, $price, $stock, $image, $badge, $status, $id);
    $okx = mysqli_stmt_execute($stmt);
    if (!$okx) flash_set('err', 'Gagal update: ' . mysqli_error($conn)); else flash_set('ok', 'Produk diupdate.');
  } else {
    $stmt = mysqli_prepare($conn, "INSERT INTO products (name, price, stock, image, badge, status) VALUES (?,?,?,?,?,?)");
    mysqli_stmt_bind_param($stmt, "siisss", $name, $price, $stock, $image, $badge, $status);
    $okx = mysqli_stmt_execute($stmt);
    if (!$okx) flash_set('err', 'Gagal tambah: ' . mysqli_error($conn)); else flash_set('ok', 'Produk ditambahkan.');
  }
  header('Location: ' . base_url('owner/products.php')); exit;
}

if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action'] ?? '')==='delete') {
  $id = (int)($_POST['id'] ?? 0);
  if ($id > 0) {
    $stmt = mysqli_prepare($conn, "DELETE FROM products WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    flash_set('ok', 'Produk dihapus.');
  }
  header('Location: ' . base_url('owner/products.php')); exit;
}

$edit = null;
if (isset($_GET['edit'])) {
  $eid = (int)$_GET['edit'];
  $q = mysqli_query($conn, "SELECT * FROM products WHERE id=$eid LIMIT 1");
  $edit = $q ? mysqli_fetch_assoc($q) : null;
}

$products = [];
$q = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
if ($q) { while ($r = mysqli_fetch_assoc($q)) $products[] = $r; }

include __DIR__ . '/../partials/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Kelola Produk</h3>
  <a class="btn btn-outline-secondary" href="<?php echo h(base_url('owner/dashboard.php')); ?>">Kembali</a>
</div>

<?php if ($ok): ?><div class="alert alert-success"><?php echo h($ok); ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-danger"><?php echo h($err); ?></div><?php endif; ?>

<div class="row g-3">
  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="mb-3"><?php echo $edit ? 'Edit Produk' : 'Tambah Produk'; ?></h5>
        <form method="post">
          <input type="hidden" name="action" value="save">
          <input type="hidden" name="id" value="<?php echo $edit ? (int)$edit['id'] : 0; ?>">
          <div class="mb-2">
            <label class="form-label">Nama</label>
            <input class="form-control" name="name" value="<?php echo h($edit['name'] ?? ''); ?>" required>
          </div>
          <div class="mb-2">
            <label class="form-label">Harga</label>
            <input class="form-control" name="price" type="number" min="0" value="<?php echo h($edit['price'] ?? 0); ?>" required>
          </div>
          <div class="mb-2">
            <label class="form-label">Stok</label>
            <input class="form-control" name="stock" type="number" min="0" value="<?php echo h($edit['stock'] ?? 0); ?>" required>
            <div class="form-text">Owner dapat memantau stok produk di sini.</div>
          </div>
          <div class="mb-2">
            <label class="form-label">Image Path (opsional)</label>
            <input class="form-control" name="image" placeholder="assets/img/p1.jpg" value="<?php echo h($edit['image'] ?? ''); ?>">
            <div class="form-text">Jika kosong, pakai placeholder.</div>
          </div>
          <div class="mb-2">
            <label class="form-label">Badge (opsional)</label>
            <input class="form-control" name="badge" placeholder="Best" value="<?php echo h($edit['badge'] ?? ''); ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Status</label>
            <select class="form-select" name="status">
              <option value="active" <?php echo (($edit['status'] ?? '')==='active')?'selected':''; ?>>active</option>
              <option value="inactive" <?php echo (($edit['status'] ?? '')==='inactive')?'selected':''; ?>>inactive</option>
            </select>
          </div>
          <button class="btn btn-primary w-100"><?php echo $edit ? 'Update' : 'Simpan'; ?></button>
          <?php if ($edit): ?>
            <a class="btn btn-outline-secondary w-100 mt-2" href="<?php echo h(base_url('owner/products.php')); ?>">Batal</a>
          <?php endif; ?>
        </form>
      </div>
    </div>
  </div>

  <div class="col-md-7">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="mb-3">Daftar Produk</h5>
        <div class="table-responsive">
          <table class="table align-middle">
            <thead><tr><th>ID</th><th>Nama</th><th>Harga</th><th>Stok</th><th>Status</th><th></th></tr></thead>
            <tbody>
              <?php foreach ($products as $p): ?>
                <tr>
                  <td><?php echo (int)$p['id']; ?></td>
                  <td><?php echo h($p['name']); ?></td>
                  <td><?php echo h($CURRENCY_PREFIX . number_format((int)$p['price'])); ?></td>
                  <td><?php echo isset($p['stock']) ? (int)$p['stock'] : 0; ?></td>
                  <td><?php echo h($p['status']); ?></td>
                  <td class="text-end">
                    <a class="btn btn-sm btn-outline-primary" href="<?php echo h(base_url('owner/products.php?edit='.(int)$p['id'])); ?>">Edit</a>
                    <form class="d-inline" method="post" onsubmit="return confirm('Hapus produk ini?');">
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
                      <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <div class="small text-muted">Owner mengelola produk (tugas owner).</div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>