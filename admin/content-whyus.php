<?php
require_once 'auth.php';
require_once 'content-helper.php';

$keys = ['why_title'];
for ($i=1;$i<=6;$i++) { $keys[] = "why_feat{$i}_icon"; $keys[] = "why_feat{$i}_title"; $keys[] = "why_feat{$i}_desc"; }
$c = getContent($conn, $keys);

adminContentHeader('✅ Why Us Section', 'content-whyus');
?>

<div class="cms-note">Edit the "Why Choose Kantha?" section that appears below the hero banner.</div>

<div class="content-section-card">
  <h3>Section Title</h3>
  <div id="why-title-form">
    <div class="sc-group"><label>Section Heading</label><input type="text" name="why_title" value="<?= htmlspecialchars($c['why_title']) ?>"></div>
  </div>
  <button class="save-section-btn" onclick="saveSection(this,'why-title-form')">Save Title</button>
</div>

<?php for ($i=1;$i<=6;$i++): ?>
<div class="content-section-card">
  <h3>Feature Card <?= $i ?></h3>
  <div id="why-feat<?=$i?>-form">
    <div class="sc-row">
      <div class="sc-group"><label>Icon (emoji)</label><input type="text" name="why_feat<?=$i?>_icon" value="<?= htmlspecialchars($c["why_feat{$i}_icon"]) ?>" placeholder="🌿"></div>
      <div class="sc-group"><label>Title</label><input type="text" name="why_feat<?=$i?>_title" value="<?= htmlspecialchars($c["why_feat{$i}_title"]) ?>"></div>
    </div>
    <div class="sc-group"><label>Description</label><textarea name="why_feat<?=$i?>_desc"><?= htmlspecialchars($c["why_feat{$i}_desc"]) ?></textarea></div>
  </div>
  <button class="save-section-btn" onclick="saveSection(this,'why-feat<?=$i?>-form')">Save Card <?= $i ?></button>
</div>
<?php endfor; ?>

<?php adminContentFooter(); ?>
