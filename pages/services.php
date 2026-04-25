<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
$pageTitle = 'Our Services';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="page-header">
  <h1>Our Services</h1>
  <p>How we serve you — freshness from farm to your kitchen</p>
</div>

<section style="background:var(--cream);padding:4rem;">
  <div style="max-width:800px;margin:0 auto;">
    <div class="section-title">
      <h2>What We Offer</h2>
      <div class="title-sub">நாங்கள் வழங்குவது</div>
      <div class="divider"></div>
    </div>

    <div class="features-grid" style="margin-top:2rem;">
      <div class="feature-card" style="background:white;border:1px solid var(--cream-dark);color:var(--text-dark);">
        <div class="feature-icon">🌾</div>
        <h3 style="color:var(--green-dark);">Farm Fresh Products</h3>
        <p style="color:var(--text-mid);">Sourced directly from Tamil Nadu farmers. Every batch is freshly harvested and hygienically packed.</p>
      </div>
      <div class="feature-card" style="background:white;border:1px solid var(--cream-dark);color:var(--text-dark);">
        <div class="feature-icon">🚚</div>
        <h3 style="color:var(--green-dark);">Home Delivery</h3>
        <p style="color:var(--text-mid);">Fast and reliable delivery across India. Order via WhatsApp for quick processing.</p>
      </div>
      <div class="feature-card" style="background:white;border:1px solid var(--cream-dark);color:var(--text-dark);">
        <div class="feature-icon">📦</div>
        <h3 style="color:var(--green-dark);">Bulk Orders</h3>
        <p style="color:var(--text-mid);">Special pricing for bulk orders. Perfect for families, restaurants and organic stores.</p>
      </div>
      <div class="feature-card" style="background:white;border:1px solid var(--cream-dark);color:var(--text-dark);">
        <div class="feature-icon">💬</div>
        <h3 style="color:var(--green-dark);">WhatsApp Orders</h3>
        <p style="color:var(--text-mid);">Order easily via WhatsApp. Get instant confirmation and track your delivery.</p>
      </div>
    </div>

    <div style="text-align:center;margin-top:3rem;">
      <a href="<?= SITE_URL ?>/pages/products.php" class="btn-gold" style="padding:14px 36px;font-size:15px;">Browse Our Products →</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
