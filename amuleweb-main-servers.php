<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>aMule Server List</title>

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

		.panel-center {
			text-align: center;
			margin: auto;
		}

		.bi-green {
			color: var(--accent-color);
		}

		.bi-red {
			color: #ef5350;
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
	</style>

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

    	<!-- Center table -->
	<div class="container-fluid panel-tr">

		<!-- Table Download -->
		<div class="card" style="margin-bottom: 60px;">
		<div class="card-header text-center"><h4>SERVERS</h4></div>
		<div class="card-body">
			<table class="table">
				<thead>
					<tr>
						<th style="width:55px;"></th>
						<th><a href="amuleweb-main-servers.php?sort=name">Server name</a></th>
						<th><a href="amuleweb-main-servers.php?sort=desc">Description</a></th>
						<th style="color:#4db6ac">Address</th>
						<th><a href="amuleweb-main-servers.php?sort=users">Users</a></th>
						<th><a href="amuleweb-main-servers.php?sort=files">Files</a></th>
					</tr>
				</thead>
				<tbody>

					<?php

						$sort_order;$sort_reverse;

						function my_cmp($a, $b) {
							global $sort_order, $sort_reverse;
							switch ( $sort_order) {
								case "name": $result = $a->name > $b->name; break;
								case "desc": $result = $a->desc > $b->desc; break;
								case "users": $result = $a->users > $b->users; break;
								case "files":$result = $a->files > $b->files; break;
							}

							if ( $sort_reverse ) {
								$result = !$result;
							}
							return $result;
						}

						$servers = amule_load_vars("servers");

						$sort_order = $HTTP_GET_VARS["sort"];

						if ( ($HTTP_GET_VARS["cmd"] != "") and ($HTTP_GET_VARS["ip"] != "") and ($HTTP_GET_VARS["port"] != "")) {
							if ($_SESSION["guest_login"] == 0) {
								amule_do_server_cmd($HTTP_GET_VARS["ip"], $HTTP_GET_VARS["port"], $HTTP_GET_VARS["cmd"]);
							}
						}

						if ( $sort_order == "" ) {
							$sort_order = $_SESSION["servers_sort"];
						} else {
							if ( $_SESSION["sort_reverse"] == "" ) {
								$_SESSION["sort_reverse"] = 0;
							} else {
								$_SESSION["sort_reverse"] = !$_SESSION["sort_reverse"];
							}
						}

						$sort_reverse = $_SESSION["sort_reverse"];
						if ( $sort_order != "" ) {
							$_SESSION["servers_sort"] = $sort_order;
							usort(&$servers, "my_cmp");
						}
						foreach ($servers as $srv) {
							echo "<tr>";

							if ($_SESSION["guest_login"] != 0) {
								echo "<td class='texte' align='center'></td>";
							} else {
								echo 	'<td  style="width:55px;">',
											'<a href="amuleweb-main-servers.php?cmd=connect&ip=', $srv->ip, '&port=', $srv->port, '">
												<i class="bi bi-plus-circle bi-green"></i>
											</a>',
											'<a href="amuleweb-main-servers.php?cmd=remove&ip=', $srv->ip, '&port=', $srv->port, '">
												<i class="bi bi-dash-circle bi-red"></i>
											</a>',
									'</td>';
							}

							echo '<td style="font-size:12px;"><b style="color:#cfd8dc;">', $srv->name, '</b></td>';
							echo '<td  style="font-size:12px;">', $srv->desc, '</td>';
							echo '<td  style="font-size:12px;color:#cfd8dc;">', $srv->addr, '</td>';
							echo '<td  style="font-size:12px;color:#cfd8dc;">', $srv->users, '</td>';
							echo '<td  style="font-size:12px;color:#cfd8dc;">', $srv->files, '</td> ';
						}
					?>

				</tbody>
			</table>
		</div>
		</div>

		<!-- Footer -->
		<div id="footer">
		<div class="container">
			<div class="row align-items-center" style="min-height: auto;">
				<div class="col-md-6">
					<form name="formlink" method="post" class="d-flex gap-2 align-items-center" action="amuleweb-main-servers.php" role="form" id="formed2link">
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
