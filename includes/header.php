<?php
require_once __DIR__ . '/site-config.php';

$page_title = $page_title ?? 'KEANE BUILDER CONSULTING LLC | Construction Consulting Lake Worth FL';
$page_description = $page_description ?? 'KEANE BUILDER CONSULTING LLC provides professional building and construction consulting from Lake Worth, Florida.';
$page_keywords = $page_keywords ?? 'construction consulting Lake Worth FL, building consulting Florida, construction consulting Florida, building project consulting, construction project advisory';
$current_page = $current_page ?? '';
$body_class = $body_class ?? '';
$canonical_path = $canonical_path ?? '/';
$canonical = rtrim($site['base_url'] ?? '', '/') . ($canonical_path === '/' ? '/' : $canonical_path);
$header_transparent = !empty($header_transparent);
$robots = $robots ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
$og_type = $og_type ?? 'website';
$og_image_path = $og_image_path ?? '/assets/images/hero.jpg';
$og_image = rtrim($site['base_url'] ?? '', '/') . $og_image_path;
$og_image_alt = $og_image_alt ?? 'KEANE BUILDER CONSULTING LLC — construction consulting in Lake Worth, Florida';

$breadcrumb_map = [
    'home' => [['name' => 'Home', 'path' => '/']],
    'about' => [['name' => 'Home', 'path' => '/'], ['name' => 'About Us', 'path' => '/about']],
    'services' => [['name' => 'Home', 'path' => '/'], ['name' => 'Services', 'path' => '/services']],
    'approach' => [['name' => 'Home', 'path' => '/'], ['name' => 'Our Approach', 'path' => '/our-approach']],
    'gallery' => [['name' => 'Home', 'path' => '/'], ['name' => 'Gallery', 'path' => '/gallery']],
    'enquiries' => [['name' => 'Home', 'path' => '/'], ['name' => 'Project Enquiries', 'path' => '/project-enquiries']],
    'contact' => [['name' => 'Home', 'path' => '/'], ['name' => 'Contact', 'path' => '/contact']],
    'privacy' => [['name' => 'Home', 'path' => '/'], ['name' => 'Privacy Policy', 'path' => '/privacy-policy']],
    'terms' => [['name' => 'Home', 'path' => '/'], ['name' => 'Terms of Use', 'path' => '/terms']],
];
$breadcrumbs = $breadcrumb_map[$current_page] ?? [['name' => 'Home', 'path' => '/']];

$org_schema = [
    '@context' => 'https://schema.org',
    '@type' => 'ProfessionalService',
    '@id' => rtrim($site['base_url'], '/') . '/#business',
    'name' => 'KEANE BUILDER CONSULTING LLC',
    'url' => $site['base_url'],
    'email' => $site['email'],
    'telephone' => '+1' . $site['phone_raw'],
    'image' => rtrim($site['base_url'], '/') . '/assets/images/hero.jpg',
    'logo' => rtrim($site['base_url'], '/') . '/assets/logo/logo.png',
    'founder' => [
        '@type' => 'Person',
        'name' => 'Scott Keane',
        'jobTitle' => 'Owner',
        'image' => rtrim($site['base_url'], '/') . '/assets/images/scott-keane.jpg',
    ],
    'employee' => [
        '@type' => 'Person',
        'name' => 'Scott Keane',
        'jobTitle' => 'Owner',
        'image' => rtrim($site['base_url'], '/') . '/assets/images/scott-keane.jpg',
    ],
    'description' => 'Construction, consulting, and HVAC project support based in Lake Worth, Florida.',
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => $site['address_line1'],
        'addressLocality' => 'Lake Worth',
        'addressRegion' => 'FL',
        'postalCode' => '33462',
        'addressCountry' => 'US',
    ],
    'areaServed' => [
        ['@type' => 'AdministrativeArea', 'name' => 'Florida'],
        ['@type' => 'City', 'name' => 'Lake Worth'],
    ],
];

