<?php require_once __DIR__ . '/site-config.php'; ?>
  </main>
  <footer class="site-footer">
    <div class="footer-top">
      <div class="container footer-grid">
        <div class="footer-brand">
          <img src="/assets/logo/logo-white.svg" alt="KEANE BUILDER CONSULTING LLC" width="240" height="42">
          <p>Professional building and construction consulting based in Lake Worth, Florida — focused on thoughtful planning, clear communication, and informed project discussions.</p>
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
