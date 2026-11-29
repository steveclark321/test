<?php require_once __DIR__ . '/site-config.php'; ?>
  </main>
  <footer class="site-footer">
    <div class="footer-top">
      <div class="container footer-grid">
        <div class="footer-brand">
          <img src="/assets/logo/logo-white.svg" alt="KEANE BUILDER CONSULTING LLC" width="250" height="44">
          <p>Building and construction consulting based in Lake Worth, Florida. We help clients approach project decisions with clarity, structure, and professional perspective.</p>
          <p class="footer-note">KEANE BUILDER CONSULTING LLC provides consulting and advisory support. Licensed design, engineering, contracting, inspection, and construction management services are provided by appropriately credentialed professionals when a project requires them.</p>
        </div>
        <div>
          <h3>Quick Links</h3>
          <ul>
            <li><a href="/">Home</a></li>
            <li><a href="/about">About Us</a></li>
            <li><a href="/services">Services</a></li>
            <li><a href="/our-approach">Our Approach</a></li>
            <li><a href="/contact">Contact</a></li>
            <li><a href="/project-enquiries">Project Enquiries</a></li>
          </ul>
        </div>
        <div>
          <h3>Contact</h3>
          <ul class="footer-contact">
            <li>KEANE BUILDER CONSULTING LLC</li>
            <li><?= htmlspecialchars($site['address_line1'], ENT_QUOTES, 'UTF-8') ?></li>
            <li><?= htmlspecialchars($site['address_line2'], ENT_QUOTES, 'UTF-8') ?></li>
            <li>United States</li>
            <li><a href="<?= htmlspecialchars($site['email_href'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($site['email'], ENT_QUOTES, 'UTF-8') ?></a></li>
          </ul>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <div class="container footer-bottom-inner">
        <p>&copy; <?= date('Y') ?> KEANE BUILDER CONSULTING LLC. All Rights Reserved.</p>
        <p class="footer-legal"><a href="/privacy-policy">Privacy Policy</a> · <a href="/terms">Terms of Use</a></p>
      </div>
    </div>
  </footer>
  <div id="toast" class="toast" role="status" aria-live="polite" hidden></div>
  <script src="/assets/js/main.js" defer></script>
</body>
</html>
