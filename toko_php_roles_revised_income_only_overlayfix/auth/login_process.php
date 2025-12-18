<?php
require_once __DIR__ . '/../config/config.php';

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
  flash_set('err', 'Email dan password wajib diisi.');
  header('Location: ' . base_url('auth/login.php'));
  exit;
}

$stmt = mysqli_prepare($conn, "SELECT id, name, email, password_hash, role, created_at FROM users WHERE email=? LIMIT 1");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($res);

if (!$user || !password_verify($password, $user['password_hash'])) {
  flash_set('err', 'Email atau password salah.');
  header('Location: ' . base_url('auth/login.php'));
  exit;
}

unset($user['password_hash']);
$_SESSION['user'] = $user;

header('Location: ' . base_url('index.php'));
exit;
