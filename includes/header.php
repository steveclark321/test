<?php
require_once __DIR__ . '/site-config.php';
$page_title = $page_title ?? 'KEANE BUILDER CONSULTING LLC | Construction Consulting Lake Worth FL';
$page_description = $page_description ?? 'KEANE BUILDER CONSULTING LLC provides professional building and construction consulting from Lake Worth, Florida.';
$current_page = $current_page ?? '';
$body_class = $body_class ?? '';
$canonical = ($site['base_url'] ?? '') . ($canonical_path ?? '/');
$header_transparent = !empty($header_transparent);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?></title>
  <meta name="description" content="<?= htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8') ?>">
  <link rel="canonical" href="<?= htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="theme-color" content="#142435">
  <meta property="og:title" content="<?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:description" content="<?= htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:site_name" content="KEANE BUILDER CONSULTING LLC">
  <meta property="og:locale" content="en_US">
  <meta property="og:image" content="<?= htmlspecialchars(($site['base_url'] ?? '') . '/assets/images/hero.jpg', ENT_QUOTES, 'UTF-8') ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="twitter:description" content="<?= htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8') ?>">
  <link rel="icon" href="/assets/logo/favicon.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/styles.css">
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "ProfessionalService",
    "name": "KEANE BUILDER CONSULTING LLC",
    "url": "<?= htmlspecialchars($site['base_url'], ENT_QUOTES, 'UTF-8') ?>",
    "email": "info@keanebuilderconsulting.com",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "3080 Buccaneer Road",
      "addressLocality": "Lake Worth",
      "addressRegion": "FL",
      "postalCode": "33462",
      "addressCountry": "US"
    },
    "areaServed": "Florida",
    "description": "Professional building and construction consulting based in Lake Worth, Florida."
  }
  </script>
</head>
<body class="<?= htmlspecialchars($body_class, ENT_QUOTES, 'UTF-8') ?><?= $header_transparent ? ' has-transparent-header' : '' ?>">
  <a class="skip-link" href="#main">Skip to main content</a>
  <header class="site-header<?= $header_transparent ? ' is-transparent' : '' ?>" id="top">
    <div class="header-inner">
      <a class="brand" href="/" aria-label="KEANE BUILDER CONSULTING LLC home">
        <img src="/assets/logo/logo-white.svg" alt="KEANE BUILDER CONSULTING LLC" width="240" height="42" class="brand-logo brand-logo-light">
        <img src="/assets/logo/logo.svg" alt="" width="240" height="42" class="brand-logo brand-logo-dark" aria-hidden="true">
      </a>
      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="Open menu">
        <span></span><span></span><span></span>
      </button>
      <nav class="primary-nav" id="primary-nav" aria-label="Primary">
        <ul>
          <?php foreach ($nav_items as $item): ?>
            <?php $active = ($current_page === $item['slug']) ? ' aria-current="page"' : ''; ?>
            <li><a href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8') ?>"<?= $active ?>><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?></a></li>
          <?php endforeach; ?>
          <li class="nav-cta"><a class="btn btn-copper btn-sm" href="/project-enquiries">Discuss Your Project</a></li>
        </ul>
      </nav>
    </div>
  </header>
  <main id="main">
