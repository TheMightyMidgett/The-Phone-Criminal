<div class="tpc-page-header">
  <div>
    <h1 class="tpc-page-title">Welcome back, <?php echo htmlspecialchars($this->session->userdata('MemberFirstName')); ?></h1>
    <p class="tpc-page-subtitle">Monitor your IMEI requests, file unlocks, and available account credits.</p>
  </div>
  <div style="display:flex; gap:0.65rem; flex-wrap:wrap;">
    <a href="<?php echo site_url('member/imeirequest'); ?>" class="tpc-btn tpc-btn-primary tpc-btn-sm">New IMEI Request</a>
    <a href="<?php echo site_url('member/fileservices'); ?>" class="tpc-btn tpc-btn-ghost-light tpc-btn-sm">File Service Order</a>
  </div>
</div>

<section class="tpc-profile-banner" aria-label="Account summary">
  <img src="<?php echo base_url(); ?>img/avatar.jpg" alt="Profile avatar" class="tpc-avatar" width="64" height="64">
  <div>
    <div class="tpc-profile-name"><?php echo htmlspecialchars($this->session->userdata('MemberFirstName') . ' ' . $this->session->userdata('MemberLastName')); ?></div>
    <div class="tpc-profile-meta">
      <span><?php echo htmlspecialchars($this->session->userdata('MemberEmail')); ?></span>
      <?php if($this->session->userdata('MemberPhone') != ''): ?>
        <span><?php echo htmlspecialchars($this->session->userdata('MemberPhone')); ?></span>
      <?php endif; ?>
    </div>
  </div>
  <a href="<?php echo site_url('member/dashboard/profile'); ?>" class="tpc-btn tpc-btn-ghost-light tpc-btn-sm">Edit Profile</a>
</section>

<section class="tpc-kpi-grid" aria-label="Order statistics">
  <div class="tpc-kpi-card">
    <div>
      <span class="tpc-kpi-label">Available Credits</span>
      <span class="tpc-kpi-value"><?php echo isset($credit[0]['credit']) ? $credit[0]['credit'] : '0'; ?></span>
    </div>
    <a href="<?php echo site_url('member/dashboard/addfund'); ?>" class="tpc-btn tpc-btn-primary tpc-btn-sm">Top up</a>
  </div>
  <div class="tpc-kpi-card">
    <div>
      <span class="tpc-kpi-label">Approved</span>
      <span class="tpc-kpi-value"><?php echo intval($appraovedPercentage); ?>%</span>
    </div>
    <div class="tpc-ring" style="--pct: <?php echo intval($appraovedPercentage); ?>; --ring-color: #10b981;" data-pct="<?php echo intval($appraovedPercentage); ?>%" aria-hidden="true"></div>
  </div>
  <div class="tpc-kpi-card">
    <div>
      <span class="tpc-kpi-label">Pending</span>
      <span class="tpc-kpi-value"><?php echo intval($pendingPercentage); ?>%</span>
    </div>
    <div class="tpc-ring" style="--pct: <?php echo intval($pendingPercentage); ?>; --ring-color: #f59e0b;" data-pct="<?php echo intval($pendingPercentage); ?>%" aria-hidden="true"></div>
  </div>
  <div class="tpc-kpi-card">
    <div>
      <span class="tpc-kpi-label">Rejected</span>
      <span class="tpc-kpi-value"><?php echo intval($rejectPercentage); ?>%</span>
    </div>
    <div class="tpc-ring" style="--pct: <?php echo intval($rejectPercentage); ?>; --ring-color: #e11d48;" data-pct="<?php echo intval($rejectPercentage); ?>%" aria-hidden="true"></div>
  </div>
</section>

