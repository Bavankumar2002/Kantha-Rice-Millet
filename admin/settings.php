<?php
require_once 'auth.php';

$success = '';
$error = '';

$configFile = __DIR__ . '/../config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_user = trim($_POST['new_username'] ?? '');
    $new_pass = trim($_POST['new_password'] ?? '');

    if (empty($new_user) || empty($new_pass)) {
        $error = 'Both username and password are required.';
    } else {
        if (is_writable($configFile)) {
            $configContent = file_get_contents($configFile);
            
            $userVal = var_export($new_user, true);
            $passVal = var_export($new_pass, true);
            
            $configContent = preg_replace("/define\(\s*'ADMIN_USER'\s*,\s*.*?\s*\);/", "define('ADMIN_USER', {$userVal});", $configContent);
            $configContent = preg_replace("/define\(\s*'ADMIN_PASS'\s*,\s*.*?\s*\);/", "define('ADMIN_PASS', {$passVal});", $configContent);
            
            if (file_put_contents($configFile, $configContent)) {
                $success = 'Login credentials updated successfully. Note: Use these exact credentials on your next login.';
                // Update the current session so it doesn't break if we validate on every request based on ADMIN_USER somehow.
                // But auth.php doesn't check username/password constantly, only 'admin_logged_in' session variable.
            } else {
                $error = 'Failed to write to config.php.';
            }
        } else {
            $error = 'Config file is not writable. Check file permissions.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Settings — Kantha Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css">
<style>
.settings-card {
    background: #fff;
    padding: 2rem;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    max-width: 500px;
}
.settings-card h3 {
    font-family: 'Playfair Display', serif;
    color: var(--green-dark);
    margin-bottom: 1.5rem;
}
.form-group {
    margin-bottom: 1.25rem;
}
.form-group label {
    display: block;
    font-weight: 700;
    margin-bottom: 0.5rem;
    color: #444;
}
.form-group input {
    width: 100%;
    padding: 0.8rem;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 1rem;
}
.alert-success {
    background: var(--green-light);
    color: var(--green-dark);
    padding: 1rem;
    border-radius: 6px;
    margin-bottom: 1rem;
    font-weight: 600;
}
.alert-error {
    background: #f8dbdb;
    color: #a30e0e;
    padding: 1rem;
    border-radius: 6px;
    margin-bottom: 1rem;
    font-weight: 600;
}
</style>
</head>
<body>
<div class="cms-layout">
  <?php include 'sidebar.php'; ?>
  <div class="cms-main">
    <div class="cms-topbar">
      <button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>
      <h2>⚙️ Settings</h2>
    </div>
    <div class="cms-body">
      
      <div class="settings-card">
        <h3>Change Admin Credentials</h3>
        <?php if ($success): ?>
          <div class="alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
          <div class="alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <form method="POST">
          <div class="form-group">
            <label>New Username</label>
            <input type="text" name="new_username" required value="<?= htmlspecialchars(ADMIN_USER) ?>">
          </div>
          <div class="form-group">
            <label>New Password</label>
            <input type="text" name="new_password" required value="<?= htmlspecialchars(ADMIN_PASS) ?>">
          </div>
          <button type="submit" class="admin-btn" style="width:100%; padding:1rem; font-size:16px;">Update Credentials</button>
        </form>
      </div>

    </div>
  </div>
</div>
</body>
</html>
