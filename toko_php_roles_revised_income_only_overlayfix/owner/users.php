<?php
require_once __DIR__ . '/../config/config.php';
require_role('owner');

$ok = flash_get('ok');
$err = flash_get('err');

// create
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action']==='create') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  $role = $_POST['role'] ?? 'customer';

  if ($name==='' || $email==='' || $password==='') {
    flash_set('err', 'Nama, email, password wajib.');
    header('Location: ' . base_url('owner/users.php')); exit;
  }
  $hash = password_hash($password, PASSWORD_DEFAULT);

  $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password_hash, role) VALUES (?,?,?,?)");
  mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $hash, $role);
  $okx = mysqli_stmt_execute($stmt);
  if (!$okx) { flash_set('err', 'Gagal tambah user: ' . mysqli_error($conn)); }
  else { flash_set('ok', 'User berhasil ditambahkan.'); }
  header('Location: ' . base_url('owner/users.php')); exit;
}

// update role / reset password
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action']==='update') {
  $id = (int)($_POST['id'] ?? 0);
  $role = $_POST['role'] ?? 'customer';
  $newpass = $_POST['new_password'] ?? '';

  if ($id <= 0) { header('Location: ' . base_url('owner/users.php')); exit; }

  if ($newpass !== '') {
    $hash = password_hash($newpass, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($conn, "UPDATE users SET role=?, password_hash=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "ssi", $role, $hash, $id);
  } else {
    $stmt = mysqli_prepare($conn, "UPDATE users SET role=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "si", $role, $id);
  }
  $okx = mysqli_stmt_execute($stmt);
  if (!$okx) flash_set('err', 'Gagal update: ' . mysqli_error($conn));
  else flash_set('ok', 'User diupdate.');
  header('Location: ' . base_url('owner/users.php')); exit;
}

// delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action']==='delete') {
  $id = (int)($_POST['id'] ?? 0);
  if ($id > 0) {
    $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    flash_set('ok', 'User dihapus.');
  }
  header('Location: ' . base_url('owner/users.php')); exit;
}

$users = [];
$q = mysqli_query($conn, "SELECT id, name, email, role, created_at FROM users ORDER BY id ASC");
if ($q) { while ($r = mysqli_fetch_assoc($q)) $users[] = $r; }

include __DIR__ . '/../partials/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Kelola Users</h3>
  <a class="btn btn-outline-secondary" href="<?php echo h(base_url('owner/dashboard.php')); ?>">Kembali</a>
</div>

<?php if ($ok): ?><div class="alert alert-success"><?php echo h($ok); ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-danger"><?php echo h($err); ?></div><?php endif; ?>

<div class="row g-3">
  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="mb-3">Tambah User</h5>
        <form method="post">
          <input type="hidden" name="action" value="create">
          <div class="mb-2">
            <label class="form-label">Nama</label>
            <input class="form-control" name="name" required>
          </div>
          <div class="mb-2">
            <label class="form-label">Email</label>
            <input class="form-control" name="email" type="email" required>
          </div>
          <div class="mb-2">
            <label class="form-label">Password</label>
            <input class="form-control" name="password" type="password" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Role</label>
            <select class="form-select" name="role">
              <option value="customer">customer</option>
              <option value="owner">owner</option>
              <option value="admin">admin</option>
            </select>
          </div>
          <button class="btn btn-primary w-100">Simpan</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-md-7">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="mb-3">Daftar Users</h5>
        <div class="table-responsive">
          <table class="table align-middle">
            <thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th><th>Update</th><th></th></tr></thead>
            <tbody>
              <?php foreach ($users as $u): ?>
                <tr>
                  <td><?php echo (int)$u['id']; ?></td>
                  <td><?php echo h($u['name']); ?></td>
                  <td><?php echo h($u['email']); ?></td>
                  <td>
                    <form class="d-flex gap-2" method="post">
                      <input type="hidden" name="action" value="update">
                      <input type="hidden" name="id" value="<?php echo (int)$u['id']; ?>">
                      <select class="form-select form-select-sm" name="role">
                        <option value="customer" <?php echo $u['role']==='customer'?'selected':''; ?>>customer</option>
                        <option value="owner" <?php echo $u['role']==='owner'?'selected':''; ?>>owner</option>
                        <option value="admin" <?php echo $u['role']==='admin'?'selected':''; ?>>admin</option>
                      </select>
                  </td>
                  <td>
                      <input class="form-control form-control-sm" name="new_password" placeholder="Reset password (opsional)">
                      <button class="btn btn-sm btn-primary mt-2 w-100">Update</button>
                    </form>
                  </td>
                  <td class="text-end">
                    <form method="post" onsubmit="return confirm('Hapus user ini?');">
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?php echo (int)$u['id']; ?>">
                      <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <div class="small text-muted">Note: password disimpan sebagai bcrypt hash (kolom <code>password_hash</code>).</div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
