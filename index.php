<?php
$page_title = 'Construction, Consulting & HVAC | Lake Worth FL | Keane Builder';
$page_description = 'Keane Builder Consulting in Lake Worth, FL — construction support, professional consulting, and HVAC project guidance for building owners and businesses.';
$page_keywords = 'construction consulting Lake Worth FL, HVAC consulting Florida, building consulting, construction services Florida, Keane Builder Consulting';
$current_page = 'home';
$canonical_path = '/';
$og_image_path = '/assets/images/hero.jpg';
$og_image_alt = 'Construction, consulting, and HVAC services in Lake Worth, Florida';
$header_transparent = true;
require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/site-config.php';
?>

<section class="hero" aria-label="Homepage hero">
  <div class="hero-media">
    <img src="/assets/images/hero.jpg" alt="Modern commercial construction and development" width="2400" height="1600" fetchpriority="high">
  </div>
  <div class="hero-overlay" aria-hidden="true"></div>
  <div class="hero-content">
    <p class="hero-kicker">KEANE BUILDER CONSULTING</p>
    <h1>Construction. Consulting. HVAC.</h1>
    <p>A modern Florida firm helping clients move building projects forward — with construction support, clear consulting, and HVAC-related project guidance.</p>
    <div class="hero-actions">
      <a class="btn btn-copper" href="/project-enquiries">Discuss Your Project</a>
      <a class="btn btn-outline" href="/gallery">View Gallery</a>
    </div>
    <p class="hero-location">Based in Lake Worth, Florida</p>
  </div>
</section>

<div class="identity-bar">
  <div class="container identity-bar-inner">
    <span><strong>KEANE BUILDER CONSULTING</strong> · Lake Worth, Florida</span>
    <a href="<?= htmlspecialchars($site['phone_href'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($site['phone'], ENT_QUOTES, 'UTF-8') ?></a>
    <a href="mailto:info@keanebuilderconsulting.com">info@keanebuilderconsulting.com</a>
  </div>
</div>

<section class="section">
  <div class="container">
    <div class="grid-2">
      <div class="copy reveal">
        <p class="eyebrow">Who We Are</p>
        <h2>Built for Construction &amp; Consulting Work</h2>
        <p>Led by owner <strong>Scott Keane</strong>, Keane Builder Consulting serves clients who need more than a single specialty. We work across construction project support, professional consulting conversations, and HVAC-related planning.</p>
        <p>From organizing a building project to advising on next steps or discussing mechanical comfort systems, we help keep decisions clear and practical.</p>
        <p style="margin-top:1.5rem;"><a class="btn btn-outline-dark" href="/about">About Our Company</a></p>
      </div>
      <div class="media-frame reveal owner-home-photo">
        <img src="/assets/images/scott-keane.jpg" alt="Scott Keane, owner of Keane Builder Consulting" width="1024" height="682" loading="lazy">
        <p class="owner-caption"><strong>Scott Keane</strong> — Owner</p>
      </div>
    </div>
  </div>
</section>

<section class="section section-muted">
  <div class="container">
    <div class="section-head center reveal">
      <p class="eyebrow">What We Handle</p>
      <h2>Three Core Focus Areas</h2>
      <p class="lead">Construction, consulting, and HVAC — connected under one professional team in Lake Worth, Florida.</p>
    </div>
    <div class="grid-3">
      <?php foreach ($pillars as $pillar): ?>
      <article class="service-card reveal">
        <div class="service-card-media">
          <img src="<?= htmlspecialchars($pillar['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($pillar['alt'], ENT_QUOTES, 'UTF-8') ?>" width="800" height="500" loading="lazy">
        </div>
        <div class="service-card-body">
          <h3><?= htmlspecialchars($pillar['title'], ENT_QUOTES, 'UTF-8') ?></h3>
          <p><?= htmlspecialchars($pillar['short'], ENT_QUOTES, 'UTF-8') ?></p>
          <a class="text-link" href="/services#<?= htmlspecialchars($pillar['id'] === 'construction' ? 'construction-services' : ($pillar['id'] === 'hvac' ? 'hvac-services' : 'building-consulting'), ENT_QUOTES, 'UTF-8') ?>">Learn more</a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <p class="reveal" style="text-align:center;margin-top:2rem;"><a class="btn btn-outline-dark" href="/services">View All Services</a></p>
  </div>
</section>

<section class="section section-muted">
  <div class="container">
    <div class="section-head reveal">
      <p class="eyebrow">Selected Work</p>
      <h2>Florida Partners We Have Worked With</h2>
      <p class="lead">A growing set of construction and consulting jobs across Florida — with photos from each company's Google Business listing.</p>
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
      <p class="eyebrow">Gallery</p>
      <h2>A Look at the Work We Support</h2>
      <p class="lead">Construction sites, building systems, and consulting environments — the kind of projects clients bring to us.</p>
    </div>
    <div class="gallery-grid gallery-grid-home">
      <?php foreach (array_slice($gallery, 0, 6) as $item): ?>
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
    <p class="reveal" style="margin-top:2rem;"><a class="btn btn-outline-dark" href="/gallery">Open Full Gallery</a></p>
  </div>
</section>

<section class="section section-navy">
  <div class="container">
    <div class="section-head center reveal">
      <p class="eyebrow" style="color:var(--copper-light);">Our Standards</p>
      <h2>A Clear, Modern Way to Move Projects Forward</h2>
    </div>
    <div class="principle-row reveal">
      <article class="principle"><div class="principle-icon">01</div><h3>Clear Communication</h3><p>Straightforward conversations across construction, consulting, and HVAC discussions.</p></article>
      <article class="principle"><div class="principle-icon">02</div><h3>Attention to Detail</h3><p>Careful review of project information so important considerations are identified early.</p></article>
      <article class="principle"><div class="principle-icon">03</div><h3>Practical Perspective</h3><p>Grounded advice focused on usable next steps — not unnecessary complexity.</p></article>
      <article class="principle"><div class="principle-icon">04</div><h3>Professional Approach</h3><p>Organized engagement for property owners, developers, and business clients.</p></article>
    </div>
    <p class="reveal" style="text-align:center;margin-top:2.5rem;"><a class="btn btn-copper" href="/our-approach">See How We Work</a></p>
  </div>
</section>

<section class="cta-band">
  <div class="container reveal">
    <h2>Let's Talk About Your Next Project.</h2>
    <p>Construction, consulting, or HVAC — reach out and we will follow up to start the conversation.</p>
    <a class="btn btn-copper" href="/contact">Contact Our Team</a>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
