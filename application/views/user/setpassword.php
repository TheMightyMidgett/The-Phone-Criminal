<div class="tpc-auth-header">
  <h1 class="tpc-auth-title">Set a new password</h1>
  <p class="tpc-auth-subtitle">Choose a secure password to finish recovering your account.</p>
</div>
<?php if($this->session->flashdata("notice")): ?>
  <div class="tpc-alert tpc-alert-danger" role="alert">
    <div class="tpc-alert-body">
      <span><?php echo $this->session->flashdata("notice"); ?></span>
    </div>
  </div>
<?php endif; ?>
<?php echo form_open('User/UserLogin', array('class' => 'tpc-form', 'role' => 'form', 'method' => 'post', 'id' => 'set-password-form')); ?>
  <div class="tpc-field">
    <label for="set-password" class="tpc-label">New password</label>
    <div class="tpc-input-wrap">
      <input type="password" id="set-password" name="Password" class="tpc-input has-toggle" placeholder="Enter new password" autocomplete="new-password" minlength="6" required>
      <button type="button" class="tpc-pw-toggle" data-toggle-password="set-password" aria-label="Show password" aria-pressed="false">
        <svg class="icon-eye" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
        <svg class="icon-eye-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display:none"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>
      </button>
    </div>
  </div>
  <div class="tpc-field">
    <label for="set-password-confirm" class="tpc-label">Confirm password</label>
    <div class="tpc-input-wrap">
      <input type="password" id="set-password-confirm" name="CPassword" class="tpc-input has-toggle" placeholder="Confirm new password" autocomplete="new-password" required>
      <button type="button" class="tpc-pw-toggle" data-toggle-password="set-password-confirm" aria-label="Show password" aria-pressed="false">
        <svg class="icon-eye" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
        <svg class="icon-eye-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display:none"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>
      </button>
    </div>
  </div>
  <button type="submit" class="tpc-btn tpc-btn-primary tpc-btn-block">Save new password</button>
<?php echo form_close(); ?>
