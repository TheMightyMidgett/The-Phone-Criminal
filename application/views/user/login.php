<div class="tpc-auth-header">
  <h1 class="tpc-auth-title">Welcome back</h1>
  <p class="tpc-auth-subtitle">Sign in to your ThePhoneCriminal portal to manage unlock orders.</p>
</div>
<?php $this->load->view('includes/messages'); ?>
<?php echo form_open('login', array('class' => 'tpc-form', 'role' => 'form', 'method' => 'post', 'id' => 'login-form')); ?>
  <div class="tpc-field">
    <label for="login-email" class="tpc-label">Email address</label>
    <input
      type="email"
      id="login-email"
      name="Email"
      value="<?php echo set_value('Email'); ?>"
      class="tpc-input"
      placeholder="you@ThePhoneCriminal.com"
      autocomplete="username"
      spellcheck="false"
      enterkeyhint="next"
      data-error="login-email-error"
      required
    >
    <div id="login-email-error" class="tpc-error-msg">
      <span role="img" aria-label="Error">⚠</span> Enter a valid email address.
    </div>
  </div>

  <div class="tpc-field">
    <div class="tpc-label-row">
      <label for="login-password" class="tpc-label">Password</label>
      <a href="<?php echo site_url('forgot_password'); ?>" class="tpc-label-link">Forgot password?</a>
    </div>
    <div class="tpc-input-wrap">
      <input
        type="password"
        id="login-password"
        name="Password"
        class="tpc-input has-toggle"
        placeholder="Enter your password"
        autocomplete="current-password"
        enterkeyhint="done"
        data-error="login-password-error"
        required
      >
      <button type="button" class="tpc-pw-toggle" data-toggle-password="login-password" aria-label="Show password" aria-pressed="false">
        <svg class="icon-eye" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
        <svg class="icon-eye-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display:none"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>
      </button>
    </div>
    <div id="login-password-error" class="tpc-error-msg">
      <span role="img" aria-label="Error">⚠</span> Enter your password to sign in.
    </div>
  </div>

  <button type="submit" id="login-submit" class="tpc-btn tpc-btn-primary tpc-btn-block">
    Sign in
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
  </button>
<?php echo form_close(); ?>