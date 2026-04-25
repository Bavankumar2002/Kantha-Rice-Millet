<?php
require_once 'auth.php';

$action = $_GET['action'] ?? '';

// AJAX: Get reviews for a product
if ($action === 'get_reviews') {
  $pid = (int) ($_GET['pid'] ?? 0);
  $reviews = $conn->query("SELECT * FROM product_reviews WHERE product_id=$pid ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
  header('Content-Type: application/json');
  echo json_encode($reviews);
  exit;
}

if ($action === 'delete_all') {
  $pid = (int) ($_GET['pid'] ?? 0);
  $conn->query("DELETE FROM product_reviews WHERE product_id=$pid");
  header('Location: product-reviews.php?pid=' . $pid);
  exit;
}

if ($action === 'delete') {
  $id = (int) ($_GET['id'] ?? 0);
  $pid = (int) ($_GET['pid'] ?? 0);
  $conn->query("DELETE FROM product_reviews WHERE id=$id");
  header('Location: product-reviews.php?pid=' . $pid);
  exit;
}

$products = $conn->query("SELECT p.*, (SELECT COUNT(*) FROM product_reviews pr WHERE pr.product_id=p.id) as review_count FROM products p ORDER BY sort_order, id")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Product Reviews — Kantha Admin</title>
  <link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Lato:wght@300;400;700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css">
  <style>
    .modal-reviews-list {
      margin-top: 1rem;
    }

    .modal-review-item {
      background: #fdfdfd;
      border: 1px solid #eee;
      border-radius: 12px;
      padding: 16px;
      margin-bottom: 12px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.03);
      transition: transform 0.2s;
    }

    .modal-review-item:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.06);
    }

    .mr-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 5px;
    }

    .mr-name {
      font-weight: 700;
      color: var(--green-dark);
    }

    .mr-stars {
      color: var(--gold);
    }

    .mr-text {
      font-size: 13px;
      color: #444;
      line-height: 1.5;
    }

    .mr-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 8px;
      font-size: 11px;
      color: #aaa;
    }

    .modal-close-top {
      position: absolute;
      top: 15px;
      right: 20px;
      background: #f5f5f5;
      border: 1px solid #ddd;
      border-radius: 50%;
      width: 32px;
      height: 32px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      color: #666;
      cursor: pointer;
      transition: all 0.2s;
    }

    .modal-close-top:hover {
      background: #eee;
      color: #c62828;
      border-color: #f48fb1;
    }

    /* Drawer Style */
    #reviews-modal-bg {
      justify-content: flex-end;
      align-items: stretch;
      overflow: hidden;
    }

    #reviews-modal-bg .modal {
      height: 100vh;
      max-height: 100vh;
      margin: 0;
      border-radius: 20px 0 0 20px;
      width: 1000px;
      transform: translateX(100%);
      transition: transform 0.3s ease-out;
      box-shadow: -10px 0 30px rgba(0, 0, 0, 0.1);
    }

    #reviews-modal-bg.open .modal {
      transform: translateX(0);
    }
  </style>
</head>

