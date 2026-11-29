<?php
$page_title = 'Project Enquiries | Construction Consulting Lake Worth FL';
$page_description = 'Submit a project enquiry to KEANE BUILDER CONSULTING LLC for construction consulting in Lake Worth, FL. Share your building project details to start a conversation.';
$page_keywords = 'construction consulting Lake Worth FL, project enquiry, building consulting Florida, construction project advisory';
$current_page = 'enquiries';
$canonical_path = '/project-enquiries';
$og_image_path = '/assets/images/development.jpg';
$og_image_alt = 'Submit a construction consulting project enquiry';
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="hero-media"><img src="/assets/images/development.jpg" alt="Building development project for consulting enquiry" width="1200" height="800" fetchpriority="high"></div>
  <div class="hero-overlay" aria-hidden="true"></div>
  <div class="page-hero-content">
    <p class="eyebrow" style="color:var(--copper-light);">Enquiries</p>
    <h1>Discuss Your Project</h1>
    <p>Share a few details about your building project or consulting needs. Required fields are marked.</p>
  </div>
</section>

<section class="section section-muted">
  <div class="container" style="max-width:920px;">
    <div class="form-panel reveal">
      <h2 style="margin-bottom:.35rem;">Project Enquiry Form</h2>
      <p class="form-hint" style="margin-bottom:1.5rem;">Submissions are delivered to info@keanebuilderconsulting.com. Accurate details help us respond more effectively.</p>
      <form id="enquiry-form" action="/api/enquiry" method="post" data-ajax="true" novalidate>
        <div class="form-grid">
          <div class="form-group">
            <label for="full_name">Full Name <span class="req">*</span></label>
            <input type="text" id="full_name" name="full_name" autocomplete="name" required maxlength="120">
            <div class="error-text" aria-live="polite"></div>
          </div>
          <div class="form-group">
            <label for="company_name">Company Name</label>
            <input type="text" id="company_name" name="company_name" autocomplete="organization" maxlength="160">
            <div class="error-text" aria-live="polite"></div>
          </div>
          <div class="form-group">
            <label for="email">Email Address <span class="req">*</span></label>
            <input type="email" id="email" name="email" autocomplete="email" required maxlength="160">
            <div class="error-text" aria-live="polite"></div>
          </div>
          <div class="form-group">
            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" autocomplete="tel" maxlength="40">
            <div class="error-text" aria-live="polite"></div>
          </div>
          <div class="form-group">
            <label for="project_location">Project Location <span class="req">*</span></label>
            <input type="text" id="project_location" name="project_location" required maxlength="200" placeholder="City, State">
            <div class="error-text" aria-live="polite"></div>
          </div>
          <div class="form-group">
            <label for="project_type">Type of Project <span class="req">*</span></label>
            <select id="project_type" name="project_type" required>
              <option value="">Select project type</option>
              <option>Building Project</option>
              <option>Building Consulting</option>
              <option>Construction Consulting</option>
              <option>Project Planning</option>
              <option>Development</option>
              <option>General Consulting</option>
              <option>Other</option>
            </select>
            <div class="error-text" aria-live="polite"></div>
          </div>
          <div class="form-group full">
            <label for="project_description">Project Description <span class="req">*</span></label>
            <textarea id="project_description" name="project_description" required maxlength="3000" placeholder="Briefly describe your project, goals, and questions."></textarea>
            <div class="error-text" aria-live="polite"></div>
          </div>
          <div class="form-group full">
            <label for="preferred_contact">Preferred Contact Method <span class="req">*</span></label>
            <select id="preferred_contact" name="preferred_contact" required>
              <option value="">Select preference</option>
              <option>Email</option>
              <option>Phone</option>
              <option>Either</option>
            </select>
            <div class="error-text" aria-live="polite"></div>
          </div>
          <div class="hp-field" aria-hidden="true">
            <label for="website_url">Website</label>
            <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
          </div>
          <div class="form-actions">
            <button class="btn btn-copper" type="submit">Submit Project Enquiry</button>
            <p class="form-hint">By submitting, you agree to be contacted about this enquiry.</p>
          </div>
        </div>
      </form>
    </div>
  </div>
</section>

<section class="section-sm">
  <div class="container" style="text-align:center;">
    <p>Prefer to call or email? Reach us at <a href="tel:+17282311659">(728) 231-1659</a> or <a href="mailto:info@keanebuilderconsulting.com">info@keanebuilderconsulting.com</a>.</p>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
