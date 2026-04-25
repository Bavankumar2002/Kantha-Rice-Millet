<?php
require_once 'auth.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'save') {
    $id      = (int)($_POST['id'] ?? 0);
    $imgUrl  = trim($_POST['img_url'] ?? '');
    $caption = trim($_POST['caption'] ?? '');
    $sort    = (int)($_POST['sort_order'] ?? 0);
    $status  = $_POST['status'] ?? 'active';
    $imgPath = '';

    if (!empty($_FILES['img_file']['name'])) {
        $ext = strtolower(pathinfo($_FILES['img_file']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png','webp','gif'])) {
            $fname = 'gallery_' . time() . '_' . rand(100,999) . '.' . $ext;
            if (move_uploaded_file($_FILES['img_file']['tmp_name'], __DIR__ . '/../uploads/' . $fname)) {
                $imgPath = $fname; $imgUrl = '';
            }
        }
    }

    if ($id) {
        $stmt = $conn->prepare("UPDATE gallery SET img_url=?,img_path=?,caption=?,sort_order=?,status=? WHERE id=?");
        $stmt->bind_param('sssisi',$imgUrl,$imgPath,$caption,$sort,$status,$id);
    } else {
        $stmt = $conn->prepare("INSERT INTO gallery (img_url,img_path,caption,sort_order,status) VALUES (?,?,?,?,?)");
        $stmt->bind_param('sssis',$imgUrl,$imgPath,$caption,$sort,$status);
    }
    $stmt->execute();
    header('Location: gallery.php'); exit;
}

if ($action === 'delete') {
    $id = (int)($_GET['id'] ?? 0);
    $conn->query("DELETE FROM gallery WHERE id=$id");
    header('Location: gallery.php'); exit;
}

$items = $conn->query("SELECT * FROM gallery ORDER BY sort_order, id")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Gallery — Kantha Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css">
</head>
<body>
<div class="cms-layout">
  <?php include 'sidebar.php'; ?>
  <div class="cms-main">
    <div class="cms-topbar">
      <button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>
      <h2>🖼️ Gallery</h2>
      <button class="add-btn" onclick="openModal()">+ Add Image</button>
    </div>
    <div class="cms-body">
      <div class="cms-note">First 7 images show by default on the homepage. Remaining images appear when "View More Photos" is clicked (max 25 total).</div>

      <div class="gallery-admin-grid">
        <?php foreach ($items as $g): ?>
        <?php $src = $g['img_url'] ?: ($g['img_path'] ? SITE_URL.'/uploads/'.$g['img_path'] : '');
        if ($src && !str_starts_with($src, 'http') && !str_starts_with($src, SITE_URL)) $src = SITE_URL . '/' . ltrim($src, '/'); ?>
        <div class="gallery-admin-item">
          <?php if ($src): ?>
            <img src="<?= htmlspecialchars($src) ?>" alt="<?= htmlspecialchars($g['caption']) ?>">
          <?php else: ?>
            <div style="display:flex;align-items:center;justify-content:center;height:100%;font-size:36px;">🖼️</div>
          <?php endif; ?>
          <div class="item-overlay">
            <button onclick="editGallery(<?= htmlspecialchars(json_encode($g)) ?>)">Edit</button>
            <a href="gallery.php?action=delete&id=<?= $g['id'] ?>" onclick="return confirm('Delete?')" style="background:white;padding:6px 10px;border-radius:6px;font-size:12px;font-weight:700;color:#c62828;text-decoration:none;">Del</a>
          </div>
        </div>
        <?php endforeach; ?>
        <?php if (empty($items)): ?>
          <p class="empty-msg" style="grid-column:1/-1;">No gallery images yet. Add some!</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<div class="modal-bg" id="modal-bg">
  <div class="modal">
    <h2 id="modal-title">Add Gallery Image</h2>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" id="m-id" value="0">
      <div class="mform-group">
        <label>Image</label>
        <div class="img-upload-tabs">
          <button type="button" class="img-tab active" onclick="switchTab('url')">🔗 URL</button>
          <button type="button" class="img-tab" onclick="switchTab('file')">📁 Upload</button>
        </div>
        <div class="img-tab-panel active" id="tab-url">
          <input type="text" class="img-url-field" name="img_url" id="m-url" placeholder="https://..." oninput="previewImg(this.value)">
        </div>
        <div class="img-tab-panel" id="tab-file">
          <div class="img-file-upload" onclick="document.getElementById('m-file').click()">
            <span style="font-size:28px">📁</span>
            <span style="font-size:13px;color:#888;">Click to upload</span>
            <input type="file" name="img_file" id="m-file" accept="image/*" style="display:none" onchange="previewFile(this)">
          </div>
        </div>
        <div class="img-preview" id="m-preview"><span style="color:#aaa;font-size:13px;">Preview</span></div>
      </div>
      <div class="mform-group"><label>Caption</label><input type="text" name="caption" id="m-cap" placeholder="Image description"></div>
      <div class="mform-row">
        <div class="mform-group"><label>Sort Order</label><input type="number" name="sort_order" id="m-sort" value="0" min="0"></div>
        <div class="mform-group">
          <label>Status</label>
          <select name="status" id="m-status"><option value="active">Active</option><option value="inactive">Inactive</option></select>
        </div>
      </div>
      <div class="modal-btns">
        <button type="button" class="modal-cancel" onclick="closeModal()">Cancel</button>
        <button type="submit" class="modal-save">Save</button>
      </div>
    </form>
  </div>
