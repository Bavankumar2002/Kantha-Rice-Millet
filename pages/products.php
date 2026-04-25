<?php
// pages/products.php — All Products with Left Sidebar Filter
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';

// Get categories
$categories = $conn->query("SELECT DISTINCT category FROM products WHERE status='active' ORDER BY category")->fetch_all(MYSQLI_ASSOC);

// Get all active products
$products = $conn->query("SELECT * FROM products WHERE status='active' ORDER BY sort_order, id")->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'All Products';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="page-header">
  <h1>Our Products</h1>
  <p>Fresh, natural and traditionally processed grains from Tamil Nadu</p>
</div>

<div class="all-products-content">
  <!-- Left Sidebar Filter -->
  <div class="filter-sidebar">
    <h3>🔍 Filter By</h3>
    <button class="filter-btn active" data-cat="all">All Products (<?= count($products) ?>)</button>
    <?php foreach ($categories as $cat): ?>
      <?php $count = count(array_filter($products, fn($p) => $p['category'] === $cat['category'])); ?>
      <button class="filter-btn" data-cat="<?= htmlspecialchars($cat['category']) ?>">
        <?= htmlspecialchars($cat['category']) ?> (<?= $count ?>)
      </button>
    <?php endforeach; ?>
  </div>

  <!-- Products Grid -->
  <div>
    <a class="back-btn" href="<?= SITE_URL ?>">← Back to Home</a>
    <div class="all-products-grid" id="all-products-grid">
      <?php if (!empty($products)): ?>
        <?php foreach ($products as $p): ?>
        <a class="product-card" href="product-detail.php?id=<?= $p['id'] ?>" data-category="<?= htmlspecialchars($p['category']) ?>">
          <div class="product-img">
            <?php if ($p['img_url'] || $p['img_path']): ?>
              <img src="<?= imgUrl($p['img_url'] ?: '/uploads/' . $p['img_path']) ?>"
                   alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy">
            <?php else: ?>
              <div class="no-img">🌾</div>
            <?php endif; ?>
          </div>
          <div class="product-info">
            <h3><?= htmlspecialchars($p['name']) ?></h3>
            <?php if ($p['name_tamil']): ?>
              <div class="tamil"><?= htmlspecialchars($p['name_tamil']) ?></div>
            <?php endif; ?>
            <p><?= htmlspecialchars(mb_substr($p['description'], 0, 80)) ?>...</p>
            <span class="product-tag"><?= htmlspecialchars($p['category']) ?></span>
            <div class="price-row">
              <?php if (!empty($p['offer_price'])): ?>
                <div style="margin-top:8px;">
                  <span style="text-decoration: line-through; color: #888; font-size: 0.9em; margin-right: 8px;">₹<?= htmlspecialchars(str_replace(['₹', '/kg'], '', $p['price'])) ?>/kg</span>
                  <span style="font-weight: 700; color: #d32f2f; font-size: 1.1em;">₹<?= htmlspecialchars(str_replace(['₹', '/kg'], '', $p['offer_price'])) ?>/kg</span>
                </div>
              <?php elseif (!empty($p['price'])): ?>
                <div style="margin-top:8px; font-weight: 700; color: var(--green-dark);">₹<?= htmlspecialchars(str_replace(['₹', '/kg'], '', $p['price'])) ?>/kg</div>
              <?php endif; ?>
            </div>
          </div>
        </a>
        <?php endforeach; ?>
      <?php else: ?>
        <p style="color:#aaa;text-align:center;padding:3rem;width:100%;">No products found. Please check back soon.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
