<?php
$page_title = 'Construction Consulting Lake Worth FL | KEANE BUILDER CONSULTING LLC';
$page_description = 'Construction consulting in Lake Worth, FL from KEANE BUILDER CONSULTING LLC. Building project consulting, planning support, and construction project advisory.';
$page_keywords = 'construction consulting Lake Worth FL, building consulting Florida, construction consulting Florida, building project consulting, construction project advisory';
$current_page = 'home';
$canonical_path = '/';
$og_image_path = '/assets/images/hero.jpg';
$og_image_alt = 'Commercial buildings representing construction consulting in Lake Worth, Florida';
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
    <span><strong>KEANE BUILDER CONSULTING LLC</strong> · Lake Worth, Florida</span>
    <a href="<?= htmlspecialchars($site['phone_href'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($site['phone'], ENT_QUOTES, 'UTF-8') ?></a>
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
    <p class="reveal" style="text-align:center;margin-top:2.5rem;"><a class="btn btn-outline-dark" href="/our-approach">See How We Work</a></p>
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
