<?php
// admin/login.php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';

if (isset($_SESSION['admin_logged_in'])) {
    header('Location: dashboard.php'); exit;
}

$error = '';

$stmtLogo = $conn->prepare("SELECT value FROM site_content WHERE `key`='hero_logo_url'");
$stmtLogo->execute();
$resLogo = $stmtLogo->get_result()->fetch_assoc();
$adminLogo = ($resLogo && $resLogo['value']) ? SITE_URL . '/' . $resLogo['value'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = trim($_POST['password'] ?? '');
    if ($u === ADMIN_USER && $p === ADMIN_PASS) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: dashboard.php'); exit;
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login — <?= SITE_NAME ?></title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css">
</head>
<body>
<div class="login-page">
  <div class="login-card">
    <div class="login-logo">
      <div class="login-logo-circle">
        <?php if ($adminLogo): ?>
          <img src="<?= $adminLogo ?>" alt="Kantha" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
        <?php else: ?>🌾<?php endif; ?>
      </div>
      <h1>Kantha Admin</h1>
      <p>Content Management System</p>
    </div>
    <?php if ($error): ?>
      <div class="login-error show"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST">
      <div class="login-group">
        <label>Username</label>
        <input type="text" name="username" placeholder="Enter username" required autofocus>
      </div>
      <div class="login-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="Enter password" required>
      </div>
      <button type="submit" class="login-btn">Login →</button>
    </form>
    <div class="login-hint">Default: admin / kantha@2025</div>
  </div>
</div>
</body>
</html>
