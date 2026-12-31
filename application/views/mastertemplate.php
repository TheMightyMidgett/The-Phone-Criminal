<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#0b0f17">
  <title>ThePhoneCriminal — <?php echo $Title; ?></title>
  <link rel="icon" type="image/svg+xml" href="<?php echo base_url(); ?>img/favicon.svg">
  <link rel="icon" type="image/x-icon" href="<?php echo base_url(); ?>img/favicon.ico">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo base_url(); ?>css/bootstrap.css" type="text/css" media="screen">
  <link rel="stylesheet" href="<?php echo base_url(); ?>css/demo_table.css" type="text/css" media="screen">
  <link href="//cdnjs.cloudflare.com/ajax/libs/select2/4.0.2/css/select2.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo base_url(); ?>css/theme.css" type="text/css" media="screen">

  <script src="//code.jquery.com/jquery-1.11.0.min.js"></script>
  <script src="//code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
</head>
<body class="tpc-app-page">
  <header class="tpc-topbar">
    <div class="tpc-container tpc-topbar-inner">
      <a href="<?php echo site_url('member/dashboard'); ?>" class="tpc-brand" aria-label="ThePhoneCriminal Dashboard">
        <svg class="tpc-brand-mark" viewBox="0 0 64 64" fill="none" aria-hidden="true">
          <rect width="64" height="64" rx="14" fill="#111827" stroke="rgba(245,158,11,0.45)" stroke-width="2"/>
          <rect x="18" y="11" width="28" height="42" rx="6" stroke="#F59E0B" stroke-width="3.5"/>
          <path d="M26 28V24a6 6 0 0 1 11.2-3" stroke="#F8FAFC" stroke-width="3.2" stroke-linecap="round"/>
          <circle cx="32" cy="34" r="3.2" fill="#F59E0B"/>
          <path d="M32 37.2V42.5" stroke="#F59E0B" stroke-width="3.2" stroke-linecap="round"/>
        </svg>
        <span class="tpc-brand-text">ThePhone<span class="tpc-brand-accent">Criminal</span></span>
      </a>

      <div class="tpc-topbar-actions">
        <span class="tpc-balance-pill" title="Available Credit Balance">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/></svg>
          <?php echo isset($credit[0]['credit']) ? $credit[0]['credit'] : '0'; ?> Credits
        </span>
        <a href="<?php echo site_url('member/dashboard/addfund'); ?>" class="tpc-btn tpc-btn-primary tpc-btn-sm">+ Add Funds</a>
        <a href="<?php echo site_url('logout'); ?>" class="tpc-btn tpc-btn-ghost-dark tpc-btn-sm">Logout</a>
      </div>
    </div>
  </header>

  <nav class="tpc-subnav" aria-label="Member navigation">
    <div class="tpc-container tpc-subnav-inner">
      <?php $uri = trim($this->uri->uri_string(), '/'); ?>
      <a href="<?php echo site_url('member/dashboard'); ?>" class="tpc-nav-link <?php echo ($uri === 'member/dashboard' ? 'is-active' : ''); ?>" <?php echo ($uri === 'member/dashboard' ? 'aria-current="page"' : ''); ?>>Overview</a>
      <a href="<?php echo site_url('member/imeirequest'); ?>" class="tpc-nav-link <?php echo ($uri === 'member/imeirequest' ? 'is-active' : ''); ?>" <?php echo ($uri === 'member/imeirequest' ? 'aria-current="page"' : ''); ?>>New IMEI Order</a>
      <a href="<?php echo site_url('member/fileservices'); ?>" class="tpc-nav-link <?php echo ($uri === 'member/fileservices' ? 'is-active' : ''); ?>" <?php echo ($uri === 'member/fileservices' ? 'aria-current="page"' : ''); ?>>File Services</a>
      <a href="<?php echo site_url('member/imeirequest/history'); ?>" class="tpc-nav-link <?php echo ($uri === 'member/imeirequest/history' ? 'is-active' : ''); ?>" <?php echo ($uri === 'member/imeirequest/history' ? 'aria-current="page"' : ''); ?>>IMEI History</a>
      <a href="<?php echo site_url('member/fileservices/history'); ?>" class="tpc-nav-link <?php echo ($uri === 'member/fileservices/history' ? 'is-active' : ''); ?>" <?php echo ($uri === 'member/fileservices/history' ? 'aria-current="page"' : ''); ?>>File History</a>
      <a href="<?php echo site_url('member/dashboard/profile'); ?>" class="tpc-nav-link <?php echo ($uri === 'member/dashboard/profile' ? 'is-active' : ''); ?>" <?php echo ($uri === 'member/dashboard/profile' ? 'aria-current="page"' : ''); ?>>Account</a>
    </div>
  </nav>

  <main class="tpc-main">
    <div class="tpc-container">
      <?php $this->load->view($template); ?>
    </div>
  </main>

  <footer class="tpc-app-footer">
    <div class="tpc-container tpc-app-footer-inner">
      <span>&copy; <?php echo date('Y'); ?> <strong>ThePhoneCriminal.com</strong> — GSM &amp; IMEI Unlock Portal</span>
      <span>Support: <a href="mailto:info@ThePhoneCriminal.com">info@ThePhoneCriminal.com</a></span>
    </div>
  </footer>

  <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/jquery.cookie.js"></script>
  <script type="text/javascript" src="<?php echo base_url(); ?>js/bootstrap.js"></script>
  <script type="text/javascript" src="<?php echo base_url(); ?>js/jquery.dataTables.js"></script>
  <script src="<?php echo base_url(); ?>js/jquery.knob.js"></script>
  <script src="<?php echo base_url(); ?>js/app-ui.js" defer></script>
  <script type="text/javascript">
    var asInitVals = new Array();
    $(document).ready(function() {
      ['#example2', '#example'].forEach(function(sel) {
        if ($(sel).length) {
          var oTable = $(sel).dataTable({
            "oLanguage": { "sSearch": "Search:" }
          });
          $("tfoot input").keyup(function() {
            oTable.fnFilter(this.value, $("tfoot input").index(this));
          });
          $("tfoot input").each(function(i) { asInitVals[i] = this.value; });
          $("tfoot input").focus(function() {
            if (this.className == "search_init") { this.className = ""; this.value = ""; }
          });
          $("tfoot input").blur(function() {
            if (this.value == "") { this.className = "search_init"; this.value = asInitVals[$("tfoot input").index(this)]; }
          });
        }
      });
    });
  </script>
</body>
</html>