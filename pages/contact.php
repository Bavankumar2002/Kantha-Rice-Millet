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

$activeProducts = $conn->query("SELECT name FROM products WHERE status='active' ORDER BY sort_order")->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Contact Us';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="page-header">
  <h1>Contact Us</h1>
  <p>Get in touch with Kantha — we're happy to help</p>
</div>

<section class="contact contact-page">
  <div class="contact-grid">
    <div class="contact-info">
      <h3><?= htmlspecialchars(sc($conn, 'contact_info_title', 'Get In Touch')) ?></h3>
      <div class="contact-item">
        <div class="contact-icon">📞</div>
        <div class="contact-detail"><p>Phone</p><span><?= htmlspecialchars(sc($conn, 'contact_phone', '+91 90807 05064')) ?></span></div>
      </div>
      <div class="contact-item">
        <div class="contact-icon">✉️</div>
        <div class="contact-detail"><p>Email</p><span><?= htmlspecialchars(sc($conn, 'contact_email', '')) ?></span></div>
      </div>
      <div class="contact-item">
        <div class="contact-icon">📍</div>
        <div class="contact-detail"><p>Address</p><span><?= htmlspecialchars(sc($conn, 'contact_address', 'Tamil Nadu, India')) ?></span></div>
      </div>
      <a href="<?= htmlspecialchars(sc($conn, 'contact_wa', 'https://wa.me/919080705064')) ?>" class="wa-btn" target="_blank" rel="noopener">
        <span style="font-size:20px">💬</span> Order on WhatsApp
      </a>
    </div>
    <div class="contact-form">
      <h3><?= htmlspecialchars(sc($conn, 'contact_form_title', 'Send a Message')) ?></h3>
      <div class="form-success" id="form-success"></div>
      <form id="contact-form">
        <div class="form-group"><label>Your Name</label><input type="text" name="name" placeholder="Enter your name" required></div>
        <div class="form-group"><label>Phone Number</label><input type="tel" name="phone" placeholder="+91 XXXXX XXXXX"></div>
        <div class="form-group">
          <label>Product Interested In</label>
          <select name="product">
            <option value="">Select a product</option>
            <?php foreach ($activeProducts as $ap): ?>
              <option value="<?= htmlspecialchars($ap['name']) ?>"><?= htmlspecialchars($ap['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group"><label>Message</label><textarea name="message" placeholder="Your message..." required></textarea></div>
        <button type="submit" class="btn-gold" style="width:100%;padding:12px;font-size:15px;border-radius:8px;">Send Message ➤</button>
      </form>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
