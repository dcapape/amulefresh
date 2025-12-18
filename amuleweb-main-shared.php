<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>aMule - Shared</title>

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
			background-color: #006b5a;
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

		.btn-primary .bi {
			color: #fff;
		}

		.btn-primary:hover .bi {
			color: #fff;
		}

		.bi {
			color: var(--accent-color);
		}

		.btn:hover .bi {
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
			cursor: pointer;
			transition: all 0.2s ease;
		}

		.table tbody tr:hover {
			background-color: rgba(0, 212, 170, 0.15);
			transform: translateX(2px);
		}

		.table tbody tr.shared-row.selected {
			background-color: rgba(0, 212, 170, 0.25);
			border-left: 3px solid var(--accent-color);
		}

		.table tbody tr.shared-row.selected:hover {
			background-color: rgba(0, 212, 170, 0.3);
		}

		/* Ocultar checkboxes visualmente pero mantenerlos funcionales */
		.table tbody tr.shared-row input[type="checkbox"] {
			position: absolute;
			opacity: 0;
			width: 1px;
			height: 1px;
			margin: 0;
			padding: 0;
			pointer-events: auto;
		}

		.table thead th input[type="checkbox"] {
			position: relative;
			opacity: 1;
			cursor: pointer;
			width: 18px;
			height: 18px;
			accent-color: var(--accent-color);
		}

		.table tbody tr.shared-row {
			position: relative;
		}

		.table tbody tr.shared-row td:first-child {
			position: relative;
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

		.popover {
			background-color: var(--accent-color);
			border: 0;
		}

		.popover-body {
			background-color: var(--accent-color);
			color: #fff;
			word-wrap: break-word;
			font-weight: 500;
		}

		.popover-header {
			background-color: var(--accent-hover);
			border-bottom: 1px solid rgba(255, 255, 255, 0.2);
			color: #fff;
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

		b {
			color: var(--text-primary);
		}

		b:hover {
			color: var(--accent-color);
		}

		th {
			color: var(--accent-color);
		}
	</style>

</head>

<script language="JavaScript" type="text/JavaScript">
function formCommandSubmit(command)
	{
		<?php
			if ($_SESSION["guest_login"] != 0) {
					echo 'alert("You logged in as guest - commands are disabled");';
					echo "return;";
			}
		?>
		var frm=document.forms.mainform
		frm.command.value=command
		frm.submit()
	}
	function selectAll(check)
		{
			var checkboxes = document.querySelectorAll('input[type="checkbox"]');
			var rows = document.querySelectorAll('tbody tr.shared-row');
			if (check.checked)
			{
				checkboxes.forEach(function(checkbox) {
					if (checkbox.name != 'selectAllFiles') {
						checkbox.checked = true;
					}
				});
				rows.forEach(function(row) {
					row.classList.add('selected');
				});
			}
			else
			{
				checkboxes.forEach(function(checkbox) {
					if (checkbox.name != 'selectAllFiles') {
						checkbox.checked = false;
					}
				});
				rows.forEach(function(row) {
					row.classList.remove('selected');
				});
			}
		}

		// Manejar clics en las filas de la tabla
		document.addEventListener('DOMContentLoaded', function() {
			var tableRows = document.querySelectorAll('tbody tr.shared-row');
			tableRows.forEach(function(row) {
				var checkbox = row.querySelector('input[type="checkbox"]');
				if (checkbox) {
					// Prevenir doble activación cuando se hace clic directamente en el checkbox
					checkbox.addEventListener('click', function(e) {
						e.stopPropagation();
						updateRowSelection(row, checkbox);
						updateSelectAllCheckbox();
					});

					// Manejar clic en la fila
					row.addEventListener('click', function(e) {
						// No activar si se hace clic en un enlace, botón, o dentro de un popover
						if (e.target.tagName === 'A' || e.target.tagName === 'BUTTON' || 
						    e.target.closest('a') || e.target.closest('button') || 
						    e.target.closest('[data-bs-toggle="popover"]')) {
							return;
						}
						checkbox.checked = !checkbox.checked;
						updateRowSelection(row, checkbox);
						updateSelectAllCheckbox();
					});
				}
			});
		});

		function updateRowSelection(row, checkbox) {
			if (checkbox.checked) {
				row.classList.add('selected');
			} else {
				row.classList.remove('selected');
			}
		}

		function updateSelectAllCheckbox() {
			var allCheckboxes = document.querySelectorAll('tbody tr.shared-row input[type="checkbox"]');
			var checkedCheckboxes = document.querySelectorAll('tbody tr.shared-row input[type="checkbox"]:checked');
			var selectAllCheckbox = document.querySelector('thead input[type="checkbox"][name="selectAllFiles"]');
			
			if (selectAllCheckbox && allCheckboxes.length > 0) {
				selectAllCheckbox.checked = (checkedCheckboxes.length === allCheckboxes.length);
			}
		}
</script>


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

    <!-- Commands -->
    <form name="mainform" action="amuleweb-main-shared.php" method="post">
    <div class="panel panel-tasks">
  		<div class="panel-body container panel-center">
    		<div class="form-inline form-tasks" action="amuleweb-main-shared.php" method="post" name="mainform">
    		<input type="hidden" name="command">
    		<div class="btn-group">
    			<a class="btn btn-outline-light" href="javascript:formCommandSubmit('priodown');" title="Lower priority">
						<i class="bi bi-arrow-down"></i>
						<div style="font-size:9px"><br>Lower Priority</div>
					</a>
    			<a class="btn btn-outline-light" href="javascript:formCommandSubmit('reload');" title="Refresh">
						<i class="bi bi-arrow-clockwise"></i>
						<div style="font-size:9px"><br>Refresh</div>
					</a>
    			<a class="btn btn-outline-light" href="javascript:formCommandSubmit('prioup');" title="Higher priority">
						<i class="bi bi-arrow-up"></i>
						<div style="font-size:9px"><br>High Priority</div>
					</a>
    		</div>
    		<!-- Inserting filtering php -->
    		<div class="btn-group">
     			<select name="select" id="filter" class="form-control btn-group">
     				<option selected>All</option>
     				<option>Low</option>
     				<option>Normal</option>
     				<option>High</option>
     				<option>Release</option>
     			</select>
    			<a class="btn btn-primary" href="javascript:formCommandSubmit('setprio');" title="Filter">
						<i class="bi bi-funnel"></i>
						<div style="font-size:9px"><br>Filter</div>
					</a>
    			<?php
    				if ($_SESSION["guest_login"] != 0) {
					    echo '<span class="badge bg-warning text-dark ms-2">You logged in as guest - commands are disabled</span>';
					}
				?>
			</div>
  		</div>
  		</div>
	</div>


	<!-- Center table -->
	<div class="container-fluid panel-tr">

		<!-- Table Download -->
		<div class="card" style="margin-bottom: 60px;">
		<div class="card-header text-center"><h4>SHARED FILES</h4></div>
		<div class="card-body">
			<table class="table">
				<thead>
					<tr>
						<th style="width: 20px;"><input type="checkbox" name="selectAllFiles" onclick='selectAll(this);'></th>
						<th><a href="amuleweb-main-shared.php?sort=name">File name</a></th>
						<th><a href="amuleweb-main-shared.php?sort=xfer">Transferred</a> <a href="amuleweb-main-shared.php?sort=xfer_all">(Total)</a></th>
						<th><a href="amuleweb-main-shared.php?sort=req">Requested</a> <a href="amuleweb-main-shared.php?sort=req_all">(Total)</a></th>
						<th><a href="amuleweb-main-shared.php?sort=acc">Accepted Rqst</a> <a href="amuleweb-main-shared.php?sort=acc_all">(Total)</a></th>
						<th><a href="amuleweb-main-shared.php?sort=size">Size</a></th>
						<th><a href="amuleweb-main-shared.php?sort=prio">Priority</a></th>
					</tr>
				</thead>
				<tbody>

				<?php
					function CastToXBytes($size) {
						if ( $size < 1024 ) {
							$result = $size . " b";
						} elseif ( $size < 1048576 ) {
							$result = ($size / 1024.0) . " kb";
						} elseif ( $size < 1073741824 ) {
							$result = ($size / 1048576.0) . " mb";
						} else {
							$result = ($size / 1073741824.0) . " gb";
						}
						return $result;
					}

					function StatusString($file) {
						if ( $file->status == 7 ) {
							return '<span class="label label-info" style="font-size:12px; padding-top:3.6px;">Paused</span>';
						} elseif ( $file->src_count_xfer > 0 ) {
							return '<span class="label label-success" style="font-size:12px;">Downloading</span>';
						} else {
							return '<span class="label label-warning" style="font-size:12px;">Waiting</span>';
						}
					}

					function StatusCode($file) {
						if ( $file->status == 7 ) {
							return 1; // Paused
						} elseif ( $file->src_count_xfer > 0 ) {
							return 0; // downloading
						} else {
							return -1; // waiting
						}
					}

					function PrioString($file) {
						$prionames = array(0 => "Low", 1 => "Normal", 2 => "High",
							3 => "Very high", 4 => "Very low", 5=> "Auto", 6 => "Release");
						$result = $prionames[$file->prio];
						if ( $file->prio_auto == 1) {
							$result = $result . "&nbsp(auto)";
						}
						return $result;
					}

					function PrioStringSorter($file) {
						$prionames = array(0 => "Low", 1 => "Normal", 2 => "High",
							3 => "High", 4 => "Low", 5=> "Normal", 6 => "Release");
						$result = $prionames[$file->prio];
						return $result;
					}

					$sort_order;$sort_reverse;

					function my_cmp($a, $b)	{
						global $sort_order, $sort_reverse;

						switch ( $sort_order) {
							case "size": $result = $a->size > $b->size; break;
							case "name": $result = $a->name > $b->name; break;
							case "xfer": $result = $a->xfer > $b->xfer; break;
							case "xfer_all": $result = $a->xfer_all > $b->xfer_all; break;
							case "acc": $result = $a->accept > $b->accept; break;
							case "acc_all": $result = $a->accept_all > $b->accept_all; break;
							case "req": $result = $a->req > $b->req; break;
							case "req_all": $result = $a->req_all > $b->req_all; break;
							case "prio": $result = PrioSort($a) < PrioSort($b); break;
						}

						if ( $sort_reverse ) {
							$result = !$result;
						}
						//var_dump($sort_reverse);
						return $result;
					}

					//
					// perform command before processing content
					//
					//var_dump($HTTP_GET_VARS);
					if (($HTTP_GET_VARS["command"] != "") && ($_SESSION["guest_login"] == 0)) {
						//amule_do_download_cmd($HTTP_GET_VARS["command"]);
						foreach ( $HTTP_GET_VARS as $name => $val) {
							// this is file checkboxes
							if ( (strlen($name) == 32) and ($val == "on") ) {
								//var_dump($name);var_dump($val);
								amule_do_shared_cmd($name, $HTTP_GET_VARS["command"]);
							}
						}
						if ($HTTP_GET_VARS["command"] == "reload") {
							amule_do_reload_shared_cmd();
						}
					}
					$shared = amule_load_vars("shared");

					$sort_order = $HTTP_GET_VARS["sort"];

					if ( $sort_order == "" ) {
						$sort_order = $_SESSION["shared_sort"];
					} else {
						if ( $_SESSION["sort_reverse"] == "" ) {
							$_SESSION["sort_reverse"] = 0;
						} else {
							$_SESSION["sort_reverse"] = !$_SESSION["sort_reverse"];
						}
					}
					//var_dump($_SESSION);
					$sort_reverse = $_SESSION["sort_reverse"];
					if ( $sort_order != "" ) {
						$_SESSION["shared_sort"] = $sort_order;
						usort(&$shared, "my_cmp");
					}

					if ($HTTP_GET_VARS["select"] == "All" || $HTTP_GET_VARS["select"] == "") {
						foreach ($shared as $file) {

							echo '<tr class="shared-row">';
							echo '<td style="font-size:12px; width: 20px; padding: 0.5rem;">', '<div class="checkbox download-checkbox" style="margin: 0px;"><input type="checkbox" name="', $file->hash, '" >', "</div></td>";
							echo '<td style="font-size:12px;">', '<div style="margin: 0px;"><label><b>', $file->name, "</b></label></div></td>";
							echo '<td style="font-size:12px;">', CastToXBytes($file->xfer), " (", CastToXBytes($file->xfer_all),")</td>";
							echo '<td style="font-size:12px;">', $file->req, " (", $file->req_all, ")</td>";
							echo '<td style="font-size:12px;">', $file->accept, " (", $file->accept_all, ")</td>";
							echo '<td style="font-size:12px;">', CastToXBytes($file->size), "</td>";
							echo '<td style="font-size:12px;">', PrioString($file), "</td>";;
							echo '</tr>';
						}
					} else {
						foreach ($shared as $file) {
							if ($HTTP_GET_VARS["select"] == PrioStringSorter($file)) {
								echo '<tr class="shared-row">';
								echo '<td style="font-size:12px; width: 20px; padding: 0.5rem;">', '<div class="checkbox download-checkbox" style="margin: 0px;"><input type="checkbox" name="', $file->hash, '" >', "</div></td>";
								echo '<td style="font-size:12px;">', '<div style="margin: 0px;"><label><b>', $file->name, "</b></label></div></td>";
								echo '<td style="font-size:12px;">', CastToXBytes($file->xfer), " (", CastToXBytes($file->xfer_all),")</td>";
								echo '<td style="font-size:12px;">', $file->req, " (", $file->req_all, ")</td>";
								echo '<td style="font-size:12px;">', $file->accept, " (", $file->accept_all, ")</td>";
								echo '<td style="font-size:12px;">', CastToXBytes($file->size), "</td>";
								echo '<td style="font-size:12px;">', PrioString($file), "</td>";;
								echo '</tr>';
							}
						}
					}
				?>

				</tbody>
			</table>
		</div>
		</div>
		</form>

		<!-- Footer -->
	<div id="footer">
		<div class="container">
			<div class="row align-items-center" style="min-height: auto;">
				<div class="col-md-6">
					<form name="formlink" method="post" class="d-flex gap-2 align-items-center" action="amuleweb-main-shared.php" role="form" id="formed2link">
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
