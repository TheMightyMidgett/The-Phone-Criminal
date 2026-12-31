<?php if($this->session->flashdata('success')): ?>
  <div class="tpc-alert tpc-alert-success" role="status">
    <div class="tpc-alert-body">
      <svg class="tpc-alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
      <span><strong>Success:</strong> <?php echo $this->session->flashdata("success"); ?></span>
    </div>
    <button type="button" class="tpc-alert-close" aria-label="Dismiss message">&times;</button>
  </div>
<?php endif; ?>
<?php if($this->session->flashdata("fail")): ?>
  <div class="tpc-alert tpc-alert-danger" role="alert">
    <div class="tpc-alert-body">
      <svg class="tpc-alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg>
      <span><strong>Error:</strong> <?php echo $this->session->flashdata("fail"); ?></span>
    </div>
    <button type="button" class="tpc-alert-close" aria-label="Dismiss message">&times;</button>
  </div>
<?php endif; ?>
<?php echo validation_errors('<div class="tpc-alert tpc-alert-danger" role="alert"><div class="tpc-alert-body"><svg class="tpc-alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg><span><strong>Error:</strong> ', '</span></div><button type="button" class="tpc-alert-close" aria-label="Dismiss message">&times;</button></div>'); ?>