<?php require_once __DIR__ . '/site-config.php'; ?>
  </main>
  <footer class="site-footer">
    <div class="footer-top">
      <div class="container footer-grid">
        <div class="footer-brand">
          <img src="/assets/logo/logo-white.png" alt="Keane Builder Consulting" width="120" height="120" class="footer-logo">
          <p>Construction, consulting, and HVAC support based in Lake Worth, Florida. We help clients move building projects forward with clarity and practical guidance.</p>
          <p class="footer-note">KEANE BUILDER CONSULTING LLC provides construction, consulting, and HVAC-related project support. Licensed contracting, engineering, architecture, inspection, or specialized HVAC installation/service work is handled by appropriately credentialed professionals when a project requires them.</p>
        </div>
        <div>
          <h3>Contact</h3>
          <ul class="footer-contact">
            <li>KEANE BUILDER CONSULTING LLC</li>
            <li>Scott Keane, Owner</li>
            <li><?= htmlspecialchars($site['city_state_long'], ENT_QUOTES, 'UTF-8') ?></li>
            <li><a href="<?= htmlspecialchars($site['phone_href'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($site['phone'], ENT_QUOTES, 'UTF-8') ?></a></li>
            <li><a href="<?= htmlspecialchars($site['email_href'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($site['email'], ENT_QUOTES, 'UTF-8') ?></a></li>
            <li><a href="/contact">Full contact details</a></li>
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
  <div id="cookie-banner" class="cookie-banner" role="dialog" aria-live="polite" aria-label="Cookie notice" hidden>
    <div class="cookie-banner-inner">
      <p>We use essential cookies to run this website and remember your preferences. See our <a href="/privacy-policy">Privacy Policy</a> for details.</p>
      <div class="cookie-banner-actions">
        <button type="button" class="btn btn-copper btn-sm" data-cookie-accept>Accept</button>
      </div>
    </div>
  </div>
  <script src="/assets/js/main.js" defer></script>
</body>
</html>
