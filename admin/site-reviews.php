<?php
require_once 'auth.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'save') {
    $id     = (int)($_POST['id'] ?? 0);
    $name   = trim($_POST['name']   ?? '');
    $loc    = trim($_POST['location'] ?? '');
    $rating = (int)($_POST['rating'] ?? 5);
    $text   = trim($_POST['review_text'] ?? '');
    $avatar = trim($_POST['avatar_url'] ?? '');
    $date   = trim($_POST['review_date'] ?? '');
    $status = $_POST['status'] ?? 'active';
    if ($id) {
        $stmt = $conn->prepare("UPDATE site_reviews SET name=?,location=?,rating=?,review_text=?,avatar_url=?,review_date=?,status=? WHERE id=?");
        $stmt->bind_param('ssissssi',$name,$loc,$rating,$text,$avatar,$date,$status,$id);
    } else {
        $stmt = $conn->prepare("INSERT INTO site_reviews (name,location,rating,review_text,avatar_url,review_date,status) VALUES (?,?,?,?,?,?,?)");
        $stmt->bind_param('ssissss',$name,$loc,$rating,$text,$avatar,$date,$status);
    }
    $stmt->execute();
    header('Location: site-reviews.php'); exit;
}

if ($action === 'delete') {
    $id = (int)($_GET['id'] ?? 0);
    $conn->query("DELETE FROM site_reviews WHERE id=$id");
    header('Location: site-reviews.php'); exit;
}

$reviews = $conn->query("SELECT * FROM site_reviews ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Site Reviews — Kantha Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css">
</head>
<body>
<div class="cms-layout">
  <?php include 'sidebar.php'; ?>
  <div class="cms-main">
    <div class="cms-topbar">
      <button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>
      <h2>⭐ Site Reviews</h2>
      <button class="add-btn" onclick="openModal()">+ Add Review</button>
    </div>
    <div class="cms-body">
      <div class="cms-note">These reviews appear in the homepage customer reviews carousel.</div>
      <div class="admin-table-wrap">
      <table class="admin-table">
        <thead><tr><th>Avatar</th><th>Reviewer</th><th>Rating</th><th>Review</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if (!empty($reviews)): ?>
          <?php foreach ($reviews as $r): ?>
          <tr>
            <td><div class="tbl-img"><?= $r['avatar_url'] ? "<img src='{$r['avatar_url']}' alt=''>" : mb_strtoupper(mb_substr($r['name'],0,1)) ?></div></td>
            <td><div class="tbl-name"><?= htmlspecialchars($r['name']) ?></div><div class="tbl-sub">📍 <?= htmlspecialchars($r['location']) ?></div></td>
            <td><?= str_repeat('★', (int)$r['rating']) ?></td>
            <td style="max-width:260px;font-size:13px;"><?= htmlspecialchars(mb_substr($r['review_text'],0,80)) ?>...</td>
            <td><span style="color:<?= $r['status']==='active'?'#2e7d32':'#c62828' ?>;font-weight:700;font-size:12px;"><?= ucfirst($r['status']) ?></span></td>
            <td>
              <div class="action-btns">
                <button class="edit-btn" onclick="editReview(<?= htmlspecialchars(json_encode($r)) ?>)">Edit</button>
                <a href="site-reviews.php?action=delete&id=<?= $r['id'] ?>" class="del-btn" onclick="return confirm('Delete?')">Delete</a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="6" class="empty-msg">No reviews yet.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
      </div>
    </div>
  </div>
</div>
</div>


<div class="modal-bg" id="modal-bg">
  <div class="modal">
    <h2 id="modal-title">Add Review</h2>
    <form method="POST">
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" id="m-id" value="0">
      <div class="mform-row">
        <div class="mform-group"><label>Name *</label><input type="text" name="name" id="m-name" required placeholder="Reviewer name"></div>
        <div class="mform-group"><label>Location</label><input type="text" name="location" id="m-loc" placeholder="e.g. Chennai, TN"></div>
      </div>
      <div class="mform-row">
        <div class="mform-group">
          <label>Rating</label>
          <select name="rating" id="m-rating">
            <?php for($i=5;$i>=1;$i--): ?><option value="<?=$i?>"><?=str_repeat('★',$i)?></option><?php endfor; ?>
          </select>
        </div>
        <div class="mform-group"><label>Date</label><input type="text" name="review_date" id="m-date" placeholder="e.g. Jan 2025"></div>
      </div>
      <div class="mform-group"><label>Review Text</label><textarea name="review_text" id="m-text" required placeholder="Customer review..."></textarea></div>
      <div class="mform-group"><label>Avatar URL (optional)</label><input type="text" name="avatar_url" id="m-avatar" placeholder="https://..."></div>
      <div class="mform-group">
        <label>Status</label>
        <select name="status" id="m-status"><option value="active">Active</option><option value="inactive">Inactive</option></select>
      </div>
      <div class="modal-btns">
        <button type="button" class="modal-cancel" onclick="closeModal()">Cancel</button>
        <button type="submit" class="modal-save">Save Review</button>
      </div>
    </form>
  </div>
</div>

<script>
function openModal(){ document.getElementById('modal-title').textContent='Add Review'; clearForm(); document.getElementById('modal-bg').classList.add('open'); }
function closeModal(){ document.getElementById('modal-bg').classList.remove('open'); }
function clearForm(){ ['m-id','m-name','m-loc','m-text','m-avatar','m-date'].forEach(id=>{ const el=document.getElementById(id); if(el) el.value=id==='m-id'?'0':''; }); document.getElementById('m-rating').value=5; document.getElementById('m-status').value='active'; }
function editReview(r){
  document.getElementById('modal-title').textContent='Edit Review';
  document.getElementById('m-id').value=r.id;
  document.getElementById('m-name').value=r.name;
  document.getElementById('m-loc').value=r.location||'';
  document.getElementById('m-rating').value=r.rating||5;
  document.getElementById('m-text').value=r.review_text||'';
  document.getElementById('m-avatar').value=r.avatar_url||'';
  document.getElementById('m-date').value=r.review_date||'';
  document.getElementById('m-status').value=r.status||'active';
  document.getElementById('modal-bg').classList.add('open');
}
document.getElementById('modal-bg').addEventListener('click',function(e){ if(e.target===this) closeModal(); });
</script>
</body>
</html>
