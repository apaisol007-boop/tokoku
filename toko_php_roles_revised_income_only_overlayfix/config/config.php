<?php
// Basic config for DB + app settings
// Adjust DB credentials if needed.
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'paisol_store';

// WhatsApp number (use country code, no +, no spaces), e.g. 62812xxxxxxx
$WA_NUMBER = '628123456789';

// Shop branding
$SHOP_NAME = 'Toko Paisol';
$CURRENCY_PREFIX = 'Rp ';

// Timezone
date_default_timezone_set('Asia/Jakarta');

session_start();

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if (!$conn) {
  die('Koneksi database gagal: ' . mysqli_connect_error());
}
// Ensure optional tables/columns exist (finance + stock)
function ensure_optional_schema($conn) {
  // products.stock
  $hasStock = false;
  $r = mysqli_query($conn, "SHOW COLUMNS FROM products LIKE 'stock'");
  if ($r && mysqli_num_rows($r) > 0) $hasStock = true;
  if (!$hasStock) {
    @mysqli_query($conn, "ALTER TABLE products ADD COLUMN stock INT NOT NULL DEFAULT 0 AFTER price");
  }

  }
ensure_optional_schema($conn);


// Base URL helper (no hardcode folder name)
function app_base_dir() {
  // Compute stable base URL for the whole project (folder where index.php lives),
  // not the current script directory.
  static $base = null;
  if ($base !== null) return $base;

  $projectRoot = realpath(__DIR__ . '/..'); // project root (contains index.php)
  $docRoot = realpath($_SERVER['DOCUMENT_ROOT']);

  if ($projectRoot && $docRoot && strpos($projectRoot, $docRoot) === 0) {
    $rel = substr($projectRoot, strlen($docRoot));
    $rel = str_replace('\\', '/', $rel);
    $base = rtrim($rel, '/');
    if ($base === '') $base = '';
  } else {
    // Fallback: best-effort from script name
    $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
  }
  return $base;
}

function base_url($path = '') {
  $base = app_base_dir();
  return $base . '/' . ltrim($path, '/');
}

function current_user() {
  return isset($_SESSION['user']) ? $_SESSION['user'] : null;
}

function require_login() {
  if (!isset($_SESSION['user'])) {
    header('Location: ' . base_url('auth/login.php'));
    exit;
  }
}

function require_role($role) {
  require_login();
  $u = $_SESSION['user'];
  if (!isset($u['role']) || $u['role'] !== $role) {
    header('Location: ' . base_url('index.php'));
    exit;
  }
}

// For admin/owner shared access
function require_any_role($roles = []) {
  require_login();
  $u = $_SESSION['user'];
  if (!in_array($u['role'] ?? '', $roles, true)) {
    header('Location: ' . base_url('index.php'));
    exit;
  }
}

// Flash message
function flash_set($key, $msg) { $_SESSION['flash'][$key] = $msg; }
function flash_get($key) {
  if (!isset($_SESSION['flash'][$key])) return null;
  $m = $_SESSION['flash'][$key];
  unset($_SESSION['flash'][$key]);
  return $m;
}

// Safe output
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }