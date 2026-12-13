<?php
/** @var string $pageTitle */
/** @var string $metaDescription */
/** @var string $canonicalPath */

// CSP nonce generation - must be before any output
$nonce = bin2hex(random_bytes(16));
$GLOBALS['csp_nonce'] = $nonce;

// CSP header in Report-Only mode (will be switched to enforce after testing)
// Include 'nonce-*' in script-src and style-src for inline scripts/styles
$csp = "default-src 'self'; " .
    "script-src 'self' 'nonce-{$nonce}' https://www.googletagmanager.com https://www.goftino.com https://www.clarity.ms https://nshn.ir; " .
    "style-src 'self' 'nonce-{$nonce}' https://fonts.googleapis.com; " .
    "font-src 'self' data: https://fonts.gstatic.com; " .
    "img-src 'self' data: https:; " .
    "connect-src 'self' https://www.googletagmanager.com https://www.clarity.ms https://nshn.ir; " .
    "frame-src https://www.goftino.com https://www.clarity.ms; " .
    "form-action 'self'; " .
    "base-uri 'self'; " .
    "object-src 'none'; " .
    "report-uri /csp-report";

header("Content-Security-Policy-Report-Only: {$csp}");

$siteName = dental_site_name();
$canonical = $canonicalPath !== '' ? $canonicalPath : '';
$pageHead = $pageHead ?? '';
?>
<!doctype html>
<html dir="rtl" lang="fa-IR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#3090B6">
  <meta name="api-base" content="/backend/api">
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
  <title><?= dental_e($pageTitle) ?></title>
  <?php if ($metaDescription !== ''): ?>
  <meta name="description" content="<?= dental_e($metaDescription) ?>">
  <?php endif; ?>
  <?php if ($canonical !== ''): ?>
  <link rel="canonical" href="<?= dental_e($canonical) ?>">
  <?php endif; ?>

  <!-- Google Tag Manager (inline with nonce) -->
  <script nonce="<?= $nonce ?>">
    (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-N5PTVX8H');
  </script>

  <script type="text/javascript">
    !function(){var i="0tFHSy",d=document,g=d.createElement("script"),s="https://www.goftino.com/widget/"+i,l=localStorage.getItem("goftino_"+i);g.type="text/javascript",g.async=!0,g.src=l?s+"?o="+l:s;d.getElementsByTagName("head")[0].appendChild(g);}();
  </script>

  <?php require __DIR__ . '/font-faces.inc.php'; ?>
  <link rel="preload" as="font" type="font/woff2" href="/assets/fonts/ana/IRANSansXFaNum-Regular-f6a73f1631.woff2" crossorigin>
  <link rel="preload" href="/assets/theme/assets/style-rtl.min.css?ver=1.2.60" as="style">
  <link rel="stylesheet" href="/assets/theme/assets/style-rtl.min.css?ver=1.2.60" integrity="sha384-placeholder1" crossorigin="anonymous">
  <link rel="stylesheet" href="/assets/bundles/ds-bundle-css-86786fe9add48d8e.css?ver=20261021g" media="print" onload="this.media='all'" integrity="sha384-placeholder2" crossorigin="anonymous">
  <noscript><link rel="stylesheet" href="/assets/bundles/ds-bundle-css-86786fe9add48d8e.css?ver=20261021g" integrity="sha384-placeholder2" crossorigin="anonymous"></noscript>
  <link rel="stylesheet" href="/assets/theme/style-rtl.css?ver=1.2.59" media="print" onload="this.media='all'" integrity="sha384-placeholder3" crossorigin="anonymous">
  <noscript><link rel="stylesheet" href="/assets/theme/style-rtl.css?ver=1.2.59" integrity="sha384-placeholder3" crossorigin="anonymous"></noscript>
  <link rel="stylesheet" href="/assets/css/site-pages.css?ver=20261110e" integrity="sha384-placeholder4" crossorigin="anonymous">
  <link rel="stylesheet" href="/assets/css/ana-enhancements.css?ver=20261102b" integrity="sha384-placeholder5" crossorigin="anonymous">
  <link rel="icon" href="/assets/media/2025/09/cropped-logo-3-32x32.webp" sizes="32x32">
  <link rel="icon" href="/assets/media/2025/09/cropped-logo-3-192x192.webp" sizes="192x192">
  <link rel="apple-touch-icon" href="/assets/media/2025/09/cropped-logo-3-180x180.webp">
  <meta name="msapplication-TileImage" content="/assets/media/2025/09/cropped-logo-3-270x270.webp">
  <?= $pageHead ?>
</head>
<body class="dental-inner-page has-ana-mobile-consultation-bar">
<?php readfile(__DIR__ . '/header.fragment.html'); ?>
<main class="dental-page mainView" id="main-content">
