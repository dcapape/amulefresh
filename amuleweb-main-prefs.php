<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>aMule - Preferences</title>

	<!-- Bootstrap 5 CSS -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
	<!-- Bootstrap Icons -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
	<!-- Animate.css -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
	<!-- Bootstrap 5 JS -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

	<script>
		document.addEventListener('DOMContentLoaded', function() {
			var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
			var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
				return new bootstrap.Tooltip(tooltipTriggerEl);
			});
			var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
			var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
				return new bootstrap.Popover(popoverTriggerEl);
			});
		});
	</script>

	<style>
		:root {
			--bg-primary: #1a1d29;
			--bg-secondary: #252836;
			--bg-navbar: #1e2028;
			--accent-color: #076351;
			--text-primary: #e4e6eb;
			--text-secondary: #b0b3b8;
			--accent-hover: #00b894;
		}

		body {
			padding-top: 56px;
			background-color: var(--bg-primary);
			color: var(--text-primary);
			font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
		}

		.navbar {
			background-color: var(--bg-navbar) !important;
			box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
		}

		.navbar-brand {
			color: var(--text-primary) !important;
			font-weight: 600;
			display: flex;
			align-items: center;
			gap: 0.5rem;
		}

		.navbar-brand:hover {
			color: var(--accent-color) !important;
		}

		.logo-nav {
			height: 40px;
			width: 40px;
		}

		.navbar-link {
			color: var(--text-secondary) !important;
			text-decoration: none;
			transition: all 0.3s ease;
		}

		.navbar-link:hover {
			color: var(--accent-color) !important;
		}

		.card {
			background-color: var(--bg-secondary);
			border: 0;
			border-radius: 12px;
			box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
			margin-bottom: 1.5rem;
		}

		.card-header {
			background-color: var(--accent-color);
			border: 0;
			border-radius: 12px 12px 0 0 !important;
			padding: 1rem;
		}

		.card-header h4 {
			color: #fff;
			margin: 0;
			font-weight: 600;
		}

		.card-body {
			padding: 1.5rem;
		}

		.panel-tasks {
			width: 95%;
			margin-left: auto;
			margin-right: auto;
			background-color: var(--bg-secondary);
			border-radius: 12px;
			padding: 1rem;
			box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
			margin-top: 24px;
		}

		.panel-center {
			text-align: center;
			margin: auto;
		}

		.form-control, .form-select {
			background-color: var(--bg-primary);
			border: 1px solid rgba(0, 212, 170, 0.3);
			color: var(--text-primary);
			border-radius: 8px;
			transition: all 0.3s ease;
			padding: 0.375rem 0.75rem;
			height: auto;
		}

		.form-control::placeholder {
			color: var(--text-secondary);
			opacity: 0.8;
		}

		.form-control:focus, .form-select:focus {
			background-color: var(--bg-primary);
			border-color: var(--accent-color);
			color: var(--text-primary);
			box-shadow: 0 0 0 0.2rem rgba(0, 212, 170, 0.25);
		}

		.form-control:focus::placeholder {
			color: var(--text-secondary);
			opacity: 0.5;
		}

		.btn {
			border-radius: 8px;
			transition: all 0.3s ease;
		}

		.btn-group .btn {
			min-width: 80px;
		}

		.btn:hover {
			transform: translateY(-1px);
			box-shadow: 0 4px 12px rgba(0, 212, 170, 0.3);
		}

		.btn-primary {
			background-color: var(--accent-color);
			border-color: var(--accent-color);
		}

		.btn-primary:hover {
			background-color: var(--accent-hover);
			border-color: var(--accent-hover);
		}

		.bi {
			color: var(--accent-color);
		}

		.btn:hover .bi {
			color: #fff;
		}

		.btn-primary .bi {
			color: #fff;
		}

		.btn-primary:hover .bi {
			color: #fff;
		}

		.table {
			color: var(--text-primary);
			background-color: var(--bg-secondary);
		}

		.table thead th {
			color: var(--accent-color);
			border-bottom: 2px solid var(--accent-color);
			background-color: var(--bg-secondary);
		}

		.table tbody {
			background-color: var(--bg-secondary);
		}

		.table tbody tr {
			border-bottom: 1px solid rgba(0, 212, 170, 0.1);
			background-color: var(--bg-secondary);
		}

		.table tbody tr:hover {
			background-color: rgba(0, 212, 170, 0.1);
		}

		.table td {
			background-color: var(--bg-secondary);
			color: var(--text-primary);
		}

		.table a {
			color: var(--accent-color);
			text-decoration: none;
		}

		.table a:hover {
			color: var(--accent-hover);
			text-decoration: underline;
		}

		.badge {
			padding: 0.35em 0.65em;
			font-weight: 500;
		}

		.badge-success {
			background-color: var(--accent-color);
		}

		.badge-warning {
			background-color: #f39c12;
		}

		.badge-info {
			background-color: #3498db;
		}

		.badge-default {
			background-color: #fff;
			color: var(--accent-color);
		}

		.panel-tr {
			width: 95%;
			margin-left: auto;
			margin-right: auto;
			margin-top: 1rem;
		}

		#footer {
			position: fixed;
			bottom: 0;
			width: 100%;
			height: auto;
			background-color: var(--bg-navbar);
			box-shadow: 0 -2px 8px rgba(0, 0, 0, 0.3);
			padding: 0.5rem 0;
			z-index: 1000;
		}

		#ed2link {
			margin-right: 5px;
			width: 120px;
		}

		#selectcat {
			border-radius: 8px;
			width: 100px;
		}

		#formed2link {
			margin: 5px;
		}

		a {
			color: var(--accent-color);
		}

		a:hover {
			color: var(--accent-hover);
		}

		h4 {
			color: var(--text-primary);
		}

		td {
			color: var(--text-primary);
		}

		th {
			color: var(--accent-color);
		}

		/* Preferences page specific styles */
		.prefs-section-title {
			font-size: 16px;
			width: 550px;
			background-color: var(--accent-color);
			color: #fff;
			padding: 0.5rem 1rem;
			margin: 1rem 0 0.5rem 0;
			border-radius: 8px;
			font-weight: 600;
		}

		.prefs-row {
			display: flex;
			align-items: center;
			margin-bottom: 0.5rem;
			gap: 0.5rem;
		}

		.prefs-label {
			display: flex;
			align-items: center;
			width: 450px;
			background-color: var(--bg-secondary);
			color: var(--text-primary);
			padding: 0.5rem 1rem;
			border: 1px solid rgba(0, 212, 170, 0.3);
			border-radius: 8px;
			cursor: pointer;
		}

		.prefs-label input[type="checkbox"] {
			margin-right: 0.75rem;
			width: 18px;
			height: 18px;
			cursor: pointer;
			accent-color: var(--accent-color);
		}

		.prefs-label input[type="checkbox"]:disabled {
			opacity: 0.5;
			cursor: not-allowed;
		}

		.prefs-input {
			width: 100px;
			background-color: var(--bg-primary);
			border: 1px solid rgba(0, 212, 170, 0.3);
			color: var(--text-primary);
			padding: 0.375rem 0.75rem;
			border-radius: 8px;
		}

		.prefs-input:focus {
			border-color: var(--accent-color);
			box-shadow: 0 0 0 0.2rem rgba(0, 212, 170, 0.25);
			outline: none;
		}

		.prefs-input:disabled {
			opacity: 0.5;
			cursor: not-allowed;
		}
	</style>


  <script language="JavaScript" type="text/JavaScript">
  function formCommandSubmit(command) {
    var frm=document.forms.mainform
    frm.command.value=command
    frm.submit()
  }

  var initvals = new Object;

  <?php
    // apply new options before proceeding

    if ( ($HTTP_GET_VARS["Submit"] == "Apply") && ($_SESSION["guest_login"] == 0) ) {
      $file_opts = array("check_free_space", "extract_metadata",
        "ich_en","aich_trust", "preview_prio","save_sources", "resume_same_cat",
        "min_free_space", "new_files_paused", "alloc_full", "alloc_full_chunks",
        "new_files_auto_dl_prio", "new_files_auto_ul_prio"
      );
      $conn_opts = array("max_line_up_cap","max_up_limit",
        "max_line_down_cap","max_down_limit", "slot_alloc",
        "tcp_port","udp_port","udp_dis","max_file_src","max_conn_total","autoconn_en","reconn_en");
      $webserver_opts = array("use_gzip", "autorefresh_time");

      $all_opts;
      foreach ($conn_opts as $i) {
        $curr_value = $HTTP_GET_VARS[$i];
        if ( $curr_value == "on") $curr_value = 1;
        if ( $curr_value == "") $curr_value = 0;

        $all_opts["connection"][$i] = $curr_value;
      }
      foreach ($file_opts as $i) {
        $curr_value = $HTTP_GET_VARS[$i];
        if ( $curr_value == "on") $curr_value = 1;
        if ( $curr_value == "") $curr_value = 0;

        $all_opts["files"][$i] = $curr_value;
      }
      foreach ($webserver_opts as $i) {
        $curr_value = $HTTP_GET_VARS[$i];
        if ( $curr_value == "on") $curr_value = 1;
        if ( $curr_value == "") $curr_value = 0;

        $all_opts["webserver"][$i] = $curr_value;
      }
      //var_dump($all_opts);
      amule_set_options($all_opts);
    }

    $opts = amule_get_options();

    $opt_groups = array("connection", "files", "webserver");

    foreach ($opt_groups as $group) {
      $curr_opts = $opts[$group];
      //var_dump($curr_opts);
      foreach ($curr_opts as $opt_name => $opt_val) {
        echo 'initvals["', $opt_name, '"] = "', $opt_val, '";';
      }
    }
  ?>

  function focusName(name) {
    document.getElementsByName(name)[0].focus();
  }


  function toggleStatus(object, target) {
    check = document.getElementsByName(object)[0];
    text = document.getElementsByName(target)[0];
    if (check.checked) {
      text.disabled = false;
    } else {
      text.disabled = true;
    }
  }

  function init_data() {
    var frm = document.forms.mainform;
    
    if (!frm) {
      console.error('Form mainform not found');
      return;
    }

    var str_param_names = new Array(
      "max_line_down_cap", "max_line_up_cap",
      "max_up_limit", "max_down_limit", "max_file_src",
      "slot_alloc", "max_conn_total",
      "tcp_port", "udp_port",
      "min_free_space",
      "autorefresh_time"
    );
    
    for(var i = 0; i < str_param_names.length; i++) {
      var field = frm[str_param_names[i]];
      if (field && initvals[str_param_names[i]] !== undefined) {
        // Temporarily enable field if disabled to ensure value is set
        var wasDisabled = field.disabled;
        if (wasDisabled) {
          field.disabled = false;
        }
        // Set value
        field.value = initvals[str_param_names[i]];
        // Restore disabled state if it was disabled
        if (wasDisabled) {
          field.disabled = true;
        }
      }
    }
    
    var check_param_names = new Array(
      "autoconn_en", "reconn_en", "udp_dis", "new_files_paused",
      "aich_trust", "alloc_full", "alloc_full_chunks",
      "check_free_space", "extract_metadata", "ich_en",
      "new_files_auto_dl_prio", "new_files_auto_ul_prio",
      "use_gzip"
    );
    
    for(var i = 0; i < check_param_names.length; i++) {
      var checkbox = frm[check_param_names[i]];
      if (checkbox && initvals[check_param_names[i]] !== undefined) {
        checkbox.checked = initvals[check_param_names[i]] == "1" ? true : false;
      }
    }
    
    // Handle min_free_space - set value first, then enable/disable
    if (frm["min_free_space"]) {
      if (initvals["min_free_space"] !== undefined) {
        frm["min_free_space"].value = initvals["min_free_space"];
      }
      if (initvals["check_free_space"] !== undefined) {
        frm["min_free_space"].disabled = initvals["check_free_space"] == "1" ? false : true;
      }
    }
  }

  // Wait for DOM to be fully loaded
  function runInitData() {
    // Small delay to ensure all form elements are fully rendered
    setTimeout(function() {
      init_data();
    }, 100);
  }
  
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function() {
      runInitData();
    });
  } else {
    // DOM is already loaded
    runInitData();
  }

  </script>

