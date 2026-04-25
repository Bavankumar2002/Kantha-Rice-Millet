<?php
require_once 'auth.php';
if ($_GET['action'] ?? '' === 'delete') {
    $conn->query("DELETE FROM contact_messages WHERE id=" . (int)$_GET['id']);
    header('Location: messages.php'); exit;
}
$messages = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Messages — Kantha Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css">
</head>
<body>
<div class="cms-layout">
  <?php include 'sidebar.php'; ?>
  <div class="cms-main">
    <div class="cms-topbar">
      <button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>
      <h2>📩 Contact Messages</h2>
    </div>
    <div class="cms-body">
      <div class="admin-table-wrap">
      <table class="admin-table">
        <thead><tr><th>Name</th><th>Phone</th><th>Product</th><th>Message</th><th>Date</th><th>Action</th></tr></thead>
        <tbody>
        <?php if (!empty($messages)): ?>
          <?php foreach ($messages as $m): ?>
          <tr>
            <td class="tbl-name"><?= htmlspecialchars($m['name']) ?></td>
            <td><?= htmlspecialchars($m['phone']) ?></td>
            <td><span class="tbl-tag"><?= htmlspecialchars($m['product'] ?: '—') ?></span></td>
            <td style="font-size:13px;max-width:280px;"><?= htmlspecialchars($m['message']) ?></td>
            <td style="font-size:11px;color:#aaa;white-space:nowrap;"><?= date('d M Y H:i', strtotime($m['created_at'])) ?></td>
            <td><a href="messages.php?action=delete&id=<?= $m['id'] ?>" class="del-btn" onclick="return confirm('Delete?')">Delete</a></td>
          </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="6" class="empty-msg">No messages yet.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</div>

</body>
</html>
