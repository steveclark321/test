<?php
$page_title = 'Contact | Construction Consulting Lake Worth FL';
$page_description = 'Contact KEANE BUILDER CONSULTING LLC in Lake Worth, Florida for building and construction consulting. Call (728) 231-1659 or email info@keanebuilderconsulting.com.';
$page_keywords = 'contact construction consulting Lake Worth FL, building consulting Florida, KEANE BUILDER CONSULTING LLC contact';
$current_page = 'contact';
$canonical_path = '/contact';
$og_image_path = '/assets/images/building-detail.jpg';
$og_image_alt = 'Contact KEANE BUILDER CONSULTING LLC in Lake Worth, Florida';
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="hero-media"><img src="/assets/images/building-detail.jpg" alt="Building exterior detail in a professional development setting" width="1200" height="800" fetchpriority="high"></div>
  <div class="hero-overlay" aria-hidden="true"></div>
  <div class="page-hero-content">
    <p class="eyebrow" style="color:var(--copper-light);">Contact</p>
    <h1>Let's Start a Conversation.</h1>
    <p>Call or email us, or send a message below. We respond to enquiries from our Lake Worth, Florida office.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="contact-layout">
      <aside class="contact-card reveal">
        <h2>KEANE BUILDER CONSULTING LLC</h2>
        <p style="margin-top:-.35rem;color:rgba(255,255,255,.7);font-size:.92rem;">Florida Limited Liability Company</p>
        <ul class="contact-list">
          <li>
            <strong>Address</strong>
            3080 Buccaneer Road<br>
            Lake Worth, FL 33462<br>
            United States
          </li>
          <li>
            <strong>Phone</strong>
            <a href="<?= htmlspecialchars($site['phone_href'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($site['phone'], ENT_QUOTES, 'UTF-8') ?></a>
          </li>
          <li>
            <strong>Email</strong>
            <a href="mailto:info@keanebuilderconsulting.com">info@keanebuilderconsulting.com</a>
          </li>
        </ul>
        <div class="map-embed" style="margin-top:1rem;">
          <iframe title="Map of 3080 Buccaneer Road, Lake Worth, FL 33462" src="<?= htmlspecialchars($site['map_embed'], ENT_QUOTES, 'UTF-8') ?>" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        </div>
        <p style="margin-top:1.5rem;"><a class="btn btn-copper btn-sm" href="/project-enquiries">Discuss Your Project</a></p>
      </aside>

      <div class="form-panel reveal">
        <h2 style="margin-bottom:.35rem;">Send a Message</h2>
        <p class="form-hint" style="margin-bottom:1.5rem;">For project-specific discussions, you may also use the <a href="/project-enquiries">Project Enquiries</a> form.</p>
        <form id="contact-form" action="/api/contact" method="post" data-ajax="true" novalidate>
          <div class="form-grid">
            <div class="form-group">
              <label for="full_name">Name <span class="req">*</span></label>
              <input type="text" id="full_name" name="full_name" autocomplete="name" required maxlength="120">
              <div class="error-text" aria-live="polite"></div>
            </div>
            <div class="form-group">
              <label for="email">Email <span class="req">*</span></label>
              <input type="email" id="email" name="email" autocomplete="email" required maxlength="160">
              <div class="error-text" aria-live="polite"></div>
            </div>
            <div class="form-group full">
              <label for="subject">Subject <span class="req">*</span></label>
              <input type="text" id="subject" name="subject" required maxlength="160">
              <div class="error-text" aria-live="polite"></div>
            </div>
            <div class="form-group full">
              <label for="message">Message <span class="req">*</span></label>
              <textarea id="message" name="message" required maxlength="3000"></textarea>
              <div class="error-text" aria-live="polite"></div>
            </div>
            <div class="hp-field" aria-hidden="true">
              <label for="website_url">Website</label>
              <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
            </div>
            <div class="form-actions">
              <button class="btn btn-copper" type="submit">Send Message</button>
              <p class="form-hint">Messages are delivered to info@keanebuilderconsulting.com.</p>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
