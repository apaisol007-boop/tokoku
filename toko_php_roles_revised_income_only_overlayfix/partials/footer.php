</main>
<footer class="py-4">
  <div class="container small text-muted">
    <div class="d-flex justify-content-between flex-wrap gap-2">
      <span>© <?php echo date('Y'); ?> <?php echo h($SHOP_NAME); ?></span>
      <span>PHP + MySQL + Bootstrap</span>
    </div>
  </div>
</footer>

<script>
// Fix overlay/backdrop yang kadang "nyangkut" setelah pindah halaman (tanpa perlu reload manual)
document.addEventListener('DOMContentLoaded', function () {
  try {
    document.body.classList.remove('modal-open');
    document.body.style.removeProperty('overflow');
    document.body.style.removeProperty('padding-right');
    document.querySelectorAll('.modal-backdrop,.offcanvas-backdrop,.backdrop,.overlay').forEach(function(el){ el.remove(); });
  } catch (e) {}
});
</script>

</body>
</html>
