<?php
require_once __DIR__ . '/../config/config.php';
require_role('owner');

$ok = flash_get('ok');
$err = flash_get('err');

// Update stock only
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']==='status') {
  $id = (int)($_POST['id'] ?? 0);
  $status = $_POST['status'] ?? 'WAITING_PAYMENT';

  if ($id > 0) {
    mysqli_begin_transaction($conn);

    try {
      // Lock order row
      $stmt = mysqli_prepare($conn, "SELECT status, stock_deducted FROM orders WHERE id=? FOR UPDATE");
      mysqli_stmt_bind_param($stmt, "i", $id);
      mysqli_stmt_execute($stmt);
      $res = mysqli_stmt_get_result($stmt);
      $ord = mysqli_fetch_assoc($res);

      if (!$ord) {
        throw new Exception("Order tidak ditemukan.");
      }

      // Update status
      $stmt2 = mysqli_prepare($conn, "UPDATE orders SET status=? WHERE id=?");
      mysqli_stmt_bind_param($stmt2, "si", $status, $id);
      if (!mysqli_stmt_execute($stmt2)) {
        throw new Exception("Gagal update status: " . mysqli_error($conn));
      }

      // Jika status menjadi DONE dan stok belum pernah dikurangi
      if ($status === 'DONE' && (int)$ord['stock_deducted'] === 0) {

        // Ambil item pesanan
        $items = [];
        $q = mysqli_query($conn, "SELECT product_id, qty FROM order_items WHERE order_id=".(int)$id);
        if (!$q) throw new Exception("Gagal ambil item order.");

        while ($r = mysqli_fetch_assoc($q)) $items[] = $r;

        // Validasi stok cukup & kurangi stok
        foreach ($items as $it) {
          $pid = (int)$it['product_id'];
          $qty = (int)$it['qty'];

          // Lock produk
          $qp = mysqli_query($conn, "SELECT stock FROM products WHERE id=$pid FOR UPDATE");
          $p = mysqli_fetch_assoc($qp);

          if (!$p) throw new Exception("Produk ID $pid tidak ditemukan.");
          if ((int)$p['stock'] < $qty) throw new Exception("Stok produk ID $pid tidak cukup. (Stok: ".$p['stock'].", butuh: $qty)");

          if (!mysqli_query($conn, "UPDATE products SET stock = stock - $qty WHERE id=$pid")) {
            throw new Exception("Gagal kurangi stok produk ID $pid.");
          }
        }

        // Tandai agar tidak kepotong lagi
        if (!mysqli_query($conn, "UPDATE orders SET stock_deducted=1 WHERE id=".(int)$id)) {
          throw new Exception("Gagal set stock_deducted.");
        }
      }

      mysqli_commit($conn);
      flash_set('ok', 'Status diupdate.');

    } catch (Exception $e) {
      mysqli_rollback($conn);
      flash_set('err', $e->getMessage());
    }
  }

  header('Location: ' . base_url('admin/orders.php'));
  exit;
}


<?php include __DIR__ . '/../partials/footer.php'; ?>
