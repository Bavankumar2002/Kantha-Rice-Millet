<?php
// index.php — Home Page
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/db.php';

// Helper: get site content
if (!function_exists('sc')) {
    function sc(mysqli $conn, string $key, string $default = ''): string {
        static $cache = [];
        if (isset($cache[$key])) return $cache[$key];
        $stmt = $conn->prepare("SELECT value FROM site_content WHERE `key`=?");
        $stmt->bind_param('s', $key);
        $stmt->execute();
        $r = $stmt->get_result()->fetch_assoc();
        return $cache[$key] = ($r ? $r['value'] : $default);
    }
}

// Get home page data
$heroTitle   = sc($conn, 'hero_title',   "Pure Grains,\nAncient Wisdom");
$heroBadge   = sc($conn, 'hero_badge',   'Farm to Table · Tamil Nadu');
$heroSub     = sc($conn, 'hero_subtitle','Traditional Rice Millet N Poha');
$heroDesc    = sc($conn, 'hero_desc',    'Bringing you the finest traditional rice varieties, millets, and poha.');
$heroBtn1    = sc($conn, 'hero_btn1',    'Explore Products');
$heroBtn2    = sc($conn, 'hero_btn2',    'Order on WhatsApp');
$heroLogoUrl  = sc($conn, 'hero_logo_url','');
$heroImageUrl = sc($conn, 'hero_image_url', '');
$waUrl        = sc($conn, 'contact_wa',   'https://wa.me/919080705064');

// Why features
$whyTitle = sc($conn, 'why_title', 'Why Choose Kantha?');
$features = [];
for ($i = 1; $i <= 6; $i++) {
    $features[] = [
        'icon'  => sc($conn, "why_feat{$i}_icon",  '🌿'),
        'title' => sc($conn, "why_feat{$i}_title", 'Feature'),
        'desc'  => sc($conn, "why_feat{$i}_desc",  ''),
    ];
}

// About
$aboutTitle = sc($conn, 'about_title', 'About Kantha');
$aboutP1    = sc($conn, 'about_p1',    '');
$aboutP2    = sc($conn, 'about_p2',    '');
$aboutP3    = sc($conn, 'about_p3',    '');
$stat1Num   = sc($conn, 'stat1_num',   '5+');
$stat1Lbl   = sc($conn, 'stat1_label', 'Years');
$stat2Num   = sc($conn, 'stat2_num',   '500+');
$stat2Lbl   = sc($conn, 'stat2_label', 'Happy Customers');
$stat3Num   = sc($conn, 'stat3_num',   '100%');
$stat3Lbl   = sc($conn, 'stat3_label', 'Natural');
$aboutLogo  = sc($conn, 'about_logo_url', '');

// Products — show 5 random active products
$products = $conn->query("SELECT * FROM products WHERE status='active' ORDER BY RAND() LIMIT 5")->fetch_all(MYSQLI_ASSOC);
$productCount = $conn->query("SELECT COUNT(*) as c FROM products WHERE status='active'")->fetch_assoc()['c'] ?? 0;

// Gallery — first 7 items
$galleryItems = $conn->query("SELECT * FROM gallery WHERE status='active' ORDER BY sort_order, id")->fetch_all(MYSQLI_ASSOC);
$galleryNote  = sc($conn, 'gallery_note', '');

