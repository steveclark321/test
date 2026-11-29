<?php
$page_title = 'KEANE BUILDER CONSULTING LLC | Construction Consulting Lake Worth FL';
$page_description = 'KEANE BUILDER CONSULTING LLC provides building and construction consulting from Lake Worth, Florida — practical planning support and clear project guidance.';
$current_page = 'home';
$canonical_path = '/';
$header_transparent = true;
require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/site-config.php';
?>

<section class="hero" aria-label="Homepage hero">
  <div class="hero-media">
    <img src="/assets/images/hero.jpg" alt="Modern commercial buildings in a professional development setting" width="2400" height="1600" fetchpriority="high">
  </div>
  <div class="hero-overlay" aria-hidden="true"></div>
  <div class="hero-content">
    <p class="hero-kicker">KEANE BUILDER CONSULTING LLC</p>
    <h1>Building Better Decisions. Creating Stronger Foundations.</h1>
    <p>Professional building and construction consulting for clients who need clear guidance, careful planning, and a structured approach to project development.</p>
    <div class="hero-actions">
      <a class="btn btn-copper" href="/project-enquiries">Discuss Your Project</a>
      <a class="btn btn-outline" href="/services">Explore Our Services</a>
    </div>
    <p class="hero-location">Based in Lake Worth, Florida</p>
  </div>
</section>

<div class="identity-bar">
  <div class="container identity-bar-inner">
    <span><strong>KEANE BUILDER CONSULTING LLC</strong> · Florida Limited Liability Company</span>
    <span>3080 Buccaneer Road, Lake Worth, FL 33462</span>
    <a href="mailto:info@keanebuilderconsulting.com">info@keanebuilderconsulting.com</a>
  </div>
</div>

<section class="section">
  <div class="container">
    <div class="grid-2">
      <div class="copy reveal">
        <p class="eyebrow">Who We Are</p>
        <h2>Practical Insight. Professional Perspective.</h2>
        <p>KEANE BUILDER CONSULTING LLC is a Lake Worth, Florida consulting business that works with individuals and organizations on building and construction-related projects.</p>
        <p>Clients come to us when they need a clear sounding board — someone who can help organize project information, surface important considerations, and support more informed decisions as plans take shape.</p>
        <p style="margin-top:1.5rem;"><a class="btn btn-outline-dark" href="/about">About Our Company</a></p>
      </div>
      <div class="media-frame reveal">
        <img src="/assets/images/architecture.jpg" alt="Architectural structure and building form" width="1600" height="1067" loading="lazy">
      </div>
    </div>
  </div>
</section>

<section class="section section-muted">
  <div class="container">
    <div class="section-head reveal">
      <p class="eyebrow">Services</p>
      <h2>How We Support Your Project</h2>
      <p class="lead">From early planning conversations to project review, we help clients approach building and construction decisions with greater clarity.</p>
    </div>
    <div class="featured-services">
      <?php foreach (array_slice($services, 0, 3) as $service): ?>
      <article class="featured-service reveal">
        <div class="featured-service-media">
          <img src="<?= htmlspecialchars($service['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($service['alt'], ENT_QUOTES, 'UTF-8') ?>" width="800" height="600" loading="lazy">
        </div>
        <div>
          <h3><?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?></h3>
          <p><?= htmlspecialchars($service['short'], ENT_QUOTES, 'UTF-8') ?></p>
          <a class="text-link" href="/services#<?= htmlspecialchars($service['id'], ENT_QUOTES, 'UTF-8') ?>">Learn more</a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <p class="reveal" style="margin-top:2rem;"><a class="btn btn-outline-dark" href="/services">View All Services</a></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head center reveal">
      <p class="eyebrow">Our Standards</p>
      <h2>A More Thoughtful Approach to Construction.</h2>
    </div>
    <div class="principle-row reveal">
      <article class="principle"><div class="principle-icon">01</div><h3>Clear Communication</h3><p>Straightforward conversations that help you understand priorities, open questions, and practical next steps.</p></article>
      <article class="principle"><div class="principle-icon">02</div><h3>Attention to Detail</h3><p>Careful review of project information so important considerations are identified early.</p></article>
      <article class="principle"><div class="principle-icon">03</div><h3>Practical Perspective</h3><p>Grounded advice focused on usable insight — not complexity for its own sake.</p></article>
      <article class="principle"><div class="principle-icon">04</div><h3>Professional Approach</h3><p>Organized, respectful engagement suited to property owners, developers, and business clients.</p></article>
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
      <div class="process-item reveal"><div class="process-num">01</div><div><h3>Initial Discussion</h3><p>We learn about your project, goals, and requirements so the conversation starts on solid ground.</p></div></div>
      <div class="process-item reveal"><div class="process-num">02</div><div><h3>Project Understanding</h3><p>We review the information you provide and identify the considerations that matter most.</p></div></div>
      <div class="process-item reveal"><div class="process-num">03</div><div><h3>Consultation</h3><p>We discuss options, priorities, and practical next steps in clear, usable terms.</p></div></div>
      <div class="process-item reveal"><div class="process-num">04</div><div><h3>Moving Forward</h3><p>We help you understand what comes next so you can continue with greater confidence.</p></div></div>
    </div>
    <p class="reveal" style="margin-top:2rem;"><a class="btn btn-copper" href="/project-enquiries">Start a Conversation</a></p>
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
        <p style="margin-top:.75rem;"><a href="<?= htmlspecialchars($site['map_link'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">View on Google Maps</a></p>
        <p style="margin-top:1.5rem;"><a class="btn btn-copper" href="/contact">Contact Our Team</a></p>
      </div>
      <div class="map-embed">
        <iframe title="KEANE BUILDER CONSULTING LLC location map" src="<?= htmlspecialchars($site['map_embed'], ENT_QUOTES, 'UTF-8') ?>" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
      </div>
    </div>
  </div>
</section>

<section class="cta-band">
  <div class="container reveal">
    <h2>Let's Talk About Your Next Project.</h2>
    <p>Have a building or construction-related project in mind? Reach out and we will follow up to start the conversation.</p>
    <a class="btn btn-copper" href="/contact">Contact Our Team</a>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
