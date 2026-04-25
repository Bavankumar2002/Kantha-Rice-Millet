<?php
// includes/navbar.php
require_once __DIR__ . '/db.php';

// Get site content for nav logo
$logoUrl = '';
$row = $conn->query("SELECT value FROM site_content WHERE `key`='hero_logo_url'")->fetch_assoc();
if ($row) $logoUrl = $row['value'];

$waNumber = WA_NUMBER;
?>
<nav>
  <a class="nav-logo" href="<?= SITE_URL ?>">
    <?php if ($logoUrl): ?>
      <img src="<?= imgUrl($logoUrl) ?>" alt="Kantha Logo">
    <?php else: ?>
      <div class="nav-logo-placeholder">🌾</div>
    <?php endif; ?>
    <span class="nav-brand">KANTHA</span>
  </a>

  <div class="nav-links" id="nav-links">
    <a href="<?= SITE_URL ?>/#about-section" data-scroll="#about-section">ABOUT</a>
    <a href="<?= SITE_URL ?>/pages/products.php">PRODUCTS</a>
    <a href="<?= SITE_URL ?>/#gallery-section" data-scroll="#gallery-section">GALLERY</a>
    <a href="<?= SITE_URL ?>/#contact-section" data-scroll="#contact-section">CONTACT</a>
    <a href="https://wa.me/<?= $waNumber ?>" class="nav-wa" target="_blank" rel="noopener">
      <span>💬</span> WhatsApp
    </a>
  </div>

  <div class="nav-toggle" id="nav-toggle">
    <span></span><span></span><span></span>
  </div>
</nav>