// Site Reviews
$siteReviews = $conn->query("SELECT * FROM site_reviews WHERE status='active' ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);

// Contact
$contactPhone    = sc($conn, 'contact_phone',     '+91 90807 05064');
$contactEmail    = sc($conn, 'contact_email',     'kantha@gmail.com');
$contactAddress  = sc($conn, 'contact_address',   'Tamil Nadu, India');
$contactInfoTitle= sc($conn, 'contact_info_title','Get In Touch');
$contactFormTitle= sc($conn, 'contact_form_title','Send a Message');

// Active products for contact dropdown
$activeProducts = $conn->query("SELECT name FROM products WHERE status='active' ORDER BY sort_order, id")->fetch_all(MYSQLI_ASSOC);

$pageTitle = SITE_NAME;
include __DIR__ . '/includes/header.php';
?>

<?php include __DIR__ . '/includes/navbar.php'; ?>

<!-- ════════════════════ HERO ════════════════════ -->
<section class="hero">
  <div class="hero-text">
    <div class="hero-badge"><?= htmlspecialchars($heroBadge) ?></div>
    <h1><?= nl2br(htmlspecialchars($heroTitle)) ?></h1>
    <div class="hero-sub"><?= htmlspecialchars($heroSub) ?></div>
    <p><?= htmlspecialchars($heroDesc) ?></p>
    <div class="hero-btns">
      <a href="pages/products.php" class="btn-gold"><?= htmlspecialchars($heroBtn1) ?></a>
      <a href="<?= htmlspecialchars($waUrl) ?>" class="btn-outline" target="_blank" rel="noopener">💬 <?= htmlspecialchars($heroBtn2) ?></a>
    </div>
  </div>
  <div class="hero-logo-wrap">
    <?php if ($heroImageUrl): ?>
      <img src="<?= imgUrl($heroImageUrl) ?>" alt="Hero Image">
    <?php elseif ($heroLogoUrl): ?>
      <img src="<?= imgUrl($heroLogoUrl) ?>" alt="Kantha Logo">
    <?php else: ?>
      <div class="hero-logo-placeholder">🌾</div>
    <?php endif; ?>
  </div>
</section>

<!-- ════════════════════ WHY CHOOSE KANTHA ════════════════════ -->
<section class="why-us">
  <div class="section-title">
    <h2><?= htmlspecialchars($whyTitle) ?></h2>
    <div class="title-sub">கந்தாவை ஏன் தேர்வு செய்ய வேண்டும்?</div>
    <div class="divider"></div>
  </div>
  <div class="features-grid">
    <?php foreach ($features as $f): ?>
    <div class="feature-card">
      <div class="feature-icon"><?= htmlspecialchars($f['icon']) ?></div>
      <h3><?= htmlspecialchars($f['title']) ?></h3>
      <p><?= htmlspecialchars($f['desc']) ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ════════════════════ PRODUCTS ════════════════════ -->
<section class="products" id="products-section">
  <div class="section-title">
    <h2>Our Products</h2>
    <div class="title-sub">எங்கள் தயாரிப்புகள்</div>
    <div class="divider"></div>
  </div>
  <div class="products-grid">
    <?php foreach ($products as $p): ?>
    <a class="product-card" href="pages/product-detail.php?id=<?= $p['id'] ?>" data-category="<?= htmlspecialchars($p['category']) ?>">
      <div class="product-img">
        <?php if ($p['img_url'] || $p['img_path']): ?>
          <img src="<?= imgUrl($p['img_url'] ?: '/uploads/' . $p['img_path']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy">
        <?php else: ?>
          <div class="no-img">🌾</div>
        <?php endif; ?>
      </div>
      <div class="product-info">
        <h3><?= htmlspecialchars($p['name']) ?></h3>
        <?php if ($p['name_tamil']): ?>
          <div class="tamil"><?= htmlspecialchars($p['name_tamil']) ?></div>
        <?php endif; ?>
        <p><?= htmlspecialchars(mb_substr($p['description'], 0, 70)) ?>...</p>
        <span class="product-tag"><?= htmlspecialchars($p['category']) ?></span>
        <div class="price-row">
          <?php if (!empty($p['offer_price'])): ?>
            <div style="margin-top:8px;">
              <span style="text-decoration: line-through; color: #888; font-size: 0.9em; margin-right: 8px;">₹<?= htmlspecialchars(str_replace(['₹', '/kg'], '', $p['price'])) ?>/kg</span>
              <span style="font-weight: 700; color: #1B3A1F; font-size: 1.1em;">₹<?= htmlspecialchars(str_replace(['₹', '/kg'], '', $p['offer_price'])) ?>/kg</span>
            </div>
          <?php elseif (!empty($p['price'])): ?>
            <div style="margin-top:8px; font-weight: 700; color: var(--green-dark);">₹<?= htmlspecialchars(str_replace(['₹', '/kg'], '', $p['price'])) ?>/kg</div>
          <?php endif; ?>
        </div>
      </div>
    </a>
    <?php endforeach; ?>
    <?php if (empty($products)): ?>
      <p style="color:#aaa;text-align:center;padding:2rem;width:100%;">Products will appear here once added from the admin panel.</p>
    <?php endif; ?>
  </div>
  <div class="view-more-wrap">
    <a href="pages/products.php" class="btn-gold" style="padding:14px 36px;font-size:15px;">View More Products →</a>
  </div>
</section>

<!-- ════════════════════ ABOUT ════════════════════ -->
<section class="about" id="about-section">
  <div class="about-inner">
    <div class="about-text">
      <h2><?= htmlspecialchars($aboutTitle) ?></h2>
      <div class="sub">கந்தா பற்றி</div>
      <?php if ($aboutP1): ?><p><?= htmlspecialchars($aboutP1) ?></p><?php endif; ?>
      <?php if ($aboutP2): ?><p><?= htmlspecialchars($aboutP2) ?></p><?php endif; ?>
      <?php if ($aboutP3): ?><p><strong>Our mission:</strong> <?= htmlspecialchars($aboutP3) ?></p><?php endif; ?>
      <div class="stats-row">
        <div class="stat"><div class="stat-num"><?= htmlspecialchars($stat1Num) ?></div><div class="stat-label"><?= htmlspecialchars($stat1Lbl) ?></div></div>
        <div class="stat"><div class="stat-num"><?= htmlspecialchars($stat2Num) ?></div><div class="stat-label"><?= htmlspecialchars($stat2Lbl) ?></div></div>
        <div class="stat"><div class="stat-num"><?= $productCount ?></div><div class="stat-label">Products</div></div>
        <div class="stat"><div class="stat-num"><?= htmlspecialchars($stat3Num) ?></div><div class="stat-label"><?= htmlspecialchars($stat3Lbl) ?></div></div>
      </div>
    </div>
    <div class="about-visual">
      <div class="about-logo-ring">
        <?php if ($aboutLogo): ?>
          <img src="<?= imgUrl($aboutLogo) ?>" alt="Kantha">
        <?php else: ?>
          <div class="about-logo-placeholder">🌾</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<!-- ════════════════════ GALLERY ════════════════════ -->
<section class="gallery" id="gallery-section">
  <div class="section-title">
    <h2>Gallery</h2>
    <div class="title-sub">படங்கள்</div>
    <div class="divider"></div>
  </div>

  <?php
  // Split gallery: first 7 visible, rest in expandable
  $galleryVisible = array_slice($galleryItems, 0, 7);
  $galleryHidden  = array_slice($galleryItems, 7, 18); // max 25 total
  // Placeholder colours for empty slots
  $placeholders = ['#c8e6c9','#fff9c4','#ffe0b2','#e1f5fe','#f3e5f5','#fce4ec','#e8f5e9'];
  $emojis = ['🌾','🍚','🌿','🥣','🏺','🌻','🫘'];
  ?>

  <div class="gallery-grid" id="gallery-grid">
    <?php if (count($galleryVisible) > 0): ?>
      <?php foreach ($galleryVisible as $idx => $g): ?>
        <div class="gallery-item<?= $idx === 0 ? ' gi-large' : '' ?>">
          <?php if ($g['img_url'] || $g['img_path']): ?>
            <img src="<?= imgUrl($g['img_url'] ?: '/uploads/' . $g['img_path']) ?>"
                 alt="<?= htmlspecialchars($g['caption'] ?: 'Kantha Gallery') ?>" loading="lazy">
          <?php else: ?>
            <?= $emojis[$idx % count($emojis)] ?>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <?php foreach ($placeholders as $idx => $color): ?>
        <div class="gallery-item<?= $idx === 0 ? ' gi-large' : '' ?>" style="background:<?= $color ?>">
          <?= $emojis[$idx % count($emojis)] ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <?php if (!empty($galleryHidden)): ?>
  <div class="gallery-extra" id="gallery-extra">
    <?php foreach ($galleryHidden as $idx => $g): ?>
      <div class="gallery-item" style="background:<?= $placeholders[$idx % count($placeholders)] ?>">
        <?php if ($g['img_url'] || $g['img_path']): ?>
          <img src="<?= imgUrl($g['img_url'] ?: '/uploads/' . $g['img_path']) ?>"
               alt="<?= htmlspecialchars($g['caption'] ?: 'Gallery') ?>" loading="lazy">
        <?php else: ?>
          <?= $emojis[$idx % count($emojis)] ?>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <div class="gallery-view-more">
    <button class="view-gallery-btn" id="gallery-more-btn">🖼️ View More Photos</button>
  </div>
  <?php if ($galleryNote): ?>
    <p style="text-align:center;margin-top:1rem;color:#666;font-size:13px;font-style:italic;"><?= htmlspecialchars($galleryNote) ?></p>
  <?php endif; ?>
</section>

<!-- ════════════════════ REVIEWS ════════════════════ -->
<section class="reviews" id="reviews-section">
  <div class="section-title">
    <h2>Customer Reviews</h2>
    <div class="title-sub">வாடிக்கையாளர் கருத்துகள்</div>
    <div class="divider"></div>
  </div>
  <div class="owl-carousel owl-theme" id="reviews-carousel">
    <?php if (!empty($siteReviews)): ?>
      <?php foreach ($siteReviews as $r): ?>
      <div class="review-card">
        <div class="review-avatar">
          <?php if ($r['avatar_url']): ?>
            <img src="<?= imgUrl($r['avatar_url']) ?>" alt="<?= htmlspecialchars($r['name']) ?>">
          <?php else: ?>
            <?= htmlspecialchars(mb_substr($r['name'], 0, 1)) ?>
          <?php endif; ?>
        </div>
        <div class="review-stars"><?= str_repeat('★', (int)$r['rating']) . str_repeat('☆', 5 - (int)$r['rating']) ?></div>
        <div class="review-text">"<?= htmlspecialchars($r['review_text']) ?>"</div>
        <div class="review-name"><?= htmlspecialchars($r['name']) ?></div>
        <?php if ($r['location']): ?>
          <div class="review-location">📍 <?= htmlspecialchars($r['location']) ?></div>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="review-card">
        <div class="review-stars">★★★★★</div>
        <div class="review-text">"Amazing quality rice and millets! Highly recommend Kantha products."</div>
        <div class="review-name">Sample Customer</div>
        <div class="review-location">📍 Tamil Nadu</div>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- ════════════════════ CONTACT ════════════════════ -->
<section class="contact" id="contact-section">
  <div class="section-title">
    <h2>Contact Us</h2>
    <div class="title-sub">தொடர்பு கொள்ளுங்கள்</div>
    <div class="divider"></div>
  </div>
  <div class="contact-grid">
    <!-- Left: Get In Touch -->
    <div class="contact-info">
      <h3><?= htmlspecialchars($contactInfoTitle) ?></h3>
      <div class="contact-item">
        <div class="contact-icon">📞</div>
        <div class="contact-detail"><p>Phone</p><span><?= htmlspecialchars($contactPhone) ?></span></div>
      </div>
      <div class="contact-item">
        <div class="contact-icon">✉️</div>
        <div class="contact-detail"><p>Email</p><span><?= htmlspecialchars($contactEmail) ?></span></div>
      </div>
      <div class="contact-item">
        <div class="contact-icon">📍</div>
        <div class="contact-detail"><p>Address</p><span><?= htmlspecialchars($contactAddress) ?></span></div>
      </div>
      <a href="<?= htmlspecialchars($waUrl) ?>" class="wa-btn" target="_blank" rel="noopener">
        <span style="font-size:20px">💬</span> Order on WhatsApp
      </a>
    </div>
    <!-- Right: Send Message -->
    <div class="contact-form">
      <h3><?= htmlspecialchars($contactFormTitle) ?></h3>
      <div class="form-success" id="form-success"></div>
      <form id="contact-form">
        <div class="form-group">
          <label>Your Name / உங்கள் பெயர்</label>
          <input type="text" name="name" placeholder="Enter your name" required>
        </div>
        <div class="form-group">
          <label>Phone Number</label>
          <input type="tel" name="phone" placeholder="+91 XXXXX XXXXX">
        </div>
        <div class="form-group">
          <label>Product Interested In</label>
          <select name="product">
            <option value="">Select a product</option>
            <?php foreach ($activeProducts as $ap): ?>
              <option value="<?= htmlspecialchars($ap['name']) ?>"><?= htmlspecialchars($ap['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Message</label>
          <textarea name="message" placeholder="Your message or order details..." required></textarea>
        </div>
        <button type="submit" class="btn-gold" style="width:100%;padding:12px;font-size:15px;border-radius:8px;">Send Message ➤</button>
      </form>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
