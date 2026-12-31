<div class="tpc-auth-header">
  <h1 class="tpc-auth-title">Create your account</h1>
  <p class="tpc-auth-subtitle">Start submitting IMEI and file unlock orders in minutes.</p>
</div>
<?php $this->load->view('includes/messages'); ?>
<?php echo form_open('register', array('class' => 'tpc-form', 'role' => 'form', 'method' => 'post', 'id' => 'register-form')); ?>
  <div class="tpc-form-row">
    <div class="tpc-field">
      <label for="reg-first-name" class="tpc-label">First name</label>
      <input
        type="text"
        id="reg-first-name"
        name="FirstName"
        value="<?php echo set_value('FirstName'); ?>"
        class="tpc-input"
        placeholder="Alex"
        autocomplete="given-name"
        enterkeyhint="next"
        required
      >
    </div>
    <div class="tpc-field">
      <label for="reg-last-name" class="tpc-label">Last name</label>
      <input
        type="text"
        id="reg-last-name"
        name="LastName"
        value="<?php echo set_value('LastName'); ?>"
        class="tpc-input"
        placeholder="Morgan"
        autocomplete="family-name"
        enterkeyhint="next"
        required
      >
    </div>
  </div>

  <div class="tpc-field">
    <label for="reg-email" class="tpc-label">Email address</label>
    <input
      type="email"
      id="reg-email"
      name="Email"
      value="<?php echo set_value('Email'); ?>"
      class="tpc-input"
      placeholder="you@ThePhoneCriminal.com"
      autocomplete="username"
      spellcheck="false"
      enterkeyhint="next"
      data-error="reg-email-error"
      required
    >
    <div id="reg-email-error" class="tpc-error-msg">
      <span role="img" aria-label="Error">⚠</span> Enter a valid email address.
    </div>
  </div>

  <div class="tpc-field">
    <label for="reg-password" class="tpc-label">Password</label>
    <div class="tpc-input-wrap">
      <input
        type="password"
        id="reg-password"
        name="Password"
        class="tpc-input has-toggle"
        placeholder="Create a strong password"
        autocomplete="new-password"
        minlength="6"
        enterkeyhint="next"
        data-error="reg-password-error"
        required
      >
      <button type="button" class="tpc-pw-toggle" data-toggle-password="reg-password" aria-label="Show password" aria-pressed="false">
        <svg class="icon-eye" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
        <svg class="icon-eye-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display:none"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>
      </button>
    </div>
    <div id="reg-password-error" class="tpc-error-msg">
      <span role="img" aria-label="Error">⚠</span> Password must be at least 6 characters.
    </div>
  </div>

  <div class="tpc-field">
    <label for="reg-confirm" class="tpc-label">Confirm password</label>
    <div class="tpc-input-wrap">
      <input
        type="password"
        id="reg-confirm"
        name="CPassword"
        class="tpc-input has-toggle"
        placeholder="Re-enter your password"
        autocomplete="new-password"
        enterkeyhint="done"
        required
      >
      <button type="button" class="tpc-pw-toggle" data-toggle-password="reg-confirm" aria-label="Show password" aria-pressed="false">
        <svg class="icon-eye" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
        <svg class="icon-eye-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display:none"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>
      </button>
    </div>
  </div>

  <button type="submit" id="register-submit" class="tpc-btn tpc-btn-primary tpc-btn-block">
    Create account
  </button>
<?php echo form_close(); ?>
