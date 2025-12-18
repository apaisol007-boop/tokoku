<?php
require_once __DIR__ . '/config/config.php';
require_login();

$role = $_SESSION['user']['role'] ?? 'customer';
if ($role === 'admin') { header('Location: ' . base_url('admin/dashboard.php')); exit; }
if ($role === 'owner') { header('Location: ' . base_url('owner/dashboard.php')); exit; }
header('Location: ' . base_url('customer/shop.php')); exit;
