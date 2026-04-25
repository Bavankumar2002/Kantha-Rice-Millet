<?php
require_once 'auth.php';

// ── Handle AJAX / POST actions ──
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'save') {
    $id       = (int)($_POST['id'] ?? 0);
    $name     = trim($_POST['name']     ?? '');
    $tamil    = trim($_POST['name_tamil'] ?? '');
    $cat      = trim($_POST['category']  ?? 'Rice');
    $desc     = trim($_POST['description'] ?? '');
    $price    = trim($_POST['price']    ?? '');
    $offerPrice = trim($_POST['offer_price'] ?? '');
    $imgUrl   = trim($_POST['img_url']  ?? '');
    $status   = $_POST['status'] ?? 'active';
    $sort     = (int)($_POST['sort_order'] ?? 0);

    // Handle file upload
    $imgPath = '';
    if (!empty($_FILES['img_file']['name'])) {
        $ext  = strtolower(pathinfo($_FILES['img_file']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp','gif'];
        if (in_array($ext, $allowed)) {
            $fname = 'product_' . time() . '_' . rand(100,999) . '.' . $ext;
            $dest  = __DIR__ . '/../uploads/' . $fname;
            if (move_uploaded_file($_FILES['img_file']['tmp_name'], $dest)) {
                $imgPath = $fname;
                $imgUrl  = ''; // prefer file
            }
        }
    }

    if ($id) {
        if ($imgPath) {
            $stmt = $conn->prepare("UPDATE products SET name=?,name_tamil=?,category=?,description=?,price=?,offer_price=?,img_url=?,img_path=?,status=?,sort_order=? WHERE id=?");
            $stmt->bind_param('sssssssssii',$name,$tamil,$cat,$desc,$price,$offerPrice,$imgUrl,$imgPath,$status,$sort,$id);
        } else {
            $stmt = $conn->prepare("UPDATE products SET name=?,name_tamil=?,category=?,description=?,price=?,offer_price=?,img_url=?,status=?,sort_order=? WHERE id=?");
            $stmt->bind_param('ssssssssii',$name,$tamil,$cat,$desc,$price,$offerPrice,$imgUrl,$status,$sort,$id);
        }
    } else {
        $stmt = $conn->prepare("INSERT INTO products (name,name_tamil,category,description,price,offer_price,img_url,img_path,status,sort_order) VALUES (?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param('sssssssssi',$name,$tamil,$cat,$desc,$price,$offerPrice,$imgUrl,$imgPath,$status,$sort);
    }
    $stmt->execute();
    
    $productId = $id ?: $stmt->insert_id;

    // Handle multiple file uploads
    if (isset($_FILES['img_files']['name']) && is_array($_FILES['img_files']['name'])) {
        foreach ($_FILES['img_files']['name'] as $key => $name) {
            if (empty($name)) continue;
            
            $tmpName = $_FILES['img_files']['tmp_name'][$key];
            $error   = $_FILES['img_files']['error'][$key];
            
            if ($error === UPLOAD_ERR_OK) {
                $ext  = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                $allowed = ['jpg','jpeg','png','webp','gif'];
                if (in_array($ext, $allowed)) {
                    $fname = 'product_' . time() . '_' . rand(100,999) . '.' . $ext;
                    $dest  = __DIR__ . '/../uploads/' . $fname;
                    if (move_uploaded_file($tmpName, $dest)) {
                        $stmtImg = $conn->prepare("INSERT INTO product_images (product_id, img_path) VALUES (?, ?)");
                        $stmtImg->bind_param('is', $productId, $fname);
                        $stmtImg->execute();
                        
                        // Set as main if product has no image yet and it's the first one
                        if (!$imgPath && !$imgUrl && $key === 0) {
                             $conn->query("UPDATE products SET img_path='$fname' WHERE id=$productId");
                             $imgPath = $fname;
                        }
                    }
                }
            }
        }
    }

    header('Location: products.php'); exit;
}

if ($action === 'delete_img') {
    $imgId = (int)($_GET['img_id'] ?? 0);
    $res = $conn->query("SELECT * FROM product_images WHERE id=$imgId");
    if ($img = $res->fetch_assoc()) {
        $path = __DIR__ . '/../uploads/' . $img['img_path'];
        if (file_exists($path)) unlink($path);
        $conn->query("DELETE FROM product_images WHERE id=$imgId");
    }
    echo "OK"; exit;
}

if ($action === 'delete') {
    $id = (int)($_GET['id'] ?? 0);
    // Delete additional images from filesystem
    $res = $conn->query("SELECT img_path FROM product_images WHERE product_id=$id");
    while ($img = $res->fetch_assoc()) {
        if ($img['img_path']) {
            $path = __DIR__ . '/../uploads/' . $img['img_path'];
            if (file_exists($path)) @unlink($path);
        }
    }
    // Delete main image from filesystem
    $res = $conn->query("SELECT img_path FROM products WHERE id=$id");
    if ($p = $res->fetch_assoc()) {
        if ($p['img_path']) {
            $path = __DIR__ . '/../uploads/' . $p['img_path'];
            if (file_exists($path)) @unlink($path);
        }
    }
    $conn->query("DELETE FROM products WHERE id=$id");
    header('Location: products.php'); exit;
}

if ($action === 'toggle') {
    $id = (int)($_GET['id'] ?? 0);
    $conn->query("UPDATE products SET status = IF(status='active','inactive','active') WHERE id=$id");
    header('Location: products.php'); exit;
}

// ── Fetch ──
$search = trim($_GET['q'] ?? '');
$catFilter = trim($_GET['cat'] ?? '');
$sql = "SELECT * FROM products WHERE 1";
if ($search) $sql .= " AND (name LIKE '%" . $conn->real_escape_string($search) . "%' OR name_tamil LIKE '%" . $conn->real_escape_string($search) . "%')";
if ($catFilter) $sql .= " AND category='" . $conn->real_escape_string($catFilter) . "'";
$sql .= " ORDER BY sort_order, id";
$products = $conn->query($sql)->fetch_all(MYSQLI_ASSOC);

// Fetch all product images
$allImages = [];
$res = $conn->query("SELECT * FROM product_images ORDER BY sort_order, id");
while ($row = $res->fetch_assoc()) {
    $allImages[$row['product_id']][] = $row;
}

$categories = $conn->query("SELECT DISTINCT category FROM products ORDER BY category")->fetch_all(MYSQLI_ASSOC);

// Edit product
$editProduct = null;
if (isset($_GET['edit'])) {
    $eid = (int)$_GET['edit'];
    $editProduct = $conn->query("SELECT * FROM products WHERE id=$eid")->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Products — Kantha Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css">
</head>
<body>
<div class="cms-layout">
  <?php include 'sidebar.php'; ?>
  <div class="cms-main">
    <div class="cms-topbar">
      <button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>
      <h2>🛍️ Products</h2>
      <div class="topbar-right">
        <button class="add-btn" onclick="openModal()">+ Add Product</button>
      </div>
    </div>
    <div class="cms-body">

      <!-- Toolbar -->
      <form class="admin-toolbar" method="GET">
        <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search products...">
        <select name="cat">
          <option value="">All Categories</option>
          <?php foreach ($categories as $c): ?>
            <option value="<?= htmlspecialchars($c['category']) ?>" <?= $catFilter===$c['category']?'selected':'' ?>><?= htmlspecialchars($c['category']) ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit" class="add-btn">Search</button>
        <a href="products.php" class="add-btn" style="background:#888;text-decoration:none;">Clear</a>
      </form>

      <!-- Table -->
      <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Image</th><th>Product</th><th>Category</th><th>Price</th><th>Status</th><th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php if (!empty($products)): ?>
          <?php foreach ($products as $p): ?>
          <tr>
            <td>
              <div class="tbl-img">
                <?php $imgSrc = $p['img_url'] ?: ($p['img_path'] ? SITE_URL.'/uploads/'.$p['img_path'] : '');
                if ($imgSrc && !str_starts_with($imgSrc, 'http') && !str_starts_with($imgSrc, SITE_URL)) $imgSrc = SITE_URL . '/' . ltrim($imgSrc, '/'); ?>
                <?php if ($imgSrc): ?>
                   <img src="<?= htmlspecialchars($imgSrc) ?>" alt="">
                <?php else: ?>🌾<?php endif; ?>
              </div>
            </td>
            <td>
              <div class="tbl-name"><?= htmlspecialchars($p['name']) ?></div>
              <div class="tbl-sub"><?= htmlspecialchars($p['name_tamil']) ?></div>
            </td>
            <td><span class="tbl-tag"><?= htmlspecialchars($p['category']) ?></span></td>
            <td>
              ₹<?= htmlspecialchars($p['price']) ?>/kg
              <?php if ($p['offer_price']): ?>
                <div style="color: #d32f2f; font-weight: 700; font-size: 11px;">Offer: ₹<?= htmlspecialchars($p['offer_price']) ?>/kg</div>
              <?php endif; ?>
            </td>
            <td>
              <a href="products.php?action=toggle&id=<?= $p['id'] ?>" style="text-decoration:none;">
                <div class="status-toggle">
                  <div class="toggle <?= $p['status']==='active'?'on':'off' ?>"></div>
                  <span style="font-size:12px;font-weight:700;color:<?= $p['status']==='active'?'#2e7d32':'#c62828' ?>">
                    <?= $p['status']==='active'?'Active':'Inactive' ?>
                  </span>
                </div>
              </a>
            </td>
            <td>
              <div class="action-btns">
                <button class="edit-btn" onclick='editProduct(<?= htmlspecialchars(json_encode($p)) ?>, <?= htmlspecialchars(json_encode($allImages[$p['id']] ?? [])) ?>)'>Edit</button>
                <a href="products.php?action=delete&id=<?= $p['id'] ?>" class="del-btn" onclick="return confirm('Delete this product?')">Delete</a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="6" class="empty-msg">No products found.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
      </div>
    </div>
  </div>
</div>

<!-- MODAL -->
<div class="modal-bg" id="modal-bg">
  <div class="modal">
    <h2 id="modal-title">Add Product</h2>
    <form method="POST" enctype="multipart/form-data" action="products.php">
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" id="m-id" value="0">

      <div class="mform-row">
        <div class="mform-group">
          <label>Product Name *</label>
          <input type="text" name="name" id="m-name" required placeholder="e.g. Sona Masoori Rice">
        </div>
        <div class="mform-group">
          <label>Tamil Name</label>
          <input type="text" name="name_tamil" id="m-tamil" placeholder="e.g. சோனா மசூரி">
        </div>
      </div>

      <div class="mform-row">
        <div class="mform-group">
          <label>Category</label>
          <select name="category" id="m-cat">
            <option value="Rice">Rice</option>
            <option value="Millet">Millet</option>
            <option value="Poha">Poha</option>
            <option value="Other">Other</option>
          </select>
        </div>
      <div class="mform-row">
        <div class="mform-group">
          <label>Original Price *</label>
          <div class="input-group">
            <span class="input-group-text">₹</span>
            <input type="number" name="price" id="m-price" placeholder="80" step="0.01" required>
            <span class="input-group-text">/kg</span>
          </div>
        </div>
        <div class="mform-group">
          <label>Offer Price (Optional)</label>
          <div class="input-group">
            <span class="input-group-text">₹</span>
            <input type="number" name="offer_price" id="m-offer-price" placeholder="70" step="0.01">
            <span class="input-group-text">/kg</span>
          </div>
        </div>
      </div>

      <div class="mform-group">
        <label>Description</label>
        <textarea name="description" id="m-desc" placeholder="Product description..."></textarea>
      </div>

      <!-- Image Upload Tabs -->
      <div class="mform-group">
        <label>Main Product Image (Thumbnail)</label>
        <div class="img-upload-tabs">
          <button type="button" class="img-tab active" onclick="switchTab('url')">🔗 Image URL</button>
          <button type="button" class="img-tab" onclick="switchTab('file')">📁 Upload File</button>
        </div>
        <div class="img-tab-panel active" id="tab-url">
          <input type="text" class="img-url-field" name="img_url" id="m-img-url" placeholder="https://example.com/image.jpg" oninput="previewImg(this.value)">
        </div>
        <div class="img-tab-panel" id="tab-file">
          <div class="img-file-upload" onclick="document.getElementById('m-img-file').click()">
            <span style="font-size:28px">📁</span>
            <span style="font-size:13px;color:#888;">Click to upload image</span>
            <input type="file" name="img_file" id="m-img-file" accept="image/*" style="display:none" onchange="previewFile(this)">
          </div>
        </div>
        <div class="img-preview" id="m-img-preview">
          <span style="color:#aaa;font-size:13px;">Image preview</span>
        </div>
      </div>

      <!-- Multiple Images Upload -->
      <div class="mform-group">
        <label>Additional Images</label>
        <div id="m-existing-images" class="existing-images-grid" style="display:flex; gap:10px; margin-bottom:10px; flex-wrap:wrap;">
           <!-- Existing images -->
        </div>
        <div id="m-additional-inputs" class="multi-input-list" style="display:flex; flex-direction:column; gap:8px;">
           <!-- Dynamic inputs will be added here -->
        </div>
        <button type="button" class="add-btn" style="background:#4caf50; font-size:12px; margin-top:10px;" onclick="addImageSlot()">+ Add Image Slot</button>
      </div>

      <div class="mform-row">
        <div class="mform-group">
          <label>Status</label>
          <select name="status" id="m-status">
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>
        <div class="mform-group">
          <label>Sort Order</label>
          <input type="number" name="sort_order" id="m-sort" value="0" min="0">
        </div>
      </div>

      <div class="modal-btns">
        <button type="button" class="modal-cancel" onclick="closeModal()">Cancel</button>
        <button type="submit" class="modal-save">Save Product</button>
      </div>
    </form>
  </div>
</div>

<script>
function openModal(){ document.getElementById('modal-title').textContent='Add Product'; clearForm(); document.getElementById('modal-bg').classList.add('open'); }
function closeModal(){ document.getElementById('modal-bg').classList.remove('open'); }
function clearForm(){
  ['m-id','m-name','m-tamil','m-price','m-offer-price','m-desc','m-img-url','m-sort'].forEach(id=>{ const el=document.getElementById(id); if(el) el.value = id==='m-id'?'0':id==='m-sort'?'0':''; });
  document.getElementById('m-cat').value='Rice';
  document.getElementById('m-status').value='active';
  document.getElementById('m-img-preview').innerHTML='<span style="color:#aaa;font-size:13px;">Image preview</span>';
  document.getElementById('m-existing-images').innerHTML = '';
  document.getElementById('m-additional-inputs').innerHTML = '';
  document.getElementById('m-img-file').value = '';
  // Add one initial slot
  addImageSlot();
}
function editProduct(p, images){
  document.getElementById('modal-title').textContent='Edit Product';
  document.getElementById('m-id').value=p.id;
  document.getElementById('m-name').value=p.name;
  document.getElementById('m-tamil').value=p.name_tamil||'';
  document.getElementById('m-cat').value=p.category||'Rice';
  document.getElementById('m-price').value=(p.price||'').replace(/[^0-9.]/g, '');
  document.getElementById('m-offer-price').value=(p.offer_price||'').replace(/[^0-9.]/g, '');
  document.getElementById('m-desc').value=p.description||'';
  document.getElementById('m-img-url').value=p.img_url||'';
  document.getElementById('m-status').value=p.status||'active';
  document.getElementById('m-sort').value=p.sort_order||0;
  
  // Main image preview
  const src = p.img_url || (p.img_path ? '<?= SITE_URL ?>/uploads/'+p.img_path : '');
  const prev = document.getElementById('m-img-preview');
  prev.innerHTML = src ? `<img src="${src}" style="max-width:100%;max-height:100%;object-fit:contain;">` : '<span style="color:#aaa;font-size:13px;">Image preview</span>';
  
  // Additional images
  const existingCont = document.getElementById('m-existing-images');
  existingCont.innerHTML = '';
  if(images && images.length){
    images.forEach(img => {
      const div = document.createElement('div');
      div.className = 'img-thumb-wrap';
      div.style = 'position:relative; width:60px; height:60px; border:1px solid #ddd; border-radius:4px; overflow:hidden;';
      div.innerHTML = `
        <img src="<?= SITE_URL ?>/uploads/${img.img_path}" style="width:100%; height:100%; object-fit:cover;">
        <button type="button" onclick="deleteExistingImg(${img.id}, this)" style="position:absolute; top:0; right:0; background:rgba(255,0,0,0.7); color:white; border:none; padding:2px 5px; cursor:pointer; font-size:10px;">×</button>
      `;
      existingCont.appendChild(div);
    });
  }

  document.getElementById('m-additional-inputs').innerHTML = '';
  addImageSlot();
  document.getElementById('modal-bg').classList.add('open');
}

function addImageSlot(){
  const cont = document.getElementById('m-additional-inputs');
  const div = document.createElement('div');
  div.style = 'display:flex; align-items:center; gap:10px; background:#f9f9f9; padding:8px; border-radius:6px; border:1px solid #eee;';
  const id = 'slot-' + Date.now() + '-' + Math.floor(Math.random()*1000);
  div.innerHTML = `
    <div id="prev-${id}" style="width:40px; height:40px; background:#eee; border-radius:4px; overflow:hidden; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
      <span style="font-size:16px;">🖼️</span>
    </div>
    <input type="file" name="img_files[]" accept="image/*" style="flex:1; font-size:12px;" onchange="previewSlot(this, 'prev-${id}')">
    <button type="button" onclick="this.parentElement.remove()" style="background:none; border:none; color:#c62828; cursor:pointer; font-size:18px;">&times;</button>
  `;
  cont.appendChild(div);
}

function previewSlot(input, prevId){
  const prev = document.getElementById(prevId);
  if(!input.files[0]) {
    prev.innerHTML = '<span style="font-size:16px;">🖼️</span>';
    return;
  }
  const r = new FileReader();
  r.onload = e => {
    prev.innerHTML = `<img src="${e.target.result}" style="width:100%; height:100%; object-fit:cover;">`;
  };
  r.readAsDataURL(input.files[0]);
}
function deleteExistingImg(id, btn){
  if(!confirm('Delete this image?')) return;
  fetch('products.php?action=delete_img&img_id='+id)
    .then(r => r.text())
    .then(res => {
      if(res.trim() === 'OK'){
        btn.parentElement.remove();
      }
    });
}

function switchTab(t){
  document.querySelectorAll('.img-tab').forEach((b,i)=>b.classList.toggle('active',i===(t==='url'?0:1)));
  document.getElementById('tab-url').classList.toggle('active',t==='url');
  document.getElementById('tab-file').classList.toggle('active',t==='file');
}
function previewImg(url){ 
  if (url && !url.startsWith('http') && !url.startsWith('<?= SITE_URL ?>')) url = '<?= SITE_URL ?>/' + url.replace(/^\/+/, '');
  const p=document.getElementById('m-img-preview');
  p.innerHTML = url ? `<img src="${url}" style="max-width:100%;max-height:100%;object-fit:contain;" onerror="this.parentNode.innerHTML='<span style=color:#aaa>Cannot load</span>'">` : '<span style="color:#aaa;font-size:13px;">Image preview</span>';
}
function previewFile(input){
  if(!input.files[0]) return;
  const r=new FileReader();
  r.onload=e=>{ document.getElementById('m-img-preview').innerHTML=`<img src="${e.target.result}" style="max-width:100%;max-height:100%;object-fit:contain;">`; };
  r.readAsDataURL(input.files[0]);
}
document.getElementById('modal-bg').addEventListener('click',function(e){ if(e.target===this) closeModal(); });
</script>
</body>
</html>
