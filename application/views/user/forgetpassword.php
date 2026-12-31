<div class="tpc-auth-header">
  <h1 class="tpc-auth-title">Reset your password</h1>
  <p class="tpc-auth-subtitle">Enter the email tied to your account and we'll send recovery instructions.</p>
</div>
<?php $this->load->view('includes/messages'); ?>
<?php echo form_open('forgot_password', array('class' => 'tpc-form', 'role' => 'form', 'method' => 'post', 'id' => 'forgot-form')); ?>
  <div class="tpc-field">
    <label for="forgot-email" class="tpc-label">Email address</label>
    <input
      type="email"
      id="forgot-email"
      name="Email"
      value="<?php echo set_value('Email'); ?>"
      class="tpc-input"
      placeholder="you@ThePhoneCriminal.com"
      autocomplete="username"
      spellcheck="false"
      enterkeyhint="done"
      data-error="forgot-email-error"
      required
    >
    <div id="forgot-email-error" class="tpc-error-msg">
      <span role="img" aria-label="Error">⚠</span> Enter a valid email address.
    </div>
  </div>

  <button type="submit" id="forgot-submit" class="tpc-btn tpc-btn-primary tpc-btn-block">
    Send reset link
  </button>
<?php echo form_close(); ?>
