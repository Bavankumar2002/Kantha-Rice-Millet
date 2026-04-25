<?php
require_once 'auth.php';
require_once 'content-helper.php';

$keys = ['footer_brand','footer_copy','gallery_title','gallery_note'];
$c = getContent($conn, $keys);

adminContentHeader('🔗 Footer Section', 'content-footer');
?>

<div class="cms-note">Edit footer content and gallery section labels.</div>

<div class="content-section-card">
  <h3>Footer Content</h3>
  <div id="footer-form">
    <div class="sc-group"><label>Brand Name (Footer Left)</label><input type="text" name="footer_brand" value="<?= htmlspecialchars($c['footer_brand']) ?>" placeholder="KANTHA · கந்தா"></div>
    <div class="sc-group"><label>Copyright Text</label><input type="text" name="footer_copy" value="<?= htmlspecialchars($c['footer_copy']) ?>" placeholder="© 2025 Kantha..."></div>
  </div>
  <button class="save-section-btn" onclick="saveSection(this,'footer-form')">Save Footer</button>
</div>

<div class="content-section-card">
  <h3>Gallery Section Labels</h3>
  <div id="gallery-form">
    <div class="sc-group"><label>Gallery Section Title</label><input type="text" name="gallery_title" value="<?= htmlspecialchars($c['gallery_title']) ?>"></div>
    <div class="sc-group"><label>Gallery Note (shown below images)</label><input type="text" name="gallery_note" value="<?= htmlspecialchars($c['gallery_note']) ?>" placeholder="Gallery photos will be updated..."></div>
  </div>
  <button class="save-section-btn" onclick="saveSection(this,'gallery-form')">Save Gallery Labels</button>
</div>

<?php adminContentFooter(); ?>
