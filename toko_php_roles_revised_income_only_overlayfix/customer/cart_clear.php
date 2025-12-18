<?php
require_once __DIR__ . '/../config/config.php';
require_role('customer');

unset($_SESSION['cart']);
flash_set('msg', 'Keranjang dikosongkan.');
header('Location: ' . base_url('customer/cart.php'));
exit;
