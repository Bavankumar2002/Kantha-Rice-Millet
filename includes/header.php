<?php
// includes/header.php
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/../config/config.php';
}
$pageTitle = isset($pageTitle) ? $pageTitle . ' — ' . SITE_NAME : SITE_NAME;

function imgUrl($path) {
    if (empty($path)) return '';
    if (strpos($path, 'http') === 0) return $path;
    return SITE_URL . '/' . ltrim($path, '/');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle) ?></title>
<meta name="description" content="<?= htmlspecialchars($pageDesc ?? SITE_DESC) ?>">
<meta name="keywords" content="traditional rice, millets, poha, organic grains, Tamil Nadu rice, healthy food, Kantha">

<!-- Open Graph / Facebook -->
<meta property="og:type" content="website">
<meta property="og:url" content="<?= SITE_URL ?>">
<meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>">
<meta property="og:description" content="<?= htmlspecialchars($pageDesc ?? SITE_DESC) ?>">
<meta property="og:image" content="<?= SITE_URL ?>/assets/img/og-image.jpg">

<!-- Twitter -->
<meta property="twitter:card" content="summary_large_image">
<meta property="twitter:url" content="<?= SITE_URL ?>">
<meta property="twitter:title" content="<?= htmlspecialchars($pageTitle) ?>">
<meta property="twitter:description" content="<?= htmlspecialchars($pageDesc ?? SITE_DESC) ?>">
<meta property="twitter:image" content="<?= SITE_URL ?>/assets/img/og-image.jpg">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="toast" id="toast"></div>