<section class="tpc-panel" aria-label="Order and credit history">
  <ul class="nav tpc-tabs" id="myTab" role="tablist">
    <li class="active"><a data-toggle="tab" href="#imeiorders">IMEI Orders</a></li>
    <li><a data-toggle="tab" href="#pendinginvoices">File Services</a></li>
    <li><a data-toggle="tab" href="#latestnews">Credit Ledger</a></li>
  </ul>
  <div class="tab-content tpc-panel-body" id="myTabContent">
    <div id="imeiorders" class="tab-pane fade active in">
      <table cellpadding="0" cellspacing="0" border="0" class="display" id="TableDeferLoading">
        <thead>
          <tr>
            <th width="5%">ID</th>
            <th width="16%">IMEI</th>
            <th width="28%">Method</th>
            <th width="20%">Code</th>
            <th width="14%">Note</th>
            <th width="7%">Status</th>
            <th width="10%">Date</th>
          </tr>
        </thead>
      </table>
    </div>
    <div id="pendinginvoices" class="tab-pane fade">
      <table cellpadding="0" cellspacing="0" border="0" class="display" id="TableDeferLoading1">
        <thead>
          <tr>
            <th width="5%">ID</th>
            <th width="16%">IMEI</th>
            <th width="28%">Method</th>
            <th width="20%">Code</th>
            <th width="14%">Note</th>
            <th width="7%">Status</th>
            <th width="10%">Date</th>
          </tr>
        </thead>
      </table>
    </div>
    <div id="latestnews" class="tab-pane fade">
      <table cellpadding="0" cellspacing="0" border="0" class="display" id="Credit">
        <thead>
          <tr>
            <th width="3%">ID</th>
            <th width="8%">Ref ID</th>
            <th width="10%">Amount</th>
            <th width="64%">Description</th>
            <th width="15%">Date</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</section>

<script>
$(document).ready(function() {
  var csrfBlock = function(aoData) {
    <?php if($this->config->item('csrf_protection') === TRUE){ ?>
      aoData.push({ name: '<?php echo $this->config->item('csrf_token_name'); ?>', value: $.cookie('<?php echo $this->config->item('csrf_cookie_name'); ?>') });
    <?php } ?>
  };

  $('#TableDeferLoading').dataTable({
    'bProcessing': true,
    'bServerSide': true,
    'bAutoWidth': false,
    'sPaginationType': 'full_numbers',
    'sAjaxSource': '<?php echo site_url('member/dashboard/listener'); ?>',
    'aLengthMenu': [25, 50, 100, 200, 500],
    'aaSorting': [[0, 'desc']],
    'iDisplayLength': 25,
    'aoColumns': [{ 'bSearchable': false, 'bVisible': true }, null, null, null, null, null, null],
    'fnServerData': function(sSource, aoData, fnCallback) {
      csrfBlock(aoData);
      $.ajax({ 'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback });
    }
  });

  $('#TableDeferLoading1').dataTable({
    'bProcessing': true,
    'bServerSide': true,
    'bAutoWidth': false,
    'sPaginationType': 'full_numbers',
    'sAjaxSource': '<?php echo site_url('member/dashboard/fileorder'); ?>',
    'aoColumnDefs': [{ "bSortable": false, "aTargets": [6] }],
    'aLengthMenu': [25, 50, 100, 200, 500],
    'aaSorting': [[0, 'desc']],
    'iDisplayLength': 25,
    'aoColumns': [{ 'bSearchable': false, 'bVisible': true }, null, null, null, null, null, null],
    'fnServerData': function(sSource, aoData, fnCallback) {
      csrfBlock(aoData);
      $.ajax({ 'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback });
    }
  });

  $('#Credit').dataTable({
    'bProcessing': true,
    'bServerSide': true,
    'bAutoWidth': false,
    'sPaginationType': 'full_numbers',
    'sAjaxSource': '<?php echo site_url('member/dashboard/credit'); ?>',
    'aLengthMenu': [25, 50, 100, 200, 500],
    'aaSorting': [[0, 'desc']],
    'iDisplayLength': 25,
    'aoColumns': [{ 'bSearchable': false, 'bVisible': false }, null, null, null, null],
    'fnServerData': function(sSource, aoData, fnCallback) {
      csrfBlock(aoData);
      $.ajax({ 'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback });
    }
  });
});
</script>