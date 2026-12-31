<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="ThePhoneCriminal — Fast, automated IMEI unlocking, carrier checks, and GSM file services for mobile technicians and resellers.">
  <meta name="theme-color" content="#0b0f17">
  <title>ThePhoneCriminal — <?php echo $title; ?></title>
  <link rel="icon" type="image/svg+xml" href="<?php echo base_url(); ?>img/favicon.svg">
  <link rel="icon" type="image/x-icon" href="<?php echo base_url(); ?>img/favicon.ico">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo base_url(); ?>css/theme.css" type="text/css" media="screen">
</head>
<body class="tpc-auth-page">
  <div class="tpc-auth-shell">
    <!-- Editorial Visual Hero Column -->
    <aside class="tpc-auth-hero" aria-label="Platform overview">
      <img
        src="<?php echo base_url(); ?>img/hero-device.jpg"
        alt=""
        class="tpc-auth-hero-media"
        width="960"
        height="1280"
        loading="eager"
      >
      <div class="tpc-auth-hero-top">
        <a href="<?php echo site_url(); ?>" class="tpc-brand" aria-label="ThePhoneCriminal Home">
          <svg class="tpc-brand-mark" viewBox="0 0 64 64" fill="none" aria-hidden="true">
            <rect width="64" height="64" rx="14" fill="#111827" stroke="rgba(245,158,11,0.45)" stroke-width="2"/>
            <rect x="18" y="11" width="28" height="42" rx="6" stroke="#F59E0B" stroke-width="3.5"/>
            <path d="M26 28V24a6 6 0 0 1 11.2-3" stroke="#F8FAFC" stroke-width="3.2" stroke-linecap="round"/>
            <circle cx="32" cy="34" r="3.2" fill="#F59E0B"/>
            <path d="M32 37.2V42.5" stroke="#F59E0B" stroke-width="3.2" stroke-linecap="round"/>
          </svg>
          <span class="tpc-brand-text">ThePhone<span class="tpc-brand-accent">Criminal</span></span>
        </a>
        <a href="<?php echo site_url('admin'); ?>" class="tpc-hero-admin-link">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          Admin Console
        </a>
      </div>

      <div class="tpc-auth-hero-copy">
        <div class="tpc-hero-eyebrow">Precision GSM &amp; IMEI Infrastructure</div>
        <h2 class="tpc-hero-title">Unlock every device without friction.</h2>
        <p class="tpc-hero-desc">
          Submit IMEI and file unlock requests, track real-time order statuses, and manage reseller credits from one fast, dependable portal.
        </p>
        <div class="tpc-hero-stats">
          <div class="tpc-hero-stat">
            <strong>24/7</strong>
            <span>Automated API dispatch</span>
          </div>
          <div class="tpc-hero-stat">
            <strong>IMEI &amp; File</strong>
            <span>Unified order tracking</span>
          </div>
          <div class="tpc-hero-stat">
            <strong>Live Credits</strong>
            <span>Instant group pricing</span>
          </div>
        </div>
      </div>
    </aside>

    <!-- Primary Auth Form Column -->
    <main class="tpc-auth-panel">
      <div class="tpc-auth-card">
        <div class="tpc-auth-mobile-brand">
          <a href="<?php echo site_url(); ?>" class="tpc-brand">
            <svg class="tpc-brand-mark" viewBox="0 0 64 64" fill="none" aria-hidden="true">
              <rect width="64" height="64" rx="14" fill="#111827" stroke="rgba(245,158,11,0.45)" stroke-width="2"/>
              <rect x="18" y="11" width="28" height="42" rx="6" stroke="#F59E0B" stroke-width="3.5"/>
              <path d="M26 28V24a6 6 0 0 1 11.2-3" stroke="#F8FAFC" stroke-width="3.2" stroke-linecap="round"/>
              <circle cx="32" cy="34" r="3.2" fill="#F59E0B"/>
              <path d="M32 37.2V42.5" stroke="#F59E0B" stroke-width="3.2" stroke-linecap="round"/>
            </svg>
            <span class="tpc-brand-text">ThePhone<span class="tpc-brand-accent">Criminal</span></span>
          </a>
        </div>

        <?php $this->load->view($master_template); ?>

        <div class="tpc-auth-footer">
          <div class="tpc-auth-links">
            <?php if($this->uri->segment(1) == "login"): ?>
              <a href="<?php echo site_url('register'); ?>">Create account</a>
              <a href="<?php echo site_url('forgot_password'); ?>">Reset password</a>
            <?php else: ?>
              <a href="<?php echo site_url('login'); ?>">Back to sign in</a>
              <?php if($this->uri->segment(1) != "register"): ?>
                <a href="<?php echo site_url('register'); ?>">Create account</a>
              <?php endif; ?>
            <?php endif; ?>
          </div>
          <button type="button" class="tpc-link-btn" command="show-modal" commandfor="contact-dialog">
            Contact support
          </button>
        </div>

        <p class="tpc-auth-domain">&copy; <?php echo date('Y'); ?> ThePhoneCriminal.com</p>
      </div>
    </main>
  </div>

  <!-- Native Accessible Contact Dialog -->
  <dialog id="contact-dialog" class="tpc-dialog" closedby="any" aria-labelledby="contact-dialog-title">
    <div class="tpc-dialog-header">
      <h1 id="contact-dialog-title" class="tpc-dialog-title">Contact Support</h1>
      <button type="button" class="tpc-dialog-close" command="close" commandfor="contact-dialog" aria-label="Close contact dialog">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
      </button>
    </div>
    <div class="tpc-dialog-body">
      <div class="tpc-contact-item">
        <div class="tpc-contact-icon" aria-hidden="true">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </div>
        <div>
          <span class="tpc-contact-label">Platform</span>
          <span class="tpc-contact-value">ThePhoneCriminal</span>
        </div>
      </div>
      <div class="tpc-contact-item">
        <div class="tpc-contact-icon" aria-hidden="true">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
        </div>
        <div>
          <span class="tpc-contact-label">Email Support</span>
          <a href="mailto:info@ThePhoneCriminal.com" class="tpc-contact-value">info@ThePhoneCriminal.com</a>
        </div>
      </div>
      <div class="tpc-contact-item">
        <div class="tpc-contact-icon" aria-hidden="true">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
        </div>
        <div>
          <span class="tpc-contact-label">Website</span>
          <span class="tpc-contact-value">ThePhoneCriminal.com</span>
        </div>
      </div>
    </div>
    <div class="tpc-dialog-footer">
      <form method="dialog">
        <button type="submit" class="tpc-btn tpc-btn-ghost-dark tpc-btn-sm" autofocus>Close</button>
      </form>
    </div>
  </dialog>

  <script src="<?php echo base_url(); ?>js/app-ui.js" defer></script>
</body>
</html>
