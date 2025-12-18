<?php require_once __DIR__ . '/../config/config.php'; $u = current_user(); ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo h($SHOP_NAME); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="<?php echo h(base_url('index.php')); ?>"><?php echo h($SHOP_NAME); ?></a>
    <div class="d-flex gap-2">
      <?php if ($u): ?>
        <span class="badge bg-secondary align-self-center"><?php echo h($u['name']); ?> • <?php echo h($u['role']); ?></span>
        <a class="btn btn-outline-light btn-sm" href="<?php echo h(base_url('auth/logout.php')); ?>">Logout</a>
      <?php else: ?>
        <a class="btn btn-outline-light btn-sm" href="<?php echo h(base_url('auth/login.php')); ?>">Login</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<main class="container py-4">
