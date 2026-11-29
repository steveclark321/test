<?php
$page_title = 'KEANE BUILDER CONSULTING LLC | Construction Consulting Lake Worth FL';
$page_description = 'KEANE BUILDER CONSULTING LLC provides professional building and construction consulting from Lake Worth, Florida — thoughtful planning and informed project discussions.';
$current_page = 'home';
$canonical_path = '/';
$header_transparent = true;
require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/site-config.php';
?>

<section class="hero" aria-label="Homepage hero">
  <div class="hero-media">
    <img src="/assets/images/hero.jpg" alt="Modern commercial construction and architectural development" width="1920" height="1280" fetchpriority="high">
  </div>
  <div class="hero-overlay" aria-hidden="true"></div>
  <div class="hero-content">
    <p class="hero-kicker">KEANE BUILDER CONSULTING LLC</p>
    <h1>Building Better Decisions. Creating Stronger Foundations.</h1>
    <p>Professional building and construction consulting focused on thoughtful planning, informed decisions, and a more structured approach to project development.</p>
    <div class="hero-actions">
      <a class="btn btn-copper" href="/project-enquiries">Discuss Your Project</a>
      <a class="btn btn-outline" href="/services">Explore Our Services</a>
    </div>
    <p class="hero-location">Based in Lake Worth, Florida</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-2">
      <div class="copy reveal">
        <p class="eyebrow">Introduction</p>
        <h2>Practical Insight. Professional Perspective.</h2>
        <p>KEANE BUILDER CONSULTING LLC is based in Lake Worth, Florida. We aim to provide a professional point of contact for individuals and businesses seeking guidance related to building and construction projects.</p>
        <p>Our approach emphasizes clear communication, thoughtful planning, attention to detail, and an understanding of the considerations involved in construction and property development.</p>
        <p style="margin-top:1.5rem;"><a class="btn btn-outline-dark" href="/about">About Our Company</a></p>
      </div>
      <div class="media-frame reveal">
        <img src="/assets/images/architecture.jpg" alt="Architectural structure and building details" width="1200" height="800" loading="lazy">
      </div>
    </div>
  </div>
</section>

<section class="section section-muted">
  <div class="container">
    <div class="section-head center reveal">
      <p class="eyebrow">What We Offer</p>
      <h2>Consulting Focus Areas</h2>
      <p class="lead">Proposed service categories for building and construction-related discussions. Offerings can be refined as the business confirms its consulting scope.</p>
    </div>
    <div class="grid-3">
      <?php foreach (array_slice($services, 0, 3) as $service): ?>
      <article class="service-card reveal">
        <div class="service-card-media">
          <img src="<?= htmlspecialchars($service['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($service['alt'], ENT_QUOTES, 'UTF-8') ?>" width="800" height="500" loading="lazy">
        </div>
        <div class="service-card-body">
          <h3><?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?></h3>
          <p><?= htmlspecialchars($service['short'], ENT_QUOTES, 'UTF-8') ?></p>
          <a class="text-link" href="/services#<?= htmlspecialchars($service['id'], ENT_QUOTES, 'UTF-8') ?>">Learn more →</a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <p class="reveal" style="text-align:center;margin-top:2rem;"><a class="btn btn-outline-dark" href="/services">View Our Services</a></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head center reveal">
      <p class="eyebrow">Why Work With Us</p>
      <h2>A More Thoughtful Approach to Construction.</h2>
    </div>
    <div class="grid-4">
      <article class="principle reveal"><div class="principle-icon">01</div><h3>Clear Communication</h3><p>Straightforward discussions that help clients understand priorities, questions, and next steps.</p></article>
      <article class="principle reveal"><div class="principle-icon">02</div><h3>Attention to Detail</h3><p>Careful review of project information so important considerations are not overlooked.</p></article>
      <article class="principle reveal"><div class="principle-icon">03</div><h3>Practical Perspective</h3><p>A grounded consulting viewpoint focused on usable insight rather than unnecessary complexity.</p></article>
      <article class="principle reveal"><div class="principle-icon">04</div><h3>Professional Approach</h3><p>Respectful, organized engagement designed for individuals and businesses evaluating construction projects.</p></article>
    </div>
  </div>
</section>

<section class="section section-navy">
  <div class="container">
    <div class="section-head reveal">
      <p class="eyebrow" style="color:var(--copper-light);">Our Approach</p>
      <h2>A Clear Path From First Conversation to Next Steps</h2>
    </div>
    <div class="process-list">
      <div class="process-item reveal"><div class="process-num">01</div><div><h3>Initial Discussion</h3><p>Understand the client's project, goals, and requirements.</p></div></div>
      <div class="process-item reveal"><div class="process-num">02</div><div><h3>Project Understanding</h3><p>Review the information provided and identify important considerations.</p></div></div>
      <div class="process-item reveal"><div class="process-num">03</div><div><h3>Consultation</h3><p>Discuss relevant options, priorities, and next steps.</p></div></div>
      <div class="process-item reveal"><div class="process-num">04</div><div><h3>Moving Forward</h3><p>Help the client understand the next stage of their project.</p></div></div>
    </div>
    <p class="reveal" style="margin-top:2rem;"><a class="btn btn-copper" href="/our-approach">Start a Conversation</a></p>
  </div>
</section>

<section class="section section-muted">
  <div class="container">
    <div class="section-head reveal">
      <p class="eyebrow">Location</p>
      <h2>Proudly Based in Lake Worth, Florida.</h2>
    </div>
    <div class="location-card reveal">
      <div class="location-copy">
        <h3>KEANE BUILDER CONSULTING LLC</h3>
        <p>3080 Buccaneer Road<br>Lake Worth, FL 33462<br>United States</p>
        <p><a href="mailto:info@keanebuilderconsulting.com">info@keanebuilderconsulting.com</a></p>
        <p style="margin-top:1.5rem;"><a class="btn btn-copper" href="/contact">Contact Our Team</a></p>
      </div>
      <div class="map-embed">
        <iframe title="KEANE BUILDER CONSULTING LLC location map" src="<?= htmlspecialchars($site['map_embed'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
      </div>
    </div>
  </div>
</section>

<section class="cta-band">
  <div class="container reveal">
    <h2>Let's Talk About Your Next Project.</h2>
    <p>Have a building or construction-related project in mind? Get in touch to start a conversation.</p>
    <a class="btn btn-copper" href="/contact">Contact Our Team</a>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
