<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';

if (!function_exists('sc')) {
    function sc($conn, $key, $default = '') {
        $stmt = $conn->prepare("SELECT value FROM site_content WHERE `key`=?");
        $stmt->bind_param('s', $key);
        $stmt->execute();
        $r = $stmt->get_result()->fetch_assoc();
        return $r ? $r['value'] : $default;
    }
}

$pageTitle = 'About Us';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="page-header">
  <h1>About Kantha</h1>
  <p>Our story, our values, our mission</p>
</div>

<section class="about about-page">
  <div class="about-inner">
    <div class="about-text">
      <h2><?= htmlspecialchars(sc($conn, 'about_title', 'About Kantha')) ?></h2>
      <div class="sub">கந்தா பற்றி</div>
      <p><?= htmlspecialchars(sc($conn, 'about_p1', '')) ?></p>
      <p><?= htmlspecialchars(sc($conn, 'about_p2', '')) ?></p>
      <p><strong>Our mission:</strong> <?= htmlspecialchars(sc($conn, 'about_p3', '')) ?></p>
      <div class="stats-row" style="margin-top:2rem;">
        <div class="stat"><div class="stat-num"><?= htmlspecialchars(sc($conn,'stat1_num','5+')) ?></div><div class="stat-label"><?= htmlspecialchars(sc($conn,'stat1_label','Years')) ?></div></div>
        <div class="stat"><div class="stat-num"><?= htmlspecialchars(sc($conn,'stat2_num','500+')) ?></div><div class="stat-label"><?= htmlspecialchars(sc($conn,'stat2_label','Customers')) ?></div></div>
        <div class="stat"><div class="stat-num"><?= htmlspecialchars(sc($conn,'stat3_num','100%')) ?></div><div class="stat-label"><?= htmlspecialchars(sc($conn,'stat3_label','Natural')) ?></div></div>
      </div>
    </div>
    <div class="about-visual">
      <div class="about-logo-ring">
        <?php $logo = sc($conn, 'about_logo_url', ''); ?>
        <?php if ($logo): ?>
          <img src="<?= htmlspecialchars($logo) ?>" alt="Kantha">
        <?php else: ?>
          <div class="about-logo-placeholder">🌾</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
