<?php
// This check prevents including the footer twice if already included
if (!defined('FOOTER_LOADED')) {
    define('FOOTER_LOADED', true);
} else {
    return; // Stop execution if already loaded
}
?>
<footer class="footer mt-auto py-3 bg-light">
  <div class="container text-center">
    <span class="text-muted">Inventory Management System &copy; <?php echo date("Y"); ?></span>
  </div>
</footer>
</body>
</html>
