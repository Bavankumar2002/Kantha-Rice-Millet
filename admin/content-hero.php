<?php
require_once 'auth.php';
require_once 'content-helper.php';

$keys = ['hero_title','hero_subtitle','hero_badge','hero_desc','hero_btn1','hero_btn2','hero_logo_url','hero_image_url'];
$c = getContent($conn, $keys);

adminContentHeader('🏠 Hero Section', 'content-hero');
?>

<div class="cms-note">Edit the homepage banner/hero section. Changes appear instantly on the live site after saving.</div>

<div class="content-section-card">
  <h3>Hero Banner Content</h3>
  <div id="hero-form">
    <div class="sc-group"><label>Main Title</label><textarea name="hero_title"><?= htmlspecialchars($c['hero_title']) ?></textarea></div>
    <div class="sc-row">
      <div class="sc-group"><label>Subtitle / Tagline</label><input type="text" name="hero_subtitle" value="<?= htmlspecialchars($c['hero_subtitle']) ?>"></div>
      <div class="sc-group"><label>Badge Text</label><input type="text" name="hero_badge" value="<?= htmlspecialchars($c['hero_badge']) ?>"></div>
    </div>
    <div class="sc-group"><label>Description</label><textarea name="hero_desc"><?= htmlspecialchars($c['hero_desc']) ?></textarea></div>
    <div class="sc-row">
      <div class="sc-group"><label>Button 1 Text</label><input type="text" name="hero_btn1" value="<?= htmlspecialchars($c['hero_btn1']) ?>"></div>
      <div class="sc-group"><label>Button 2 Text</label><input type="text" name="hero_btn2" value="<?= htmlspecialchars($c['hero_btn2']) ?>"></div>
    </div>
    
    <div class="sc-row">
      <div class="sc-group">
        <label>Site Logo (Navbar)</label>
        <div style="display:flex;gap:10px;align-items:center;margin-bottom:8px;">
          <input type="text" name="hero_logo_url" id="hero-logo-url" value="<?= htmlspecialchars($c['hero_logo_url']) ?>" placeholder="Image URL (or upload)" oninput="previewImg('hero-logo-url','hero-logo-preview')" style="flex:1;">
          <div class="img-file-upload" style="cursor:pointer;background:#f0f0f0;padding:8px 12px;border:1px solid #ccc;border-radius:4px;" onclick="document.getElementById('hero-logo-file').click()">
              Upload
              <input type="file" name="hero_logo_file" id="hero-logo-file" accept="image/*" style="display:none" onchange="previewFileField(this, 'hero-logo-preview')">
          </div>
        </div>
        <div class="img-preview" id="hero-logo-preview" style="height:80px;margin-top:8px;">
          <?php if ($c['hero_logo_url']): ?><img src="<?= htmlspecialchars(adminImg($c['hero_logo_url'])) ?>" style="max-width:100%;max-height:100%;object-fit:contain;"><?php else: ?><span style="color:#aaa;font-size:13px;">Image preview</span><?php endif; ?>
        </div>
      </div>

      <div class="sc-group">
        <label>Hero Right-Side Image</label>
        <div style="display:flex;gap:10px;align-items:center;margin-bottom:8px;">
          <input type="text" name="hero_image_url" id="hero-image-url" value="<?= htmlspecialchars($c['hero_image_url']) ?>" placeholder="Image URL (or upload)" oninput="previewImg('hero-image-url','hero-image-preview')" style="flex:1;">
          <div class="img-file-upload" style="cursor:pointer;background:#f0f0f0;padding:8px 12px;border:1px solid #ccc;border-radius:4px;" onclick="document.getElementById('hero-image-file').click()">
              Upload
              <input type="file" name="hero_image_file" id="hero-image-file" accept="image/*" style="display:none" onchange="previewFileField(this, 'hero-image-preview')">
          </div>
        </div>
        <div class="img-preview" id="hero-image-preview" style="height:80px;margin-top:8px;">
          <?php if ($c['hero_image_url']): ?><img src="<?= htmlspecialchars(adminImg($c['hero_image_url'])) ?>" style="max-width:100%;max-height:100%;object-fit:contain;"><?php else: ?><span style="color:#aaa;font-size:13px;">No image</span><?php endif; ?>
        </div>
      </div>
    </div>
  </div>
  <button class="save-section-btn" style="margin-top:1rem;" onclick="saveSection(this,'hero-form')">Save Changes</button>
</div>

<?php adminContentFooter(); ?>
