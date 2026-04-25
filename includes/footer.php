<?php
// includes/footer.php
require_once __DIR__ . '/db.php';

if (!function_exists('sc')) {
    function sc(mysqli $conn, string $key, string $default = ''): string {
        $stmt = $conn->prepare("SELECT value FROM site_content WHERE `key`=?");
        $stmt->bind_param('s', $key);
        $stmt->execute();
        $r = $stmt->get_result()->fetch_assoc();
        return $r ? $r['value'] : $default;
    }
}

$footerBrand = sc($conn, 'footer_brand', 'KANTHA · கந்தா');
$logoUrl     = sc($conn, 'hero_logo_url', '');
$footerCopy  = sc($conn, 'footer_copy',  '© 2025 Kantha Traditional Rice Millet N Poha. All rights reserved.');
$waUrl       = sc($conn, 'contact_wa',   'https://wa.me/919080705064');
?>
<footer>
  <div class="footer-brand">
    <?php if ($logoUrl): ?>
      <img src="<?= imgUrl($logoUrl) ?>" alt="Logo" class="footer-logo">
    <?php endif; ?>
    <?= htmlspecialchars($footerBrand) ?>
  </div>
  <div class="footer-copy">
    <div><?= htmlspecialchars($footerCopy) ?></div>
    <div style="margin-top: 6px; color: rgba(255, 255, 255, 0.3);">Developed by BAKTech for freelancer.</div>
  </div>
  <div class="footer-links">
    <a href="<?= SITE_URL ?>/#about-section">About</a>
    <a href="<?= SITE_URL ?>/pages/products.php">Products</a>
    <a href="<?= SITE_URL ?>/#contact-section">Contact</a>
    <a href="<?= htmlspecialchars($waUrl) ?>" target="_blank" rel="noopener">WhatsApp</a>
  </div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script src="<?= SITE_URL ?>/assets/js/script.js"></script>
</body>
</html>
