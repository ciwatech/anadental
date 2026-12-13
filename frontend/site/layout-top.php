<?php
/** @var string $pageTitle */
/** @var string $metaDescription */
/** @var string $canonicalPath */

// Generate CSP nonce for this request
$csp_nonce = base64_encode(random_bytes(16));
$GLOBALS['csp_nonce'] = $csp_nonce;

$siteName = dental_site_name();
$canonical = $canonicalPath !== '' ? $canonicalPath : '';

// Set CSP header for this response - MUST be before any output
$csp_policy = "default-src 'self'; " .
  "script-src 'self' 'nonce-{$csp_nonce}' https://www.googletagmanager.com https://www.goftino.com https://www.clarity.ms; " .
  "style-src 'self' 'nonce-{$csp_nonce}' https://fonts.googleapis.com; " .
  "font-src 'self' data:; " .
  "img-src 'self' data: https:; " .
  "connect-src 'self' https://www.google-analytics.com https://region1.google-analytics.com https://www.clarity.ms https://nshn.ir; " .
  "frame-src https://www.goftino.com; " .
  "object-src 'none'; " .
  "base-uri 'self'; " .
  "form-action 'self'; " .
  "report-uri /csp-report;";
header("Content-Security-Policy-Report-Only: " . $csp_policy);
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
  <style nonce="<?= $csp_nonce ?>" id="ana-font-faces"><?php readfile(__DIR__ . '/includes/font-faces.inc.php'); ?></style>
  <link rel="preload" as="font" type="font/woff2" href="/assets/fonts/ana/IRANSansXFaNum-Regular-f6a73f1631.woff2" crossorigin integrity="sha384-Z3/5mZI3yr97p+yaMxksv5plG+rOPk+9ZinG5noUfjzro+WE6HPh6qq/HFxOJqOK">
  <link rel="preload" href="/assets/theme/assets/style-rtl.min.css?ver=1.2.60" as="style" integrity="sha384-WZFTGNso2Z027C5B8V3kq9V/L/zeuFJ83KbNcGonD/yTqGLlt6VzaKWGw7zbFR7p" crossorigin>
  <link rel="stylesheet" href="/assets/theme/assets/style-rtl.min.css?ver=1.2.60" integrity="sha384-WZFTGNso2Z027C5B8V3kq9V/L/zeuFJ83KbNcGonD/yTqGLlt6VzaKWGw7zbFR7p" crossorigin>
  <link rel="stylesheet" href="/assets/bundles/ds-bundle-css-86786fe9add48d8e.css?ver=20261021g" media="print" onload="this.media='all'" integrity="sha384-IEYn+nnwrUmpL5JDG97c5VfaglP+sGb4J7VU1PcLknxQ0drJ4As7GMU1OZgz7cnf" crossorigin>
  <noscript><link rel="stylesheet" href="/assets/bundles/ds-bundle-css-86786fe9add48d8e.css?ver=20261021g" integrity="sha384-IEYn+nnwrUmpL5JDG97c5VfaglP+sGb4J7VU1PcLknxQ0drJ4As7GMU1OZgz7cnf" crossorigin></noscript>
  <link rel="stylesheet" href="/assets/theme/style-rtl.css?ver=1.2.59" media="print" onload="this.media='all'" integrity="sha384-laBlGu7u0UXlu2Ohj+NC0qBNrTrHckmld0T+Ss1XwTxPbWVC+fv6n0s/zJ1NHKHu" crossorigin>
  <noscript><link rel="stylesheet" href="/assets/theme/style-rtl.css?ver=1.2.59" integrity="sha384-laBlGu7u0UXlu2Ohj+NC0qBNrTrHckmld0T+Ss1XwTxPbWVC+fv6n0s/zJ1NHKHu" crossorigin></noscript>
  <link rel="stylesheet" href="/assets/css/site-pages.css?ver=20261110e" integrity="sha384-KPBNQkPLJDdJg4UoLg0w60Mci5yU8WNPdHdui8F9hDHAq3p+S6gzNpBnc8KMRTHG" crossorigin>
  <link rel="stylesheet" href="/assets/css/ana-enhancements.css?ver=20261102b" integrity="sha384-DoYWFOn6fCvdWdGDBd2/jHhAd8qQ0eY+55AuVF8oCEgFl7JmRH0NBvRdL8UGwQ+2" crossorigin>
  <link rel="stylesheet" href="/assets/css/ana-enhancements.css?ver=20261102b" integrity="sha384-DoYWFOn6fCvdWdGDBd2/jHhAd8qQ0eY+55AuVF8oCEgFl7JmRH0NBvRdL8UGwQ+2" crossorigin>
  <link rel="icon" href="/assets/media/2025/09/cropped-logo-3-32x32.webp" sizes="32x32">
  <!-- Google Tag Manager -->
  <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-N5PTVX8H"></script>
  <script nonce="<?= $csp_nonce ?>">
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
  </script>
  <script type="text/javascript">
    !function(){var i="EhPK7M",d=document,g=d.createElement("script"),s="https://www.goftino.com/widget/"+i,l=localStorage.getItem("goftino_"+i);g.type="text/javascript",g.async=!0,g.src=l?s+"?o="+l:s;d.getElementsByTagName("head")[0].appendChild(g);}();
  </script>
</head>
<body class="dental-inner-page has-ana-mobile-consultation-bar">
<?php readfile(__DIR__ . '/header.fragment.html'); ?>
<main class="dental-page mainView" id="main-content">
