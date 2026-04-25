<?php
// =============================================
// Kantha Rice Millet N Poha — Global Config
// =============================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'kantha_db');
define('DB_PORT', 3307);

define('SITE_NAME', 'Kantha Rice Millet N Poha');
define('SITE_DESC', 'Bringing you the finest traditional rice varieties, millets, and poha from Tamil Nadu. Pure grains, ancient wisdom, farm to table.');
define('SITE_URL',  (isset($_SERVER['HTTPS'])&&$_SERVER['HTTPS']==='on'?'https':'http').'://'.$_SERVER['HTTP_HOST'].'/kantha-website');
define('WA_NUMBER', '919080705064');
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'kantha@2025'); // Change in production

// Upload limits
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5 MB
define('ALLOWED_IMG_TYPES', ['image/jpeg','image/png','image/webp','image/gif']);
