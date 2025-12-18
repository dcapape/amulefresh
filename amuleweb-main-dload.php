<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>aMule - Downloads and Uploads</title>
	<?php
		// Auto-refresh removido - ahora se usa JavaScript para actualizaciones dinámicas
	?>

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
			var popoverTooltipList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popoverTooltip"]'));
			popoverTooltipList.forEach(function (popoverEl) {
				var popover = new bootstrap.Popover(popoverEl, {
					container: 'body',
					html: true,
					content: function () {
						return popoverEl.nextElementSibling ? popoverEl.nextElementSibling.innerHTML : '';
					}
				});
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
			padding: 0.375rem 0.75rem;
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			white-space: normal;
			word-wrap: break-word;
			border: 1px solid;
		}

		.btn:hover {
			transform: translateY(-1px);
			box-shadow: 0 4px 12px rgba(0, 212, 170, 0.3);
		}

		.btn-group .btn {
			min-width: 80px;
		}

		.btn i {
			margin-bottom: 0.25rem;
		}

		.btn div {
			line-height: 1.2;
			text-align: center;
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
			cursor: pointer;
			transition: all 0.2s ease;
		}

		.table tbody tr:hover {
			background-color: rgba(0, 212, 170, 0.15);
			transform: translateX(2px);
		}

		.table tbody tr.selected {
			background-color: rgba(0, 212, 170, 0.25);
			border-left: 3px solid var(--accent-color);
		}

		.table tbody tr.selected:hover {
			background-color: rgba(0, 212, 170, 0.3);
		}

		/* Ocultar checkboxes visualmente pero mantenerlos funcionales */
		.table tbody tr.download-row input[type="checkbox"] {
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

		.table tbody tr.download-row {
			position: relative;
		}

		.table tbody tr.download-row td:first-child {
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

		.progress {
			height: 20px;
			background-color: var(--bg-primary);
			border-radius: 10px;
			overflow: hidden;
		}

		.progress-bar {
			border-radius: 10px;
		}

		.progress-bar-complex > img {
			border-radius: 0 0 4px 4px;
			height: 4px !important;
			width: 100%;
		}

		.texte {
			font-size: 0.875rem;
			overflow: hidden;
			white-space: nowrap;
			text-overflow: ellipsis;
			word-break: break-all;
			word-wrap: break-word;
		}

		.texte-full-name {
			max-width: 0;
			width: 45%;
		}

		.texte-full-name-upload {
			width: 55%;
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
	</style>


	<!--<link href="style.css" rel="stylesheet" type="text/css">-->

	<script language="JavaScript" type="text/JavaScript">
	var refreshInterval = null;
	var isRefreshing = false;
	var refreshDelay = 10000; // Refresco fijo cada 10 segundos

	function refreshTransferData() {
		var sort = new URLSearchParams(window.location.search).get('sort') || '';
		var filterStatus = document.querySelector('select[name="status"]') ? document.querySelector('select[name="status"]').value : '';
		var filterCategory = document.querySelector('select[name="category"]') ? document.querySelector('select[name="category"]').value : '';
		
		var params = new URLSearchParams();
		if (sort) params.append('sort', sort);
		if (filterStatus) params.append('status', filterStatus);
		if (filterCategory) params.append('category', filterCategory);
		
		fetch('dload_api.php' + (params.toString() ? '?' + params.toString() : ''))
			.then(response => {
				if (!response.ok) {
					throw new Error('Network response was not ok');
				}
				return response.text();
			})
			.then(html => {
				updateTransferTables(html);
			})
			.catch(error => {
				console.error('Error refreshing transfer data:', error);
			});
	}

	function updateTransferTables(html) {
		// Extraer contenido de downloads
		var downloadStart = html.indexOf('<!--DOWNLOAD_START-->');
		var downloadEnd = html.indexOf('<!--DOWNLOAD_END-->');
		if (downloadStart !== -1 && downloadEnd !== -1) {
			var downloadContent = html.substring(downloadStart + 21, downloadEnd);
			var downloadTbody = document.getElementById('download-tbody');
			if (downloadTbody) {
				downloadTbody.innerHTML = downloadContent;
				attachRowClickHandlers();
			}
		}
		
		// Extraer contenido de uploads
		var uploadStart = html.indexOf('<!--UPLOAD_START-->');
		var uploadEnd = html.indexOf('<!--UPLOAD_END-->');
		if (uploadStart !== -1 && uploadEnd !== -1) {
			var uploadContent = html.substring(uploadStart + 19, uploadEnd);
			var uploadTbody = document.getElementById('upload-tbody');
			if (uploadTbody) {
				uploadTbody.innerHTML = uploadContent;
			}
		}
		
		// Reinicializar popovers y tooltips
		var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
		var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
			return new bootstrap.Popover(popoverTriggerEl);
		});
		var popoverTooltipList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popoverTooltip"]'));
		popoverTooltipList.forEach(function (popoverEl) {
			var popover = new bootstrap.Popover(popoverEl, {
				container: 'body',
				html: true,
				content: function () {
					return popoverEl.nextElementSibling ? popoverEl.nextElementSibling.innerHTML : '';
				}
			});
		});
	}

	function attachRowClickHandlers() {
		var tableRows = document.querySelectorAll('tbody tr.download-row');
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
					    e.target.closest('[data-bs-toggle="popover"]') ||
					    e.target.closest('.progress')) {
						return;
					}
					checkbox.checked = !checkbox.checked;
					updateRowSelection(row, checkbox);
					updateSelectAllCheckbox();
				});
			}
		});
	}

	function formCommandSubmit(command)
	{
		if ( command == "cancel" ) {
			var boxchecked = document.querySelectorAll('input[type="checkbox"]:checked');
			var selectedFiles = Object.values(boxchecked).filter(selected => selected.name != 'selectAllFiles').length;
			if (selectedFiles == 0)
				return;
			var res = confirm("Delete selected " + (selectedFiles) + " files ?")
			if ( res == false ) {
				return;
			}
		}
		if ( command != "filter" ) {
			<?php
				if ($_SESSION["guest_login"] != 0) {
						echo 'alert("You logged in as guest - commands are disabled");';
						echo "return;";
				}
			?>
		}
		var frm=document.forms.mainform
		frm.command.value=command
		frm.submit()
	}
	function selectAll(check)
		{
			var checkboxes = document.querySelectorAll('input[type="checkbox"]');
			var rows = document.querySelectorAll('tbody tr.download-row');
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

		// Iniciar refresco automático al cargar la página
		document.addEventListener('DOMContentLoaded', function() {
			// Inicializar event listeners para las filas existentes
			attachRowClickHandlers();
			
			// Iniciar el refresco automático cada 10 segundos
			isRefreshing = true;
			refreshInterval = setInterval(function() {
				refreshTransferData();
			}, refreshDelay);
		});

		function updateRowSelection(row, checkbox) {
			if (checkbox.checked) {
				row.classList.add('selected');
			} else {
				row.classList.remove('selected');
			}
		}

		function updateSelectAllCheckbox() {
			var allCheckboxes = document.querySelectorAll('tbody tr.download-row input[type="checkbox"]');
			var checkedCheckboxes = document.querySelectorAll('tbody tr.download-row input[type="checkbox"]:checked');
			var selectAllCheckbox = document.querySelector('thead input[type="checkbox"][name="selectAllFiles"]');
			
			if (selectAllCheckbox && allCheckboxes.length > 0) {
				selectAllCheckbox.checked = (checkedCheckboxes.length === allCheckboxes.length);
			}
		}
	</script>
</head>

<body class="animate__animated animate__fadeIn" style="animation-duration: 1.5s">
	<!-- Navigation bar :: This part will be common in all the scripts -->
	<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
	    <div class="container">
	    	<a class="navbar-brand" href="#">
	    		<img src="logo-nav.png" class="logo-nav" alt="aMule Logo">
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
    <form action="amuleweb-main-dload.php" method="post" name="mainform">
    <input type="hidden" name="command">
    <div class="panel-tasks">
  		<div class="container panel-center">
    		<div class="d-flex flex-wrap justify-content-center align-items-center gap-2">
    			<div class="btn-group" role="group">
    				<a class="btn btn-outline-light" href="javascript:formCommandSubmit('pause');" title="Pause">
						<i class="bi bi-pause-fill"></i>
						<div style="font-size:9px"><br>Pause</div>
					</a>
    				<a class="btn btn-outline-light" href="javascript:formCommandSubmit('resume');" title="Resume">
						<i class="bi bi-play-fill"></i>
						<div style="font-size:9px"><br>Resume</div>
					</a>
    			</div>
    			<div class="btn-group" role="group">
    				<a class="btn btn-outline-light" href="javascript:formCommandSubmit('priodown');" title="Lower priority">
						<i class="bi bi-arrow-down"></i>
						<div style="font-size:9px"><br>Lower Priority</div>
					</a>
    				<a class="btn btn-outline-light" href="javascript:formCommandSubmit('cancel');" title="Remove">
						<i class="bi bi-x-circle"></i>
						<div style="font-size:9px"><br>Remove</div>
					</a>
    				<a class="btn btn-outline-light" href="javascript:formCommandSubmit('prioup');" title="Higher priority">
						<i class="bi bi-arrow-up"></i>
						<div style="font-size:9px"><br>High Priority</div>
					</a>
    			</div>
    			<!-- Inserting filtering php -->
    			<div class="btn-group" role="group">
     				<?php
    					$all_status = array("all", "Waiting", "Paused", "Downloading");
 						if ( $HTTP_GET_VARS["command"] == "filter") {
 							$_SESSION["filter_status"] = $HTTP_GET_VARS["status"];
 							$_SESSION["filter_cat"] = $HTTP_GET_VARS["category"];
 						}
        				if ( $_SESSION["filter_status"] == '') $_SESSION["filter_status"] = 'all';

        				if ( $_SESSION["filter_cat"] == '') $_SESSION["filter_cat"] = 'all';

        				echo '<select name="status" id="filter" class="form-select"> ';
        				foreach ($all_status as $s) {
        					echo (($s == $_SESSION["filter_status"]) ? '<option selected>' : '<option>'), $s, '</option>';
        				}
        				echo '</select>';

        				echo '<select name="category" id="category" class="form-select">';
						$cats = amule_get_categories();
						foreach($cats as $c) {
							echo (($c == $_SESSION["filter_cat"]) ? '<option selected>' : '<option>'), $c, '</option>';
						}
						echo '</select>';
    				?>
    				<a class="btn btn-primary" href="javascript:formCommandSubmit('filter');" title="Filter">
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

	<!-- BEGIN OF CENTRAL BODY -->
	<div class="container-fluid panel-tr">

		<!-- Table Download -->
		<div class="card">
		<div class="card-header text-center"><h4>DOWNLOAD</h4></div>
		<div class="card-body">
			<table class="table">
				<thead>
					<tr>
						<th style="width: 20px;"><input type="checkbox" name="selectAllFiles" onclick='selectAll(this);'></th>
						<th><a href="amuleweb-main-dload.php?sort=name">File name</a></th>
						<th><a href="amuleweb-main-dload.php?sort=size">Size</a></th>
						<th><a href="amuleweb-main-dload.php?sort=size_done">Completed</a></th>
						<th><a href="amuleweb-main-dload.php?sort=speed">Speed</a></th>
						<th><a href="amuleweb-main-dload.php?sort=progress">Progress</a></th>
						<th><a href="amuleweb-main-dload.php?sort=srccount">Sources</a></th>
						<th><a href="amuleweb-main-dload.php?sort=status">Status</a></th>
						<th><a href="amuleweb-main-dload.php?sort=prio">Priority</a></th>
					</tr>
				</thead>
				<tbody id="download-tbody">
				<?php
					function CastToXBytes($size, &$count) {
						$count += $size;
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

					function StatusClass($file) {
						if ( $file->status == 7 ) {
							return '<span class="badge bg-info" style="font-size:12px;">Paused</span>';
						} elseif ( $file->src_count_xfer > 0 ) {
							return '<span class="badge bg-success" style="font-size:12px;">Downloading</span>';
						} else {
							return '<span class="badge bg-warning text-dark" style="font-size:12px;">Waiting</span>';
						}
					}

					function StatusString($file) {
						if ( $file->status == 7 ) {
							return 'Paused';
						} elseif ( $file->src_count_xfer > 0 ) {
							return 'Downloading';
						} else {
							return 'Waiting';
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

					//
					// declare it here, before any function reffered it in "global"
					//
					$sort_order; $sort_reverse;

					function my_cmp($a, $b)	{
						global $sort_order, $sort_reverse;

						switch ( $sort_order) {
							case "size": $result = $a->size > $b->size; break;
							case "size_done": $result = $a->size_done > $b->size_done; break;
							case "progress": $result = (((float)$a->size_done)/((float)$a->size)) > (((float)$b->size_done)/((float)$b->size)); break;
							case "name": $result = $a->name > $b->name; break;
							case "speed": $result = $a->speed > $b->speed; break;
							case "scrcount": $result = $a->src_count > $b->src_count; break;
							case "status": $result = StatusClass($a) > StatusClass($b); break;
							case "prio": $result = $a->prio < $b->prio; break;
						}

						if ( $sort_reverse ) {
							$result = !$result;
						}
						//var_dump($sort_reverse);
						return $result;
					}

					function create_prg_bar($file) {

						$done = ((float)$file->size_done*100)/((float)$file->size);
						$status = StatusCode($file);

						switch (StatusCode($file)) {
							case -1: // waiting
								$status = 'class="progress-bar bg-warning"';
								break;
							case 0: // downloading
								$status = 'class="progress-bar bg-info"';
								break;
							case 1: // paused
								$status ='class="progress-bar bg-info"';
								break;
							default: // paused
								$status ='class="progress-bar bg-danger"';
								break;
						}
						echo '	<div class="progress" style="margin: 0px;"
						            data-bs-toggle="popover" data-bs-placement="bottom" data-bs-title="Segments"
								    data-bs-html="true" data-bs-trigger="hover" data-bs-content='. "'" . $file->progress . "'" . '>
								    <div '.$status.' role="progressbar" aria-valuenow="'.$done.'" aria-valuemin="0" aria-valuemax="100" style="width: '.$done.'%"></div>
								</div>';
					}
					function create_tooltip($name) {
						echo '	<div class="texte" style="margin: 0px;"
									data-bs-toggle="popoverTooltip" data-bs-placement="bottom"
									data-bs-html="true" data-bs-trigger="hover" >
									<b>&nbsp;'. $name .'</b>
								
								</div>
								<div class="popper-content hide">&nbsp;'. $name .'</div>';
					}
					// perform command before processing content
					if ( ($HTTP_GET_VARS["command"] != "") && ($_SESSION["guest_login"] == 0) ) {
						foreach ( $HTTP_GET_VARS as $name => $val) {
							// this is file checkboxes
							if ( (strlen($name) == 32) and ($val == "on") ) {
								//var_dump($name);
								amule_do_download_cmd($name, $HTTP_GET_VARS["command"]);
							}
						}
						// check "filter-by-status" settings
						if ( $HTTP_GET_VARS["command"] == "filter") {
							//var_dump($_SESSION);
							$_SESSION["filter_status"] = $HTTP_GET_VARS["status"];
							$_SESSION["filter_cat"] = $HTTP_GET_VARS["category"];
						}
					}
					if ( $_SESSION["filter_status"] == "") $_SESSION["filter_status"] = "all";
					if ( $_SESSION["filter_cat"] == "") $_SESSION["filter_cat"] = "all";
					$countSize = 0;
					$countCompleted = 0;
					$countSpeed = 0;
					$downloads = amule_load_vars("downloads");
					$fakevar=0;
					$sort_order = $HTTP_GET_VARS["sort"];

					if ( $sort_order == "" ) {
						$sort_order = $_SESSION["download_sort"];
					} else {
						if ( $_SESSION["download_sort_reverse"] == "" ) {
							$_SESSION["download_sort_reverse"] = 0;
						} else {
							if ( $HTTP_GET_VARS["sort"] != '') {
								$_SESSION["download_sort_reverse"] = !$_SESSION["download_sort_reverse"];
							}
						}
					}
					//var_dump($_SESSION);
					$sort_reverse = $_SESSION["download_sort_reverse"];
					if ( $sort_order != "" ) {
						$_SESSION["download_sort"] = $sort_order;
						usort(&$downloads, "my_cmp");
					}
					// Prepare categories index array
					$cats = amule_get_categories();
					foreach($cats as $i => $c) {
						$cat_idx[$c] = $i;
					}

					foreach ($downloads as $file) {
						$filter_status_result = ($_SESSION["filter_status"] == "all") or
							($_SESSION["filter_status"] == StatusString($file));

						$filter_cat_result = ($_SESSION["filter_cat"] == "all") or
							($cat_idx[ $_SESSION["filter_cat"] ] == $file->category);

						if ( $filter_status_result and $filter_cat_result) {
							print "<tr class='download-row'>";
								// Checkbox (oculto visualmente pero funcional)
								echo "<td class='texte' style='width: 20px; padding: 0.5rem;'>", '<div class="checkbox download-checkbox" style="margin: 0px;"><input type="checkbox" name="', $file->hash, '" >', "</div></td>";
								// Name
								echo "<td style='font-size:12px;color:#f5f5f5' class='texte texte-full-name'>", '<label>', create_tooltip($file->name) , "</label></td>";
								echo "<td style='font-size:12px;color:#f5f5f5' class='texte'>", CastToXBytes($file->size, $countSize), "</td>";
								// Size
								echo "<td style='font-size:12px;color:#f5f5f5' class='texte'>", CastToXBytes($file->size_done, $countCompleted), "&nbsp;(",
									((float)$file->size_done*100)/((float)$file->size), "%)</td>";
								// Speed
								echo "<td style='font-size:12px;color:#f5f5f5' class='texte'>", ($file->speed > 0) ? (CastToXBytes($file->speed, $countSpeed) . "/s") : "-", "</td>";
								// Progress
								echo "<td style='font-size:12px;'><div>", create_prg_bar($file),"</div><div class='progress-bar-complex'>", $file->progress, "</div></td>";
								//echo "<td style='font-size:12px;' class='texte'>", create_prg_bar($file), "</td>";
								// Sources
								echo "<td style='font-size:12px;color:#f5f5f5' class='texte'>";
								if ( $file->src_count_not_curr != 0 ) {
									echo $file->src_count - $file->src_count_not_curr, " / ";
								}
								echo $file->src_count, " ( ", $file->src_count_xfer, " ) ";
								if ( $file->src_count_a4af != 0 ) {
									echo "+ ", $file->src_count_a4af;
								}
								echo "</td style='font-size:12px;'>";
								// Status
								echo "<td style='font-size:12px;' class='texte'>", StatusClass($file), "</td>";
								// Priority
								echo "<td style='font-size:12px;color:#f5f5f5' class='texte'>", PrioString($file), "</td>";
							echo "</tr>";
							
						}
					}
					if (count($downloads) > 0 and $countSize > 0) {
						print "<tr>";
						echo "<td style='font-size:12px;color:#c9c9c9;padding-bottom:0;text-align: right;padding-right: 20px;'>Total</td>";
						echo "<td style='font-size:12px;color:#c9c9c9;padding-bottom:0;'>", CastToXBytes($countSize, $fakevar), "</td>";
						echo "<td style='font-size:12px;color:#c9c9c9;padding-bottom:0;'>", CastToXBytes($countCompleted, $fakevar), "&nbsp;(",
							($countSize > 0) ? ((float)$countCompleted*100)/((float)$countSize) : "0", "%)</td>";
						echo "<td style='font-size:12px;color:#c9c9c9;padding-bottom:0;'>", ($countSpeed > 0) ? (CastToXBytes($countSpeed, $fakevar) . "/s" ) : "", "</td>";
						echo "<td style='padding-bottom:0;'></td>";
						echo "<td style='padding-bottom:0;'></td>";
						echo "<td style='padding-bottom:0;'></td>";
						echo "<td style='padding-bottom:0;'></td>";
						echo "</tr>";
					}
					?>
				</tbody>
			</table>
		</div>
		</div>
		</form>

		<!-- Table Upload -->
		<div class="card" style="margin-bottom: 60px;">
		<div class="card-header text-center"><h4>UPLOAD</h4></div>
		<div class="card-body">
			<table class="table">
				<thead>
					<tr>
						<th style="color:#4db6ac">File Name</th>
						<th style="color:#4db6ac">Username</th>
						<th style="color:#4db6ac">Up</th>
						<th style="color:#4db6ac">Down</th>
						<th style="color:#4db6ac">Speed</th>
					</tr>
				</thead>
				<tbody id="upload-tbody">
				<?php
					function CastToXBytes($size, &$count) {
						$count += $size;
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
					function utf8_rawurldecode($raw_url_encoded){
						$enc = rawurldecode($raw_url_encoded);
						if(utf8_encode(utf8_decode($enc))==$enc){;
							return rawurldecode($raw_url_encoded);
						}else{
							return utf8_encode(rawurldecode($raw_url_encoded));
						}
					}
					function create_tooltip($name) {
						echo '	<div class="texte" style="margin: 0px;"
									data-bs-toggle="popoverTooltip" data-bs-placement="bottom"
									data-bs-html="true" data-bs-trigger="hover" >
									<b>&nbsp;'. $name .'</b>
								
								</div>
								<div class="popper-content hide">&nbsp;'. $name .'</div>';
					}
					$countUploadDimension = 0;
					$countDownloadDimension = 0;
					$countSpeed = 0;
					$uploads = amule_load_vars("uploads");
					$fakevar=0;

					foreach ($uploads as $file) {
						echo "<tr>";
						// Name
						echo "<td style='font-size:12px;color:#f5f5f5' class='texte texte-full-name'><b>", create_tooltip($file->name) , "</b></td>";
						// User name
						echo "<td style='font-size:12px;color:#f5f5f5' class='texte'>", $file->user_name, "</td>";
						// Upload dimension
						echo "<td style='font-size:12px;color:#f5f5f5' class='texte'>", CastToXBytes($file->xfer_up, $countUploadDimension), "</td>";
						// Download dimension
						echo "<td style='font-size:12px;color:#f5f5f5' class='texte'>", CastToXBytes($file->xfer_down, $countDownloadDimension), "</td>";
						// Speed
						echo "<td style='font-size:12px;color:#f5f5f5' class='texte'>", ($file->xfer_speed > 0) ? (CastToXBytes($file->xfer_speed, $countSpeed) . "/s") : "", "</td>";
					}
					if (count($uploads)>0) {
						echo "<tr>";
						echo "<td style='padding-bottom:0;'></td>";
						echo "<td style='font-size:12px;color:#c9c9c9;padding-bottom:0;text-align: right;padding-right: 20px;'>Total</td>";
						echo "<td style='font-size:12px;color:#c9c9c9;padding-bottom:0;'>", CastToXBytes($countUploadDimension, $fakevar), "</td>";
						echo "<td style='font-size:12px;color:#c9c9c9;padding-bottom:0;'>", CastToXBytes($countDownloadDimension, $fakevar), "</td>";
						echo "<td style='font-size:12px;color:#c9c9c9;padding-bottom:0;'>", CastToXBytes($countSpeed, $fakevar) . "/s", "</td>";
					}
				?>
      </table>


				</tbody>
			</table>
		</div>
		</div>

	</div>
	<div id="footer">
		<div class="container">
			<div class="row align-items-center" style="min-height: auto;">
				<div class="col-md-6">
					<form name="formlink" method="post" class="d-flex gap-2 align-items-center" action="amuleweb-main-dload.php" role="form" id="formed2link">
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
