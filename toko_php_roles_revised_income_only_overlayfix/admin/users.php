<?php
require_once __DIR__ . '/../config/config.php';

// Admin tidak mengelola user. Alihkan ke dashboard admin.
require_role('admin');

flash_set('err', 'Akses ditolak: Kelola user hanya untuk Owner.');
header('Location: ' . base_url('admin/dashboard.php'));
exit;