<body>
  <div class="cms-layout">
    <?php include 'sidebar.php'; ?>
    <div class="cms-main">
      <div class="cms-topbar">
        <button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>
        <h2>💬 Product Reviews</h2>
      </div>
      <div class="cms-body">
        <div class="cms-note">Click a product card to view its reviews in a popup modal.</div>

        <!-- Product Cards -->
        <div class="pr-product-grid">
          <?php foreach ($products as $p): ?>
            <div class="pr-product-card"
              onclick="showReviews(<?= $p['id'] ?>, '<?= addslashes(htmlspecialchars($p['name'])) ?>')">
              <div class="pr-card-img">
                <?php $imgSrc = $p['img_url'] ?: ($p['img_path'] ? SITE_URL . '/uploads/' . $p['img_path'] : '');
                if ($imgSrc && !str_starts_with($imgSrc, 'http') && !str_starts_with($imgSrc, SITE_URL)) $imgSrc = SITE_URL . '/' . ltrim($imgSrc, '/'); ?>
                <?php if ($imgSrc): ?>
                  <img src="<?= htmlspecialchars($imgSrc) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                <?php else: ?>🌾<?php endif; ?>
              </div>
              <div style="font-weight:700;color:var(--green-dark);font-size:13px;"><?= htmlspecialchars($p['name']) ?>
              </div>
              <div style="font-size:11px;color:#aaa;margin-top:4px;"><?= $p['review_count'] ?>
                review<?= $p['review_count'] != 1 ? 's' : '' ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- REVIEWS MODAL (DRAWER) -->
  <div class="modal-bg" id="reviews-modal-bg">
    <div class="modal" style="position: relative; padding-top: 3.5rem;">
      <button type="button" class="modal-close-top" onclick="closeReviewsModal()">&times;</button>
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
        <h2 id="modal-product-name" style="margin:0;">Product Reviews</h2>
        <button type="button" id="btn-clear-all" class="del-btn" style="padding:4px 12px; font-size:11px; display:none;"
          onclick="clearAllReviews()">Clear All</button>
      </div>
      <div id="modal-reviews-content" class="modal-reviews-list">
        <p class="empty-msg">Loading reviews...</p>
      </div>
    </div>
  </div>

  <script>
    function showReviews(pid, name) {
      document.getElementById('modal-product-name').textContent = 'Reviews for: ' + name;
      const content = document.getElementById('modal-reviews-content');
      content.innerHTML = '<p class="empty-msg">Loading reviews...</p>';
      document.getElementById('reviews-modal-bg').classList.add('open');

      fetch('product-reviews.php?action=get_reviews&pid=' + pid)
        .then(r => r.json())
        .then(data => {
          document.getElementById('modal-product-name').textContent = 'Reviews for: ' + name + ' (' + data.length + ')';

          const clearBtn = document.getElementById('btn-clear-all');
          clearBtn.setAttribute('data-pid', pid);
          clearBtn.style.display = data.length > 0 ? 'block' : 'none';

          if (data.length === 0) {
            content.innerHTML = '<p class="empty-msg">No reviews for this product yet.</p>';
            return;
          }
          let html = '';
          data.forEach(r => {
            html += `
          <div class="modal-review-item">
            <div class="mr-header">
              <span class="mr-name">${r.name}</span>
              <span class="mr-stars">${'★'.repeat(r.rating)}${'☆'.repeat(5 - r.rating)}</span>
            </div>
            <div class="mr-text">${r.review_text}</div>
            <div class="mr-footer">
              <span>${r.review_date}</span>
              <a href="product-reviews.php?action=delete&id=${r.id}&pid=${pid}" 
                 class="del-btn" style="padding: 2px 8px; font-size: 10px;"
                 onclick="return confirm('Delete this review?')">Delete</a>
            </div>
          </div>
        `;
          });
          content.innerHTML = html;
        });
    }

    function closeReviewsModal() {
      document.getElementById('reviews-modal-bg').classList.remove('open');
    }

    function clearAllReviews() {
      const pid = document.getElementById('btn-clear-all').getAttribute('data-pid');
      if (!pid) return;
      if (confirm('Are you sure you want to delete ALL reviews for this product? This action cannot be undone.')) {
        window.location.href = 'product-reviews.php?action=delete_all&pid=' + pid;
      }
    }

    document.getElementById('reviews-modal-bg').addEventListener('click', function (e) {
      if (e.target === this) closeReviewsModal();
    });

    // Check if we need to show a specific product's reviews (after delete)
    window.onload = function () {
      const urlParams = new URLSearchParams(window.location.search);
      const pid = urlParams.get('pid');
      if (pid) {
        // Find the product name from the grid if possible, or just use a generic title
        const card = document.querySelector(`[onclick^="showReviews(${pid}"]`);
        if (card) {
          card.click();
        }
      }
    };
  </script>
</body>

</html>