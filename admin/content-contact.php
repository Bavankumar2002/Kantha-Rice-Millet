<?php
require_once 'auth.php';
require_once 'content-helper.php';

$keys = ['contact_title','contact_info_title','contact_form_title','contact_phone','contact_email','contact_address','contact_wa'];
$c = getContent($conn, $keys);

adminContentHeader('📞 Contact Section', 'content-contact');
?>

<div class="cms-note">Edit contact information displayed on the homepage and contact page.</div>

<div class="content-section-card">
  <h3>Contact Details</h3>
  <div id="contact-form">
    <div class="sc-row">
      <div class="sc-group"><label>Section Title</label><input type="text" name="contact_title" value="<?= htmlspecialchars($c['contact_title']) ?>"></div>
      <div class="sc-group"><label>Info Panel Title</label><input type="text" name="contact_info_title" value="<?= htmlspecialchars($c['contact_info_title']) ?>"></div>
    </div>
    <div class="sc-group"><label>Form Panel Title</label><input type="text" name="contact_form_title" value="<?= htmlspecialchars($c['contact_form_title']) ?>"></div>
    <div class="sc-row">
      <div class="sc-group"><label>Phone Number</label><input type="text" name="contact_phone" value="<?= htmlspecialchars($c['contact_phone']) ?>" placeholder="+91 90807 05064"></div>
      <div class="sc-group"><label>Email Address</label><input type="email" name="contact_email" value="<?= htmlspecialchars($c['contact_email']) ?>" placeholder="kantha@gmail.com"></div>
    </div>
    <div class="sc-group"><label>Address</label><input type="text" name="contact_address" value="<?= htmlspecialchars($c['contact_address']) ?>" placeholder="Tamil Nadu, India"></div>
    <div class="sc-group"><label>WhatsApp Link</label><input type="text" name="contact_wa" value="<?= htmlspecialchars($c['contact_wa']) ?>" placeholder="https://wa.me/919080705064"></div>
  </div>
  <button class="save-section-btn" onclick="saveSection(this,'contact-form')">Save Contact Info</button>
</div>

<?php adminContentFooter(); ?>
