<?php if($this->session->flashdata('warning') != ""): ?>
  <div class="tpc-alert tpc-alert-danger" role="alert">
    <div class="tpc-alert-body"><span><strong>Warning:</strong> <?php echo $this->session->flashdata('warning'); ?></span></div>
    <button type="button" class="tpc-alert-close" aria-label="Dismiss">&times;</button>
  </div>
<?php endif; ?>
<?php if($this->session->flashdata('error') != ""): ?>
  <div class="tpc-alert tpc-alert-danger" role="alert">
    <div class="tpc-alert-body"><span><strong>Error:</strong> <?php echo $this->session->flashdata('error'); ?></span></div>
    <button type="button" class="tpc-alert-close" aria-label="Dismiss">&times;</button>
  </div>
<?php endif; ?>
<?php if($this->session->flashdata('success') != ""): ?>
  <div class="tpc-alert tpc-alert-success" role="status">
    <div class="tpc-alert-body"><span><strong>Success:</strong> <?php echo $this->session->flashdata('success'); ?></span></div>
    <button type="button" class="tpc-alert-close" aria-label="Dismiss">&times;</button>
  </div>
<?php endif; ?>
<?php if($this->session->flashdata('info') != ""): ?>
  <div class="tpc-alert tpc-alert-success" role="status">
    <div class="tpc-alert-body"><span><strong>Info:</strong> <?php echo $this->session->flashdata('info'); ?></span></div>
    <button type="button" class="tpc-alert-close" aria-label="Dismiss">&times;</button>
  </div>
<?php endif; ?>
<?php echo validation_errors('<div class="tpc-alert tpc-alert-danger" role="alert"><div class="tpc-alert-body"><span><strong>Warning:</strong> ', '</span></div><button type="button" class="tpc-alert-close" aria-label="Dismiss">&times;</button></div>'); ?>