$website_schema = [
    '@context' => 'https://schema.org',
    '@type' => 'WebSite',
    '@id' => rtrim($site['base_url'], '/') . '/#website',
    'name' => 'KEANE BUILDER CONSULTING',
    'url' => $site['base_url'],
    'publisher' => ['@id' => rtrim($site['base_url'], '/') . '/#business'],
    'inLanguage' => 'en-US',
];

$webpage_types = [
    'home' => 'WebPage',
    'about' => 'AboutPage',
    'contact' => 'ContactPage',
    'privacy' => 'WebPage',
    'terms' => 'WebPage',
    'services' => 'CollectionPage',
    'gallery' => 'CollectionPage',
    'approach' => 'WebPage',
    'enquiries' => 'WebPage',
];
$webpage_schema = [
    '@context' => 'https://schema.org',
    '@type' => $webpage_types[$current_page] ?? 'WebPage',
    '@id' => $canonical . '#webpage',
    'url' => $canonical,
    'name' => $page_title,
    'description' => $page_description,
    'isPartOf' => ['@id' => rtrim($site['base_url'], '/') . '/#website'],
    'about' => ['@id' => rtrim($site['base_url'], '/') . '/#business'],
    'inLanguage' => 'en-US',
];

$breadcrumb_items = [];
foreach ($breadcrumbs as $i => $crumb) {
    $breadcrumb_items[] = [
        '@type' => 'ListItem',
        'position' => $i + 1,
        'name' => $crumb['name'],
        'item' => rtrim($site['base_url'], '/') . ($crumb['path'] === '/' ? '/' : $crumb['path']),
    ];
}
$breadcrumb_schema = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => $breadcrumb_items,
];

$schema_graph = [$org_schema, $website_schema, $webpage_schema, $breadcrumb_schema];
if (!empty($page_schema) && is_array($page_schema)) {
    $schema_graph[] = $page_schema;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?></title>
  <meta name="description" content="<?= htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="keywords" content="<?= htmlspecialchars($page_keywords, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="robots" content="<?= htmlspecialchars($robots, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="googlebot" content="<?= htmlspecialchars($robots, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="author" content="KEANE BUILDER CONSULTING LLC">
  <meta name="geo.region" content="US-FL">
  <meta name="geo.placename" content="Lake Worth">
  <meta name="geo.position" content="26.615; -80.057">
  <meta name="ICBM" content="26.615, -80.057">
  <link rel="canonical" href="<?= htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="theme-color" content="#142435">

  <meta property="og:title" content="<?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:description" content="<?= htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:type" content="<?= htmlspecialchars($og_type, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:url" content="<?= htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:site_name" content="KEANE BUILDER CONSULTING">
  <meta property="og:locale" content="en_US">
  <meta property="og:image" content="<?= htmlspecialchars($og_image, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:image:alt" content="<?= htmlspecialchars($og_image_alt, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">

  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="twitter:description" content="<?= htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="twitter:image" content="<?= htmlspecialchars($og_image, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="twitter:image:alt" content="<?= htmlspecialchars($og_image_alt, ENT_QUOTES, 'UTF-8') ?>">

  <link rel="icon" href="/assets/logo/favicon.png" type="image/png">
  <link rel="apple-touch-icon" href="/assets/logo/favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/styles.css">

  <script type="application/ld+json">
<?= json_encode($schema_graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
  </script>
</head>
<body class="<?= htmlspecialchars($body_class, ENT_QUOTES, 'UTF-8') ?><?= $header_transparent ? ' has-transparent-header' : '' ?>">
  <a class="skip-link" href="#main">Skip to main content</a>
  <header class="site-header<?= $header_transparent ? ' is-transparent' : '' ?>" id="top">
    <div class="header-inner">
      <a class="brand" href="/" aria-label="Keane Builder Consulting home">
        <img src="/assets/logo/logo-white.png" alt="Keane Builder Consulting" width="88" height="88" class="brand-logo brand-logo-light">
        <img src="/assets/logo/logo.png" alt="" width="88" height="88" class="brand-logo brand-logo-dark" aria-hidden="true">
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
