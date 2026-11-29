<?php
$page_title = 'Project Gallery | Construction, Consulting & HVAC | Keane Builder';
$page_description = 'Browse construction, consulting, and HVAC project imagery from Keane Builder Consulting in Lake Worth, Florida — a modern look at the work we support.';
$page_keywords = 'construction gallery Lake Worth FL, HVAC projects Florida, building consulting gallery, Keane Builder Consulting';
$current_page = 'gallery';
$canonical_path = '/gallery';
$og_image_path = '/assets/images/gallery-01.jpg';
$og_image_alt = 'Construction and HVAC project gallery from Keane Builder Consulting';
require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/site-config.php';
?>

<section class="page-hero">
  <div class="hero-media"><img src="/assets/images/gallery-01.jpg" alt="Commercial construction site" width="1400" height="933" fetchpriority="high"></div>
  <div class="hero-overlay" aria-hidden="true"></div>
  <div class="page-hero-content">
    <p class="eyebrow" style="color:var(--copper-light);">Gallery</p>
    <h1>Construction. Consulting. HVAC.</h1>
    <p>A visual look at the building, consulting, and HVAC work we support for clients in Florida.</p>
  </div>
</section>

<section class="section section-muted">
  <div class="container">
    <div class="section-head reveal">
      <p class="eyebrow">Selected Work</p>
      <h2>Featured Florida Partners</h2>
      <p class="lead">Photos from each partner's Google Business Profile on Google Maps.</p>
    </div>
    <div class="work-grid">
      <?php foreach ($selected_work as $work): ?>
      <article class="work-card reveal">
        <div class="work-card-media">
          <img src="<?= htmlspecialchars($work['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($work['alt'], ENT_QUOTES, 'UTF-8') ?>" width="1160" height="900" loading="lazy">
        </div>
        <div class="work-card-body">
          <p class="eyebrow">Client</p>
          <h3><?= htmlspecialchars($work['client'], ENT_QUOTES, 'UTF-8') ?></h3>
          <div class="selected-work-meta">
            <span><?= htmlspecialchars($work['location'], ENT_QUOTES, 'UTF-8') ?></span>
            <span><?= htmlspecialchars($work['focus'], ENT_QUOTES, 'UTF-8') ?></span>
          </div>
          <p><?= htmlspecialchars($work['summary'], ENT_QUOTES, 'UTF-8') ?></p>
          <?php if (!empty($work['address'])): ?>
          <p class="form-hint"><?= htmlspecialchars($work['address'], ENT_QUOTES, 'UTF-8') ?></p>
          <?php endif; ?>
          <?php if (!empty($work['map_embed'])): ?>
          <div class="work-card-map">
            <iframe title="<?= htmlspecialchars($work['client'] . ' Google Map', ENT_QUOTES, 'UTF-8') ?>" src="<?= htmlspecialchars($work['map_embed'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
          </div>
          <?php endif; ?>
          <?php if (!empty($work['gallery_images']) && count($work['gallery_images']) > 1): ?>
          <div class="work-card-photos">
            <?php foreach ($work['gallery_images'] as $photo): ?>
            <img src="<?= htmlspecialchars($photo['src'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($photo['alt'], ENT_QUOTES, 'UTF-8') ?>" width="800" height="600" loading="lazy">
            <?php endforeach; ?>
          </div>
          <?php endif; ?>

          <?php if (!empty($work['website'])): ?>
          <p><a class="text-link" href="<?= htmlspecialchars($work['website'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Visit client website</a></p>
          <?php endif; ?>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <p class="eyebrow">Our Focus</p>
      <h2>Work Across Building &amp; Systems</h2>
      <p class="lead">Imagery representing the construction, consulting, and HVAC environments we help clients navigate. Contact us to discuss your project.</p>
    </div>

    <div class="gallery-filters reveal" role="tablist" aria-label="Gallery categories">
      <button type="button" class="gallery-filter is-active" data-filter="all">All</button>
      <button type="button" class="gallery-filter" data-filter="Construction">Construction</button>
      <button type="button" class="gallery-filter" data-filter="Consulting">Consulting</button>
      <button type="button" class="gallery-filter" data-filter="HVAC">HVAC</button>
      <button type="button" class="gallery-filter" data-filter="Building">Building</button>
    </div>

    <div class="gallery-grid">
      <?php foreach ($gallery as $item): ?>
      <figure class="gallery-item reveal" data-category="<?= htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8') ?>">
        <div class="gallery-item-media">
          <img src="<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($item['alt'], ENT_QUOTES, 'UTF-8') ?>" width="1400" height="933" loading="lazy">
        </div>
        <figcaption>
          <span class="gallery-cat"><?= htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8') ?></span>
          <strong><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></strong>
        </figcaption>
      </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="cta-band">
  <div class="container reveal">
    <h2>Have a Construction, Consulting, or HVAC Project?</h2>
    <p>Tell us what you are working on and we will follow up to start the conversation.</p>
    <a class="btn btn-copper" href="/project-enquiries">Discuss Your Project</a>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
