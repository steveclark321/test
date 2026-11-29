<?php
$page_title = 'Construction Consulting Services | Lake Worth FL';
$page_description = 'Explore building and construction consulting services in Lake Worth, FL: project planning, construction project advisory, development guidance, and project review.';
$page_keywords = 'construction consulting services, building project consulting, construction project advisory, construction consulting Florida, Lake Worth FL';
$current_page = 'services';
$canonical_path = '/services';
$og_image_path = '/assets/images/structural.jpg';
$og_image_alt = 'Construction consulting services from KEANE BUILDER CONSULTING LLC';
require_once __DIR__ . '/includes/site-config.php';
$page_schema = [
    '@context' => 'https://schema.org',
    '@type' => 'ItemList',
    'name' => 'Construction Consulting Services',
    'description' => 'Building and construction consulting services from KEANE BUILDER CONSULTING LLC in Lake Worth, Florida.',
    'numberOfItems' => count($services),
    'itemListElement' => [],
];
foreach ($services as $i => $service) {
    $page_schema['itemListElement'][] = [
        '@type' => 'ListItem',
        'position' => $i + 1,
        'name' => $service['title'],
        'url' => $site['base_url'] . '/services#' . $service['id'],
        'description' => $service['short'],
    ];
}
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="hero-media"><img src="/assets/images/structural.jpg" alt="Structural steel and construction progress" width="1600" height="1067" fetchpriority="high"></div>
  <div class="hero-overlay" aria-hidden="true"></div>
  <div class="page-hero-content">
    <p class="eyebrow" style="color:var(--copper-light);">Services</p>
    <h1>Building &amp; Construction Consulting</h1>
    <p>Support for building projects and construction consulting — including planning, advisory, review, and development-related discussions.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <p class="lead reveal" style="max-width:44rem;margin-bottom:2rem;">KEANE BUILDER CONSULTING LLC supports clients across the following consulting areas. Share your project details and we will help determine where to begin.</p>
    <?php foreach ($services as $service): ?>
      <article class="service-block reveal" id="<?= htmlspecialchars($service['id'], ENT_QUOTES, 'UTF-8') ?>">
        <div class="service-block-media">
          <img src="<?= htmlspecialchars($service['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($service['alt'], ENT_QUOTES, 'UTF-8') ?>" width="1200" height="800" loading="lazy">
        </div>
        <div>
          <h2><?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?></h2>
          <p><?= htmlspecialchars($service['detail'], ENT_QUOTES, 'UTF-8') ?></p>
          <h3 style="font-size:1.05rem;margin-top:1.25rem;">What this typically involves</h3>
          <ul class="benefit-list">
            <?php foreach ($service['involves'] as $item): ?>
              <li><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
          </ul>
          <a class="text-link" href="/project-enquiries">Enquire about this service</a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="cta-band">
  <div class="container reveal">
    <h2>Not Sure Which Service Fits?</h2>
    <p>Start with a conversation. Share a few details and we will help you find the right place to begin.</p>
    <a class="btn btn-copper" href="/project-enquiries">Discuss Your Project</a>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
