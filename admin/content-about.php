<?php
require_once 'auth.php';
require_once 'content-helper.php';

$keys = ['about_title','about_p1','about_p2','about_p3','stat1_num','stat1_label','stat2_num','stat2_label','stat3_num','stat3_label','about_logo_url'];
$c = getContent($conn, $keys);

adminContentHeader('ℹ️ About Section', 'content-about');
?>

<div class="cms-note">Edit the "About Kantha" section on the homepage.</div>

<div class="content-section-card">
  <h3>About Content</h3>
  <div id="about-form">
    <div class="sc-group"><label>Section Title</label><input type="text" name="about_title" value="<?= htmlspecialchars($c['about_title']) ?>"></div>
    <div class="sc-group"><label>Paragraph 1</label><textarea name="about_p1"><?= htmlspecialchars($c['about_p1']) ?></textarea></div>
    <div class="sc-group"><label>Paragraph 2</label><textarea name="about_p2"><?= htmlspecialchars($c['about_p2']) ?></textarea></div>
    <div class="sc-group"><label>Mission Statement (Paragraph 3)</label><textarea name="about_p3"><?= htmlspecialchars($c['about_p3']) ?></textarea></div>
  </div>
  <button class="save-section-btn" onclick="saveSection(this,'about-form')">Save Content</button>
</div>

<div class="content-section-card">
  <h3>Statistics</h3>
  <div id="stats-form">
    <div class="sc-row">
      <div class="sc-group"><label>Stat 1 Number</label><input type="text" name="stat1_num" value="<?= htmlspecialchars($c['stat1_num']) ?>" placeholder="5+"></div>
      <div class="sc-group"><label>Stat 1 Label</label><input type="text" name="stat1_label" value="<?= htmlspecialchars($c['stat1_label']) ?>" placeholder="Years"></div>
    </div>
    <div class="sc-row">
      <div class="sc-group"><label>Stat 2 Number</label><input type="text" name="stat2_num" value="<?= htmlspecialchars($c['stat2_num']) ?>" placeholder="500+"></div>
      <div class="sc-group"><label>Stat 2 Label</label><input type="text" name="stat2_label" value="<?= htmlspecialchars($c['stat2_label']) ?>" placeholder="Happy Customers"></div>
    </div>
    <div class="sc-row">
      <div class="sc-group"><label>Stat 3 Number</label><input type="text" name="stat3_num" value="<?= htmlspecialchars($c['stat3_num']) ?>" placeholder="100%"></div>
      <div class="sc-group"><label>Stat 3 Label</label><input type="text" name="stat3_label" value="<?= htmlspecialchars($c['stat3_label']) ?>" placeholder="Natural"></div>
    </div>
  </div>
  <button class="save-section-btn" onclick="saveSection(this,'stats-form')">Save Statistics</button>
</div>

<div class="content-section-card">
  <h3>About Logo / Image</h3>
  <div id="about-logo-form">
    <div class="sc-group">
      <label>Image URL</label>
      <input type="text" name="about_logo_url" id="about-logo-url" value="<?= htmlspecialchars($c['about_logo_url']) ?>" placeholder="https://..." oninput="previewImg('about-logo-url','about-logo-preview')">
      <div class="img-preview" id="about-logo-preview" style="height:80px;margin-top:8px;">
        <?php if ($c['about_logo_url']): ?><img src="<?= htmlspecialchars(adminImg($c['about_logo_url'])) ?>" style="max-width:100%;max-height:100%;object-fit:contain;"><?php else: ?><span style="color:#aaa;font-size:13px;">Preview</span><?php endif; ?>
      </div>
    </div>
  </div>
  <button class="save-section-btn" onclick="saveSection(this,'about-logo-form')">Save Logo</button>
</div>

<?php adminContentFooter(); ?>
