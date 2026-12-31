<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#0b0f17">
  <title>Supplier Portal — ThePhoneCriminal</title>
  <link rel="icon" type="image/svg+xml" href="<?php echo base_url(); ?>img/favicon.svg">
  <link rel="icon" type="image/x-icon" href="<?php echo base_url(); ?>img/favicon.ico">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo base_url(); ?>css/theme.css" type="text/css" media="screen">
</head>
<body class="tpc-auth-page">
  <div class="tpc-auth-shell">
    <aside class="tpc-auth-hero" aria-label="Supplier portal overview">
      <img src="<?php echo base_url(); ?>img/hero-device.jpg" alt="" class="tpc-auth-hero-media" width="960" height="1280" loading="eager">
      <div class="tpc-auth-hero-top">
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
        <a href="<?php echo site_url('login'); ?>" class="tpc-hero-admin-link">Member Portal</a>
      </div>
      <div class="tpc-auth-hero-copy">
        <div class="tpc-hero-eyebrow">Supplier Fulfillment</div>
        <h2 class="tpc-hero-title">Process assigned orders faster.</h2>
        <p class="tpc-hero-desc">Sign in to fulfill IMEI and file service requests assigned to your supplier account.</p>
      </div>
    </aside>

    <main class="tpc-auth-panel">
      <div class="tpc-auth-card" id="supplier-login-block">
        <div class="tpc-auth-header">
          <h1 class="tpc-auth-title">Supplier sign in</h1>
          <p class="tpc-auth-subtitle">Welcome back. Sign in to access your assigned fulfillment queue.</p>
        </div>
        <?php if($this->session->flashdata('notification')): ?>
          <div class="tpc-alert tpc-alert-danger" role="alert">
            <div class="tpc-alert-body"><span><?php echo $this->session->flashdata('notification'); ?></span></div>
          </div>
        <?php endif; ?>
        <?php echo form_open('supplier/session/login', array('class' => 'tpc-form')); ?>
          <input type="hidden" name="return_url" value="<?php echo $this->input->get('return_url'); ?>">
          <div class="tpc-field">
            <label for="supplier-email" class="tpc-label">Email address</label>
            <input type="email" name="Email" id="supplier-email" class="tpc-input" placeholder="supplier@ThePhoneCriminal.com" autocomplete="username" spellcheck="false" required>
          </div>
          <div class="tpc-field">
            <div class="tpc-label-row">
              <label for="supplier-password" class="tpc-label">Password</label>
              <button type="button" class="tpc-label-link" style="background:none;border:0;padding:0;cursor:pointer;" id="show-supplier-forgot">Forgot password?</button>
            </div>
            <div class="tpc-input-wrap">
              <input type="password" name="Password" id="supplier-password" class="tpc-input has-toggle" placeholder="Enter your password" autocomplete="current-password" required>
              <button type="button" class="tpc-pw-toggle" data-toggle-password="supplier-password" aria-label="Show password" aria-pressed="false">
                <svg class="icon-eye" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                <svg class="icon-eye-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display:none"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>
              </button>
            </div>
          </div>
          <button type="submit" class="tpc-btn tpc-btn-primary tpc-btn-block">Sign in</button>
        <?php echo form_close(); ?>
        <div class="tpc-auth-footer">
          <a href="<?php echo site_url('login'); ?>">&larr; Member login</a>
          <span>ThePhoneCriminal.com</span>
        </div>
      </div>

      <div class="tpc-auth-card" id="supplier-forgot-block" hidden>
        <div class="tpc-auth-header">
          <h1 class="tpc-auth-title">Recover supplier access</h1>
          <p class="tpc-auth-subtitle">Enter your email address to request a password reset link.</p>
        </div>
        <?php echo form_open('supplier/session/forgot_password', array('class' => 'tpc-form')); ?>
          <div class="tpc-field">
            <label for="supplier-forgot-email" class="tpc-label">Email address</label>
            <input type="email" id="supplier-forgot-email" name="Email" class="tpc-input" placeholder="supplier@ThePhoneCriminal.com" autocomplete="username" spellcheck="false" required>
          </div>
          <button type="submit" class="tpc-btn tpc-btn-primary tpc-btn-block">Send reset request</button>
        <?php echo form_close(); ?>
        <div class="tpc-auth-footer">
          <button type="button" class="tpc-link-btn" id="show-supplier-login">&larr; Back to sign in</button>
        </div>
      </div>
    </main>
  </div>

  <script src="<?php echo base_url(); ?>js/app-ui.js" defer></script>
  <script>
    (function() {
      var loginBlock = document.getElementById('supplier-login-block');
      var forgotBlock = document.getElementById('supplier-forgot-block');
      document.getElementById('show-supplier-forgot').addEventListener('click', function() { loginBlock.hidden = true; forgotBlock.hidden = false; });
      document.getElementById('show-supplier-login').addEventListener('click', function() { forgotBlock.hidden = true; loginBlock.hidden = false; });
    })();
  </script>
</body>
</html>
