<?php
// admin/sidebar.php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
function snavItem($href, $icon, $label, $current, $pages) {
    $active = in_array($current, (array)$pages) ? ' active' : '';
    echo "<a class='snav-item{$active}' href='{$href}'><span class='icon'>{$icon}</span>{$label}</a>";
}
?>
<?php
$stmt = $conn->prepare("SELECT value FROM site_content WHERE `key`='hero_logo_url'");
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$adminLogo = ($res && $res['value']) ? SITE_URL . '/' . $res['value'] : '';
?>
<div class="sidebar">
  <div class="sidebar-logo">
    <div style="display:flex; align-items:center; gap:10px;">
      <?php if ($adminLogo): ?>
        <img src="<?= $adminLogo ?>" alt="Kantha" style="width:32px; height:32px; object-fit:cover; border-radius:50%;">
      <?php else: ?>
        <span style="font-size:24px;">🌾</span>
      <?php endif; ?>
      <h1 style="font-size:20px;">Kantha</h1>
    </div>
    <p>Admin Panel</p>
  </div>
  <nav class="sidebar-nav">
    <span class="snav-label">Main</span>
    <?php snavItem('dashboard.php','📊','Dashboard',$currentPage,'dashboard'); ?>
    <?php snavItem('settings.php','⚙️','Settings',$currentPage,'settings'); ?>

    <span class="snav-label">Content</span>
    <?php snavItem('products.php','🛍️','Products',$currentPage,'products'); ?>
    <?php snavItem('gallery.php','🖼️','Gallery',$currentPage,'gallery'); ?>
    <?php snavItem('site-reviews.php','⭐','Site Reviews',$currentPage,'site-reviews'); ?>
    <?php snavItem('product-reviews.php','💬','Product Reviews',$currentPage,'product-reviews'); ?>
    <?php snavItem('messages.php','📩','Messages',$currentPage,'messages'); ?>

    <span class="snav-label">Site Content</span>
    <?php snavItem('content-hero.php','🏠','Hero Section',$currentPage,'content-hero'); ?>
    <?php snavItem('content-whyus.php','✅','Why Us',$currentPage,'content-whyus'); ?>
    <?php snavItem('content-about.php','ℹ️','About',$currentPage,'content-about'); ?>
    <?php snavItem('content-contact.php','📞','Contact',$currentPage,'content-contact'); ?>
    <?php snavItem('content-footer.php','🔗','Footer',$currentPage,'content-footer'); ?>
  </nav>
  <div class="sidebar-footer">
    <a href="logout.php" class="logout-btn">🚪 Logout</a>
  </div>
</div>

<script>
function toggleSidebar() {
  const sb = document.querySelector('.sidebar');
  if (sb) sb.classList.toggle('open');
}
// Close sidebar when clicking outside on mobile
document.addEventListener('click', function(e) {
  const sb = document.querySelector('.sidebar');
  const btn = document.querySelector('.sidebar-toggle');
  if (window.innerWidth <= 768 && sb && sb.classList.contains('open')) {
    if (!sb.contains(e.target) && (!btn || !btn.contains(e.target))) {
      sb.classList.remove('open');
    }
  }
});
</script>