</div>
<script>
function openModal(){ document.getElementById('modal-title').textContent='Add Gallery Image'; clearForm(); document.getElementById('modal-bg').classList.add('open'); }
function closeModal(){ document.getElementById('modal-bg').classList.remove('open'); }
function clearForm(){ document.getElementById('m-id').value='0'; document.getElementById('m-url').value=''; document.getElementById('m-cap').value=''; document.getElementById('m-sort').value='0'; document.getElementById('m-status').value='active'; document.getElementById('m-preview').innerHTML='<span style="color:#aaa;font-size:13px;">Preview</span>'; }
function editGallery(g){
  document.getElementById('modal-title').textContent='Edit Image';
  document.getElementById('m-id').value=g.id;
  document.getElementById('m-url').value=g.img_url||'';
  document.getElementById('m-cap').value=g.caption||'';
  document.getElementById('m-sort').value=g.sort_order||0;
  document.getElementById('m-status').value=g.status||'active';
  let src=g.img_url||(g.img_path?'<?= SITE_URL ?>/uploads/'+g.img_path:'');
  if (src && !src.startsWith('http') && !src.startsWith('<?= SITE_URL ?>')) src = '<?= SITE_URL ?>/' + src.replace(/^\/+/, '');
  document.getElementById('m-preview').innerHTML=src?`<img src="${src}" style="max-width:100%;max-height:100%;object-fit:contain;">`:'<span style="color:#aaa;font-size:13px;">Preview</span>';
  document.getElementById('modal-bg').classList.add('open');
}
function switchTab(t){ document.querySelectorAll('.img-tab').forEach((b,i)=>b.classList.toggle('active',i===(t==='url'?0:1))); document.getElementById('tab-url').classList.toggle('active',t==='url'); document.getElementById('tab-file').classList.toggle('active',t==='file'); }
function previewImg(url){ 
  if (url && !url.startsWith('http')) url = '<?= SITE_URL ?>/' + url.replace(/^\/+/, '');
  const p=document.getElementById('m-preview'); 
  p.innerHTML=url?`<img src="${url}" style="max-width:100%;max-height:100%;object-fit:contain;" onerror="this.parentNode.innerHTML='<span style=color:#aaa>Error</span>'">`:'<span style="color:#aaa;font-size:13px;">Preview</span>'; 
}
function previewFile(input){ if(!input.files[0]) return; const r=new FileReader(); r.onload=e=>{ document.getElementById('m-preview').innerHTML=`<img src="${e.target.result}" style="max-width:100%;max-height:100%;object-fit:contain;">`; }; r.readAsDataURL(input.files[0]); }
document.getElementById('modal-bg').addEventListener('click',function(e){ if(e.target===this) closeModal(); });
</script>
</body>
</html>
