<?php
$page_title = 'Services | KEANE BUILDER CONSULTING LLC';
$page_description = 'Explore proposed building and construction consulting services from KEANE BUILDER CONSULTING LLC in Lake Worth, Florida.';
$current_page = 'services';
$canonical_path = '/services';
require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/site-config.php';
?>

<section class="page-hero">
  <div class="hero-media"><img src="/assets/images/structural.jpg" alt="Structural construction details on a development project" width="1200" height="800" fetchpriority="high"></div>
  <div class="hero-overlay" aria-hidden="true"></div>
  <div class="page-hero-content">
    <p class="eyebrow" style="color:var(--copper-light);">Services</p>
    <h1>Building &amp; Construction Consulting Services</h1>
    <p>Proposed consulting categories designed to support thoughtful project discussions. Service descriptions are editable as offerings are confirmed.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <p class="lead reveal" style="max-width:44rem;margin-bottom:1rem;">These service descriptions outline how KEANE BUILDER CONSULTING LLC may support clients. They do not imply licensed contracting, engineering, architecture, inspection, or construction management services.</p>
    <?php foreach ($services as $service): ?>
      <article class="service-block reveal" id="<?= htmlspecialchars($service['id'], ENT_QUOTES, 'UTF-8') ?>">
        <div class="service-block-media">
          <img src="<?= htmlspecialchars($service['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($service['alt'], ENT_QUOTES, 'UTF-8') ?>" width="800" height="500" loading="lazy">
        </div>
        <div>
          <h2><?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?></h2>
          <p><?= htmlspecialchars($service['detail'], ENT_QUOTES, 'UTF-8') ?></p>
          <h3 style="font-size:1.1rem;margin-top:1.25rem;">What this may involve</h3>
          <ul class="benefit-list">
            <?php foreach ($service['involves'] as $item): ?>
              <li><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
          </ul>
          <a class="btn btn-copper" href="/project-enquiries">Submit a Project Enquiry</a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="cta-band">
  <div class="container reveal">
    <h2>Not Sure Where to Begin?</h2>
    <p>Start with a conversation. Share your project details and we will follow up with next steps.</p>
    <a class="btn btn-copper" href="/contact">Contact Our Team</a>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
