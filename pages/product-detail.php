<?php
// pages/product-detail.php — Single Product Detail with Reviews
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: ' . SITE_URL . '/pages/products.php'); exit; }

$stmt = $conn->prepare("SELECT * FROM products WHERE id=? AND status='active'");
$stmt->bind_param('i', $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
if (!$p) { header('Location: ' . SITE_URL . '/pages/products.php'); exit; }

// Log product view
$conn->query("INSERT INTO product_views (product_id) VALUES ($id)");

// Fetch additional images
$resImages = $conn->query("SELECT * FROM product_images WHERE product_id=$id ORDER BY sort_order, id");
$extraImages = $resImages->fetch_all(MYSQLI_ASSOC);

// Reviews
$reviews = $conn->prepare("SELECT * FROM product_reviews WHERE product_id=? ORDER BY id DESC");
$reviews->bind_param('i', $id);
$reviews->execute();
$reviews = $reviews->get_result()->fetch_all(MYSQLI_ASSOC);

$avgRating = count($reviews) ? array_sum(array_column($reviews, 'rating')) / count($reviews) : 0;

// Handle review submission
$reviewError = $reviewSuccess = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $rName   = trim($_POST['r_name']   ?? '');
    $rText   = trim($_POST['r_text']   ?? '');
    $rRating = (int)($_POST['r_rating'] ?? 5);
    if ($rName && $rText) {
        $rDate = date('M Y');
        $ins = $conn->prepare("INSERT INTO product_reviews (product_id, name, rating, review_text, review_date) VALUES (?,?,?,?,?)");
        $ins->bind_param('isiss', $id, $rName, $rRating, $rText, $rDate);
        $ins->execute();
        $reviewSuccess = 'Thank you for your review!';
        header("Location: product-detail.php?id=$id&reviewed=1");
        exit;
    } else {
        $reviewError = 'Please fill in your name and review.';
    }
}

$waMsg  = urlencode("Hello Kantha! I want to order: {$p['name']}. Please let me know availability and price.");
$waLink = 'https://wa.me/' . WA_NUMBER . '?text=' . $waMsg;

$pageTitle = $p['name'];
$pageDesc  = mb_substr(strip_tags($p['description']), 0, 160);
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="page-header">
  <div class="page-header-title"><?= htmlspecialchars($p['name']) ?></div>
  <p><?= htmlspecialchars($p['category']) ?></p>
</div>

<div class="detail-content">
  <!-- Product Image -->
  <div class="detail-img-wrap">
    <div class="main-img-display" id="main-product-img">
      <?php if ($p['img_url'] || $p['img_path']): ?>
        <img src="<?= imgUrl($p['img_url'] ?: '/uploads/' . $p['img_path']) ?>"
             alt="<?= htmlspecialchars($p['name']) ?>">
      <?php else: ?>
        <div class="detail-img-placeholder">🌾</div>
      <?php endif; ?>
    </div>
    
    <?php if (!empty($extraImages)): ?>
    <div class="detail-img-gallery" style="display:flex; gap:10px; margin-top:15px; overflow-x:auto; padding-bottom:5px;">
        <!-- Show first image if exists -->
        <?php if ($p['img_url'] || $p['img_path']): ?>
          <div class="gallery-thumb active" onclick="changeMainImg('<?= imgUrl($p['img_url'] ?: '/uploads/' . $p['img_path']) ?>', this)" style="width:70px; height:70px; flex-shrink:0; border:2px solid #edc27d; border-radius:4px; overflow:hidden; cursor:pointer;">
             <img src="<?= imgUrl($p['img_url'] ?: '/uploads/' . $p['img_path']) ?>" style="width:100%; height:100%; object-fit:cover;">
          </div>
        <?php endif; ?>
        
        <?php foreach ($extraImages as $img): ?>
          <div class="gallery-thumb" onclick="changeMainImg('<?= SITE_URL . '/uploads/' . $img['img_path'] ?>', this)" style="width:70px; height:70px; flex-shrink:0; border:2px solid #eee; border-radius:4px; overflow:hidden; cursor:pointer;">
             <img src="<?= SITE_URL . '/uploads/' . $img['img_path'] ?>" style="width:100%; height:100%; object-fit:cover;">
          </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <!-- Product Info -->
  <div class="detail-info">
    <span class="detail-category"><?= htmlspecialchars($p['category']) ?></span>
    <h1><?= htmlspecialchars($p['name']) ?></h1>
    <?php if ($p['name_tamil']): ?>
      <div class="detail-tamil"><?= htmlspecialchars($p['name_tamil']) ?></div>
    <?php endif; ?>
    <p><?= nl2br(htmlspecialchars($p['description'])) ?></p>
    
    <?php if ($p['offer_price']): ?>
      <div class="detail-price-wrap" style="margin-bottom: 1.5rem;">
        <span style="text-decoration: line-through; color: #888; font-size: 1.1rem; margin-right: 12px;">₹<?= htmlspecialchars(str_replace(['₹', '/kg'], '', $p['price'])) ?>/kg</span>
        <span class="detail-price" style="display:inline-block; font-size: 1.8rem; font-weight: 800; color: #d32f2f;">₹<?= htmlspecialchars(str_replace(['₹', '/kg'], '', $p['offer_price'])) ?>/kg</span>
      </div>
    <?php elseif ($p['price']): ?>
      <div class="detail-price">₹<?= htmlspecialchars(str_replace(['₹', '/kg'], '', $p['price'])) ?>/kg</div>
    <?php endif; ?>

    <div class="detail-actions">
      <a href="<?= $waLink ?>" class="btn-wa-order" target="_blank" rel="noopener">
        💬 Order on WhatsApp
      </a>
      <a href="<?= SITE_URL ?>/pages/products.php" class="btn-outline" style="padding:13px 24px;">← All Products</a>
    </div>
  </div>
