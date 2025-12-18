<?php
require_once __DIR__ . '/../config/config.php';
if (current_user()) { header('Location: ' . base_url('index.php')); exit; }

$err = flash_get('err');
include __DIR__ . '/../partials/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h4 class="mb-3">Login</h4>
        <?php if ($err): ?>
          <div class="alert alert-danger"><?php echo h($err); ?></div>
        <?php endif; ?>
        <form method="post" action="<?php echo h(base_url('auth/login_process.php')); ?>">
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input class="form-control" name="email" type="email" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input class="form-control" name="password" type="password" required>
          </div>
          <button class="btn btn-primary w-100">Masuk</button>
        </form>
        <div class="small text-muted mt-3">
          Akun kamu diambil dari tabel <code>users</code> di phpMyAdmin (kolom <code>email</code> + <code>password_hash</code>).
        </div>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