</head>

<body class="animate__animated animate__fadeIn" style="animation-duration: 1.5s">

	<!-- Navigation bar :: This part will be common in all the scripts -->
	<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
	    <div class="container">
	    	<a class="navbar-brand" href="#">
	    		<img src="logo-nav-brax.png" class="logo-nav" alt="aMule Logo">
	    		aMule
	    	</a>
	    	<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
	    		<span class="navbar-toggler-icon"></span>
	    	</button>
	    	<div class="collapse navbar-collapse" id="navbarNav">
	    		<div class="navbar-nav ms-auto">
					<div class="btn-group me-2" role="group">
						<!-- Downloads -->
						<a class="btn btn-outline-light navbar-link" title="Downloads and Uploads" href="amuleweb-main-dload.php">
							<i class="bi bi-arrow-left-right"></i>
							<div style="font-size:9px"><br>Transfer</div>
						</a>
						<!-- Shared -->
						<a class="btn btn-outline-light navbar-link" title="Sharing" href="amuleweb-main-shared.php">
							<i class="bi bi-share"></i>
							<div style="font-size:9px"><br>Shared</div>
						</a>
						<!-- Search -->
						<a class="btn btn-outline-light navbar-link" title="Search" href="amuleweb-main-search.php">
							<i class="bi bi-search"></i>
							<div style="font-size:9px"><br>Search</div>
						</a>
						<!-- Servers -->
						<a class="btn btn-outline-light navbar-link" title="Servers" href="amuleweb-main-servers.php">
							<i class="bi bi-server"></i>
							<div style="font-size:9px"><br>Server</div>
						</a>
						<!-- Kad -->
						<a class="btn btn-outline-light navbar-link" title="Kademlia" href="amuleweb-main-kad.php">
							<i class="bi bi-asterisk"></i>
							<div style="font-size:9px"><br>Kad</div>
						</a>
						<!-- Stats -->
						<a class="btn btn-outline-light navbar-link" title="Statistics" href="amuleweb-main-stats.php">
							<i class="bi bi-bar-chart"></i>
							<div style="font-size:9px"><br>Stats</div>
						</a>
					</div>
					<div class="btn-group" role="group">
						<!-- Configuration -->
						<a class="btn btn-outline-light navbar-link" title="Configurations" href="amuleweb-main-prefs.php">
							<i class="bi bi-gear"></i>
							<div style="font-size:9px"><br>Settings</div>
						</a>
						<!-- Log -->
						<a class="btn btn-outline-light navbar-link" title="Log" href="amuleweb-main-log.php">
							<i class="bi bi-flag"></i>
							<div style="font-size:9px"><br>Logs</div>
						</a>
						<!-- Exit -->
						<a class="btn btn-outline-light navbar-link" title="Exit" href="login.php">
							<i class="bi bi-power"></i>
							<div style="font-size:9px"><br>Exit</div>
						</a>
					</div>
		    	</div>
    		</div>
    	</div>
    </nav>
    <!-- Center body -->
    <form name="mainform" action="amuleweb-main-prefs.php" method="post">
           <!-- Commands -->
    <div class="panel panel-default panel-tasks">
      <div class="panel-body container panel-center">
        <div class="form-inline form-tasks">
            <?php
              if ($_SESSION["guest_login"] == 0) {
                echo '<input class="btn btn-warning" type="submit" name="Submit" value="Apply">';
              } else {
                echo '<input class="btn btn-warning" type="submit" name="Submit" value="Apply" disabled>';
                echo '<br><br><span class="label label-warning">You logged in as guest - commands are disabled</span>';
              }
            ?>
          </div>
        </div>
      </div>
  </div>

         <div class="container-fluid panel-tr" style="margin-bottom:60px;">
      <div class="card">
      <div class="card-header text-center"><h4>PREFERENCES</h4></div>
      <div class="card-body">

        <div style="width:600px; margin: auto; margin-top: 20px;">
          <div class="prefs-section-title">WEBSERVER</div>

          <div class="prefs-row">
            <label class="prefs-label" onclick="javascript:focusName('autorefresh_time')">
              <input type="checkbox" name="nothing" disabled>
              Page refresh interval
            </label>
            <input type="text" class="prefs-input" name="autorefresh_time">
          </div>
          <div class="prefs-row">
            <label class="prefs-label">
              <input type="checkbox" name="use_gzip">
              Use gzip compression
            </label>
            <input type="text" class="prefs-input" disabled="true" name="nothing">
          </div>

          <div class="prefs-section-title">BANDWIDTH LIMITS</div>

          <div class="prefs-row">
            <label class="prefs-label" onclick="javascript:focusName('max_down_limit')">
              <input type="checkbox" name="nothing" disabled>
              Max download rate
            </label>
            <input type="text" class="prefs-input" name="max_down_limit">
          </div>
          <div class="prefs-row">
            <label class="prefs-label" onclick="javascript:focusName('max_up_limit')">
              <input type="checkbox" name="nothing" disabled>
              Max Upload Rate
            </label>
            <input type="text" class="prefs-input" name="max_up_limit">
          </div>
          <div class="prefs-row">
            <label class="prefs-label" onclick="javascript:focusName('slot_alloc')">
              <input type="checkbox" name="nothing" disabled>
              Slot Allocation
            </label>
            <input type="text" class="prefs-input" name="slot_alloc">
          </div>

          <div class="prefs-section-title">CONNECTION SETTINGS</div>

          <div class="prefs-row">
            <label class="prefs-label" onclick="javascript:focusName('max_conn_total')">
              <input type="checkbox" name="nothing" disabled>
              Max total connections
            </label>
            <input type="text" class="prefs-input" name="max_conn_total">
          </div>
          <div class="prefs-row">
            <label class="prefs-label" onclick="javascript:focusName('max_file_src')">
              <input type="checkbox" name="nothing" disabled>
              Max sources per file
            </label>
            <input type="text" class="prefs-input" name="max_file_src">
          </div>
          <div class="prefs-row">
            <label class="prefs-label">
              <input type="checkbox" name="autoconn_en">
              Autoconnect at startup
            </label>
            <input type="text" class="prefs-input" disabled="true" name="nothing">
          </div>
          <div class="prefs-row">
            <label class="prefs-label">
              <input type="checkbox" name="reconn_en">
              Reconnect when connection lost
            </label>
            <input type="text" class="prefs-input" disabled="true" name="nothing">
          </div>

          <div class="prefs-section-title">CONNECTION SETTINGS</div>

          <div class="prefs-row">
            <label class="prefs-label" onclick="javascript:focusName('tcp_port')">
              <input type="checkbox" name="nothing" disabled>
              TCP Port
            </label>
            <input type="text" class="prefs-input" name="tcp_port">
          </div>
          <div class="prefs-row">
            <label class="prefs-label" onclick="javascript:focusName('udp_port')">
              <input type="checkbox" name="nothing" disabled>
              UDP Port
            </label>
            <input type="text" class="prefs-input" name="udp_port">
          </div>
          <div class="prefs-row">
            <label class="prefs-label">
              <input type="checkbox" name="udp_dis">
              Disable UDP connections
            </label>
            <input type="text" class="prefs-input" disabled="true" name="nothing">
          </div>

        <div class="prefs-section-title">LINE CAPACITY (STATISTICS)</div>

          <div class="prefs-row">
            <label class="prefs-label" onclick="javascript:focusName('max_line_down_cap')">
              <input type="checkbox" name="nothing" disabled>
              Max download rate
            </label>
            <input type="text" class="prefs-input" name="max_line_down_cap">
          </div>
          <div class="prefs-row">
            <label class="prefs-label" onclick="javascript:focusName('max_line_up_cap')">
              <input type="checkbox" name="nothing" disabled>
              Max upload rate
            </label>
            <input type="text" class="prefs-input" name="max_line_up_cap">
          </div>

          <div class="prefs-section-title">FILE SETTINGS</div>

          <div class="prefs-row">
            <label class="prefs-label" onclick="javascript:toggleStatus('check_free_space','min_free_space')">
              <input type="checkbox" name="check_free_space" onclick="javascript:toggleStatus('check_free_space','min_free_space')">
              Check free minimum space (MB)
            </label>
            <input type="text" class="prefs-input" name="min_free_space">
          </div>
          <div class="prefs-row">
            <label class="prefs-label">
              <input type="checkbox" name="new_files_auto_dl_prio">
              Added download with auto priority
            </label>
            <input type="text" class="prefs-input" disabled="true" name="nothing">
          </div>
          <div class="prefs-row">
            <label class="prefs-label">
              <input type="checkbox" name="new_files_auto_ul_prio">
              New shared files with auto priority
            </label>
            <input type="text" class="prefs-input" disabled="true" name="nothing">
          </div>
          <div class="prefs-row">
            <label class="prefs-label">
              <input type="checkbox" name="ich_en">
              I.C.H. active
            </label>
            <input type="text" class="prefs-input" disabled="true" name="nothing">
          </div>
          <div class="prefs-row">
            <label class="prefs-label">
              <input type="checkbox" name="aich_trust">
              AICH trusts every hash (not recommended)
            </label>
            <input type="text" class="prefs-input" disabled="true" name="nothing">
          </div>
          <div class="prefs-row">
            <label class="prefs-label">
              <input type="checkbox" name="alloc_full_chunks">
              Alloc full chunks for <code>.part</code> files
            </label>
            <input type="text" class="prefs-input" disabled="true" name="nothing">
          </div>
          <div class="prefs-row">
            <label class="prefs-label">
              <input type="checkbox" name="alloc_full">
              Alloc full disk space for <code>.part</code> files
            </label>
            <input type="text" class="prefs-input" disabled="true" name="nothing">
          </div>
          <div class="prefs-row">
            <label class="prefs-label">
              <input type="checkbox" name="new_files_paused">
              Add files to download in pause
            </label>
            <input type="text" class="prefs-input" disabled="true" name="nothing">
          </div>
          <div class="prefs-row">
            <label class="prefs-label">
              <input type="checkbox" name="extract_metadata">
              Extract MetaData tags
            </label>
            <input type="text" class="prefs-input" disabled="true" name="nothing">
          </div>

        </div>


      </div>
    </div>
    </form>

  <!-- Footer -->
	<div id="footer">
		<div class="container">
			<div class="row align-items-center" style="min-height: auto;">
				<div class="col-md-6">
					<form name="formlink" method="post" class="d-flex gap-2 align-items-center" action="amuleweb-main-prefs.php" role="form" id="formed2link">
    					<input class="form-control" name="ed2klink" type="text" id="ed2klink" placeholder="ed2k:// - Insert link" size="25" style="height: 32px;">
    					<select class="form-select" name="selectcat" id="selectcat" style="max-width: 150px; height: 32px;">

			        <?php
						$cats = amule_get_categories();

						if ( $HTTP_GET_VARS["Submit"] != "" ) {
							$link = $HTTP_GET_VARS["ed2klink"];
							$target_cat = $HTTP_GET_VARS["selectcat"];
							$target_cat_idx = 0;

							foreach($cats as $i => $c) {
								if ( $target_cat == $c) $target_cat_idx = $i;
							}

							if ( strlen($link) > 0 ) {
								$links = split("ed2k://", $link);
								foreach($links as $linkn) {
								    amule_do_ed2k_download_cmd("ed2k://" . $linkn, $target_cat_idx);
								}
							}
						}

						foreach($cats as $c) {
							echo  '<option>', $c, '</option>';
						}
					?>
    					</select>
    					<input class="btn btn-primary" type="submit" name="Submit" value="Download" onClick="amuleweb-main-dload.php" style="height: 32px; padding: 0.25rem 0.75rem;">
    				</form>
				</div>
				<div class="col-md-6">
					<div class="d-flex align-items-center gap-2 justify-content-end">
						<?php
					      	$stats = amule_get_stats();
					    	if ( $stats["id"] == 0 ) {
					    		$ed2k = "Not connected";
					    		$ed2k_status = "danger";
					    	} elseif ( $stats["id"] == 0xffffffff ) {
					    		$ed2k = "Connecting ...";
					    		$ed2k_status = "info";
					    	} else {
					    		$ed2k = "Connected " . (($stats["id"] < 16777216) ? "(low)" : "(high)") . " " . $stats["serv_name"] . " " . $stats["serv_addr"];
					    		$ed2k_status = (($stats["id"] < 16777216) ? "warning" : "success");
					    	}
					    	if ( $stats["kad_connected"] == 1 ) {
					    		$kad1 = "Connected";
								if ( $stats["kad_firewalled"] == 1 ) {
									$kad2 = "(FW)";
									$kad_status = "warning";
								} else {
									$kad2 = "(OK)";
									$kad_status = "success";
								}
					    	} else {
					    		$kad1 = "Disconnected";
					    		$kad2 = "";
					    		$kad_status = "danger";
					    	}

					    	echo '<span class="badge badge-default">ED2k:</span> ';
					    	echo '<span class="badge bg-', $ed2k_status, '">', $ed2k, '</span> ';
					    	echo '<span class="badge badge-default">KAD:</span> ';
					    	echo '<span class="badge bg-', $kad_status, '">', $kad1, ' ', $kad2, '</span>';
					    ?>
					</div>
				</div>
			</div>
		</div>
	</div>

</body>
</html>