</div>

<!-- Reviews Section -->
<div class="product-reviews-section">
  <h2>Customer Reviews <small style="font-size:16px;color:#aaa;">(<?= count($reviews) ?>)</small></h2>

  <div class="reviews-summary">
    <div class="avg-rating">
      <div class="avg-num"><?= $avgRating ? number_format($avgRating, 1) : '—' ?></div>
      <div class="avg-stars">
        <?php if ($avgRating): echo str_repeat('★', round($avgRating)) . str_repeat('☆', 5 - round($avgRating)); endif; ?>
      </div>
      <div class="avg-count"><?= count($reviews) ? 'Based on ' . count($reviews) . ' review(s)' : 'No reviews yet' ?></div>
    </div>
  </div>

  <?php if (isset($_GET['reviewed'])): ?>
    <p style="background:#e8f5e9;color:#2e7d32;padding:10px 14px;border-radius:8px;margin-bottom:1rem;">✅ Thank you for your review!</p>
  <?php endif; ?>

  <!-- Add Review Form -->
  <div class="add-review-form" style="margin-top:0; margin-bottom: 2.5rem;">
    <h3>Write a Review</h3>
    <?php if ($reviewError): ?>
      <p style="color:#c62828;margin-bottom:1rem;"><?= htmlspecialchars($reviewError) ?></p>
    <?php endif; ?>
    <form method="POST">
      <div class="rf-group">
        <label>Your Name</label>
        <input type="text" name="r_name" placeholder="Your name" required>
      </div>
      <div class="rf-group">
        <label>Rating</label>
        <div class="star-select" id="star-select">
          <span class="active" onclick="setReviewStar(1)">★</span>
          <span class="active" onclick="setReviewStar(2)">★</span>
          <span class="active" onclick="setReviewStar(3)">★</span>
          <span class="active" onclick="setReviewStar(4)">★</span>
          <span class="active" onclick="setReviewStar(5)">★</span>
        </div>
        <input type="hidden" name="r_rating" id="review-rating" value="5">
      </div>
      <div class="rf-group">
        <label>Your Review</label>
        <textarea name="r_text" placeholder="Share your experience with this product..." required></textarea>
      </div>
      <button type="submit" name="submit_review" class="btn-gold" style="padding:10px 24px;">Submit Review</button>
    </form>
  </div>

  <!-- Review List -->
  <div class="review-list">
    <?php if (!empty($reviews)): ?>
      <?php foreach ($reviews as $r): ?>
        <div class="review-item">
          <div class="ri-avatar">
            <?php if ($r['avatar_url']): ?>
              <img src="<?= htmlspecialchars($r['avatar_url']) ?>" alt="<?= htmlspecialchars($r['name']) ?>">
            <?php else: ?>
              <?= htmlspecialchars(mb_strtoupper(mb_substr($r['name'], 0, 2))) ?>
            <?php endif; ?>
          </div>
          <div class="ri-body">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:4px;">
              <span class="ri-name"><?= htmlspecialchars($r['name']) ?></span>
              <span class="ri-stars"><?= str_repeat('★', (int)$r['rating']) . str_repeat('☆', 5 - (int)$r['rating']) ?></span>
              <span class="ri-date"><?= htmlspecialchars($r['review_date']) ?></span>
            </div>
            <div class="ri-text"><?= htmlspecialchars($r['review_text']) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p style="color:#aaa;text-align:center;padding:1.5rem;">No reviews yet. Be the first to review!</p>
    <?php endif; ?>
  </div>
</div>

<script>
function setReviewStar(n) {
  document.getElementById('review-rating').value = n;
  document.querySelectorAll('#star-select span').forEach((s, i) => s.classList.toggle('active', i < n));
}

function changeMainImg(src, thumb){
  const mainWrap = document.getElementById('main-product-img');
  mainWrap.innerHTML = `<img src="${src}" alt="Product Image">`;
  
  document.querySelectorAll('.gallery-thumb').forEach(t => {
    t.style.borderColor = '#eee';
  });
  thumb.style.borderColor = '#edc27d';
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
