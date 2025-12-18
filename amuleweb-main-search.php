<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>aMule - Search</title>
	<a href="#" id="scroll" style="display: none;"><span></span></a>

	<?php
		if ( $_SESSION["auto_refresh"] > 0 ) {
			echo "<script>
				setInterval(() => {
				 if (document.querySelectorAll('[action=\"amuleweb-main-search.php\"] input:checked').length > 0) {
				   return;
				 }
				 location.reload();
				}, 1000 * " . $_SESSION["auto_refresh"] . ");
				</script>";
		}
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

			// Cargar resultados iniciales si existen
			var sort = new URLSearchParams(window.location.search).get('sort') || '';
			if (sort) {
				refreshSearchResults();
			}
			
			// Aplicar event listeners a las filas iniciales
			attachRowClickHandlers();
			
			// Permitir búsqueda con Enter en el campo de texto
			var searchInput = document.querySelector('input[name="searchval"]');
			if (searchInput) {
				searchInput.addEventListener('keydown', function(e) {
					if (e.key === 'Enter' || e.keyCode === 13) {
						e.preventDefault();
						performSearch();
					}
				});
			}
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

		.btn-primary, .btn-info {
			background-color: var(--accent-color);
			border-color: var(--accent-color);
		}

		.btn-primary:hover, .btn-info:hover {
			background-color: var(--accent-hover);
			border-color: var(--accent-hover);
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
			border-collapse: separate;
			border-spacing: 0;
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

		.table tbody tr.search-row {
			cursor: pointer;
			transition: all 0.2s ease;
			position: relative;
		}

		.table tbody tr.search-row:hover {
			background-color: rgba(0, 212, 170, 0.15);
			transform: translateX(2px);
		}

		.table tbody tr.search-row.selected {
			background-color: rgba(0, 212, 170, 0.25);
		}

		.table tbody tr.search-row.selected td:first-child {
			border-left: 3px solid var(--accent-color) !important;
		}

		.table tbody tr.search-row.selected:hover {
			background-color: rgba(0, 212, 170, 0.3);
		}

		/* Ocultar checkboxes visualmente pero mantenerlos funcionales */
		.table tbody tr.search-row input[type="checkbox"] {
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

		.table tbody tr.search-row td:first-child {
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
			left: 0;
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

		#scroll {
			position: fixed;
			right: 10px;
			bottom: 50px;
			cursor: pointer;
			width: 50px;
			height: 50px;
			background-color: var(--accent-color);
			text-indent: -9999px;
			display: none;
			border-radius: 60px;
			z-index: 1000;
			transition: all 0.3s ease;
		}

		#scroll span {
			position: absolute;
			top: 50%;
			left: 50%;
			margin-left: -8px;
			margin-top: -12px;
			height: 0;
			width: 0;
			border: 8px solid transparent;
			border-bottom-color: #ffffff;
		}

		#scroll:hover {
			background-color: var(--accent-hover);
			transform: translateY(-2px);
			box-shadow: 0 4px 12px rgba(0, 212, 170, 0.4);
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
	</style>
	<script language="JavaScript" type="text/JavaScript">
	var searchInterval = null;
	var isSearching = false;
	var currentRefreshDelay = 5000; // Empezar con 5 segundos
	var refreshDelays = [5000, 10000, 20000, 40000, 60000, 120000]; // 5s, 10s, 20s, 40s, 60s, 120s
	var currentDelayIndex = 0;

	function performSearch() {
		<?php
			if ($_SESSION["guest_login"] != 0) {
				echo 'alert("You logged in as guest - commands are disabled");';
				echo "return;";
			}
		?>
		
		var form = document.forms.mainform;
		
		// Construir los parámetros como query string
		var params = new URLSearchParams();
		params.append('command', 'search');
		params.append('searchval', form.searchval.value || '');
		params.append('searchtype', form.searchtype.value || 'Global');
		params.append('avail', form.avail.value || '');
		params.append('minsize', form.minsize.value || '');
		params.append('minsizeu', form.minsizeu.value || 'MByte');
		params.append('maxsize', form.maxsize.value || '');
		params.append('maxsizeu', form.maxsizeu.value || 'MByte');

		// Enviar como GET con los parámetros en la URL
		fetch('search_api.php?' + params.toString(), {
			method: 'GET'
		})
		.then(response => {
			if (!response.ok) {
				throw new Error('Network response was not ok');
			}
			return response.text();
		})
		.then(html => {
			updateSearchResultsHTML(html);
			isSearching = true;
			
			// Reiniciar el sistema de refresco progresivo
			currentDelayIndex = 0;
			currentRefreshDelay = refreshDelays[0];
			
			// Limpiar intervalo anterior si existe
			if (searchInterval) {
				clearInterval(searchInterval);
			}
			
			// Iniciar actualización automática con refresco progresivo
			scheduleNextRefresh();
		})
		.catch(error => {
			console.error('Error performing search:', error);
			alert('Error al realizar la búsqueda. Por favor, inténtalo de nuevo.');
		});
	}

	function scheduleNextRefresh() {
		if (!isSearching) return;
		
		// Limpiar intervalo anterior
		if (searchInterval) {
			clearInterval(searchInterval);
		}
		
		// Programar el siguiente refresco con el delay actual
		searchInterval = setTimeout(function() {
			refreshSearchResults();
		}, currentRefreshDelay);
	}

	function refreshSearchResults() {
		var sort = new URLSearchParams(window.location.search).get('sort') || '';
		fetch('search_api.php?sort=' + sort)
			.then(response => {
				if (!response.ok) {
					throw new Error('Network response was not ok');
				}
				return response.text();
			})
			.then(html => {
				updateSearchResultsHTML(html);
				
				// Incrementar el delay progresivamente
				if (currentDelayIndex < refreshDelays.length - 1) {
					currentDelayIndex++;
					currentRefreshDelay = refreshDelays[currentDelayIndex];
				}
				
				// Programar el siguiente refresco con el nuevo delay
				scheduleNextRefresh();
			})
			.catch(error => {
				console.error('Error refreshing search results:', error);
				// Intentar de nuevo con el mismo delay
				scheduleNextRefresh();
			});
	}

	function updateSearchResultsHTML(html) {
		var tbody = document.getElementById('search-results-tbody');
		if (!tbody) return;

		tbody.innerHTML = html;

		// Re-aplicar event listeners para checkboxes
		attachRowClickHandlers();
	}

	function attachRowClickHandlers() {
		var rows = document.querySelectorAll('tbody tr.search-row:not([data-handlers-attached])');
		rows.forEach(function(row) {
			var checkbox = row.querySelector('input[type="checkbox"]');
			if (checkbox) {
				// Marcar que ya tiene handlers
				row.setAttribute('data-handlers-attached', 'true');
				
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
	}

	function updateRowSelection(row, checkbox) {
		if (checkbox.checked) {
			row.classList.add('selected');
		} else {
			row.classList.remove('selected');
		}
	}

	function updateSelectAllCheckbox() {
		var allCheckboxes = document.querySelectorAll('tbody tr.search-row input[type="checkbox"]');
		var checkedCheckboxes = document.querySelectorAll('tbody tr.search-row input[type="checkbox"]:checked');
		var selectAllCheckbox = document.querySelector('thead input[type="checkbox"][name="selectAllFiles"]');
		
		if (selectAllCheckbox && allCheckboxes.length > 0) {
			selectAllCheckbox.checked = (checkedCheckboxes.length === allCheckboxes.length);
		}
	}

	function formCommandSubmit(command)
		{
			<?php
				if ($_SESSION["guest_login"] != 0) {
						echo 'alert("You logged in as guest - commands are disabled");';
						echo "return;";
				}
			?>
			if ( command == "download" ) {
				var boxchecked = document.querySelectorAll('input[type="checkbox"]:checked');
				var selectedFiles = Object.values(boxchecked).filter(selected => selected.name != 'selectAllFiles').length;
				if (selectedFiles == 0)
					return;
				var res = confirm("Download selected " + (selectedFiles) + " files ?")
				if ( res == false ) {
					return;
				}
			}
			var frm=document.forms.mainform
			frm.command.value=command
			frm.submit()
		}
	function selectAll(check)
		{
			var checkboxes = document.querySelectorAll('input[type="checkbox"]');
			var rows = document.querySelectorAll('tbody tr.search-row');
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
	</script>

</head>

<body class="animate__animated animate__fadeIn" style="animation-duration: 1.5s">

	<script>
		document.addEventListener('DOMContentLoaded', function() {
			window.addEventListener('scroll', function() {
				if (window.scrollY > 100) {
					document.getElementById('scroll').style.display = 'block';
				} else {
					document.getElementById('scroll').style.display = 'none';
				}
			});
			document.getElementById('scroll').addEventListener('click', function() {
				window.scrollTo({ top: 0, behavior: 'smooth' });
			});
		});
	</script>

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
    <form action="amuleweb-main-search.php" method="post" name="mainform" onsubmit="event.preventDefault(); performSearch(); return false;">
    <input type="hidden" name="command">
    <div class="panel-tasks">
  		<div class="container panel-center">
    		<div class="d-flex flex-wrap justify-content-center align-items-center gap-2 mb-3">
    			<button class="btn btn-primary" type="button" id="refresh-btn" onclick="refreshSearchResults();" title="Refresh to see the results">
    				<i class="bi bi-arrow-clockwise" style="color:white"></i>
    			</button>
    			<input type="text" placeholder="Text query..." name="searchval" class="form-control" style="max-width: 400px;">
    			<select class="form-select" name="searchtype" style="max-width: 150px;">
    				<option>Local</option>
    				<option selected>Global</option>
    				<option>Kad</option>
				</select>
    			<button class="btn btn-primary" type="button" id="search-btn" onclick="performSearch();">
				Search
			</button>
    		</div>
    		<div class="d-flex flex-wrap justify-content-center align-items-center gap-2">
    			<label class="form-label mb-0">Availability</label>
    			<input type="text" class="form-control" name="avail" style="max-width: 100px;">
    			<label class="form-label mb-0">Min size</label>
    			<input type="text" class="form-control" name="minsize" style="max-width: 80px;">
    			<select class="form-select" name="minsizeu" style="max-width: 100px;">
    				<option>Byte</option>
					<option>KByte</option>
					<option selected>MByte</option>
					<option>GByte</option>
    			</select>
    			<label class="form-label mb-0">Max size</label>
    			<input type="text" class="form-control" name="maxsize" style="max-width: 80px;">
    			<select class="form-select" name="maxsizeu" style="max-width: 100px;">
    				<option>Byte</option>
					<option>KByte</option>
					<option selected>MByte</option>
					<option>GByte</option>
    			</select>
    		</div>
  		</div>
	</div>

    <div class="panel-tasks">
  		<div class="container panel-center">
    		<div class="d-flex flex-wrap justify-content-center align-items-center gap-2">
    			<label class="form-label mb-0">For each element selected</label>
				<a class="btn btn-success" title="Download" href="javascript:formCommandSubmit('download');">Download</a>
    			<label class="form-label mb-0"> in category </label>
    			<select class="form-select" name="targetcat" style="max-width: 150px;">
          		<?php
                	$cats = amule_get_categories();
                	foreach($cats as $c) {
                		echo "<option>", $c, "</option>";
                	}
                ?>
        		</select>
        	</div>
    		</div>
  		</div>
	</div>

	<!-- BEGIN OF CENTRAL BODY -->
	<div class="container-fluid panel-tr">
		<!-- Table Download -->
		<div class="card" style="margin-bottom:60px;">
		<div class="card-header text-center"><h4>SEARCH RESULTS</h4></div>
		<div class="card-body">
			<table class="table">
				<thead>
					<tr>
						<th style="width: 20px;"><input type="checkbox" name="selectAllFiles" onclick='selectAll(this);'></th>
						<th><a href="amuleweb-main-search.php?sort=name">File name</a></th>
						<th><a href="amuleweb-main-search.php?sort=size">Size</a></th>
						<th><a href="amuleweb-main-search.php?sort=sources">Sources</a></th>
					</tr>
				</thead>
				<tbody id="search-results-tbody">

				<?php
					function CastToXBytes($size) {
						if ( $size < 1024 ) {
							$result = $size . " b";
						} elseif ( $size < 1048576 ) {
							$result = ($size / 1024.0) . "kb";
						} elseif ( $size < 1073741824 ) {
							$result = ($size / 1048576.0) . "mb";
						} else {
							$result = ($size / 1073741824.0) . "gb";
						}
						return $result;
					}

					$sort_order;$sort_reverse;

					function my_cmp($a, $b) {
						global $sort_order, $sort_reverse;

						switch ( $sort_order) {
							case "size": $result = $a->size > $b->size; break;
							case "name": $result = $a->name > $b->name; break;
							case "sources": $result = $a->sources > $b->sources; break;
						}

						if ( $sort_reverse ) {
							$result = !$result;
						}

						return $result;
					}

					function str2mult($str) {
						$result = 1;
						switch($str) {
							case "Byte":	$result = 1; break;
							case "KByte":	$result = 1024; break;
							case "MByte":	$result = 1012*1024; break;
							case "GByte":	$result = 1012*1024*1024; break;
						}
						return $result;
					}

					function cat2idx($cat) {
					        	$cats = amule_get_categories();
					        	$result = 0;
					        	foreach($cats as $i => $c) {
					        		if ( $cat == $c) $result = $i;
					        	}
					    		return $result;
					}

					if ($_SESSION["guest_login"] == 0) {
						if ( $HTTP_GET_VARS["command"] == "search") {
							$search_type = -1;
							switch($HTTP_GET_VARS["searchtype"]) {
								case "Local": $search_type = 0; break;
								case "Global": $search_type = 1; break;
								case "Kad": $search_type = 2; break;
							}
							$min_size = $HTTP_GET_VARS["minsize"] == "" ? 0 : $HTTP_GET_VARS["minsize"];
							$max_size = $HTTP_GET_VARS["maxsize"] == "" ? 0 : $HTTP_GET_VARS["maxsize"];

							$min_size *= str2mult($HTTP_GET_VARS["minsizeu"]);
							$max_size *= str2mult($HTTP_GET_VARS["maxsizeu"]);

							amule_do_search_start_cmd($HTTP_GET_VARS["searchval"],
								//$HTTP_GET_VARS["ext"], $HTTP_GET_VARS["filetype"],
								"", "",
								$search_type, $HTTP_GET_VARS["avail"], $min_size, $max_size);
						} elseif ( $HTTP_GET_VARS["command"] == "download") {
							foreach ( $HTTP_GET_VARS as $name => $val) {
								// this is file checkboxes
								if ( (strlen($name) == 32) and ($val == "on") ) {
									$cat = $HTTP_GET_VARS["targetcat"];
									$cat_idx = cat2idx($cat);
									amule_do_search_download_cmd($name, $cat_idx);
								}
							}
						} else {
						}
					}
					$search = amule_load_vars("searchresult");

					$sort_order = $HTTP_GET_VARS["sort"];

					if ( $sort_order == "" ) {
						$sort_order = $_SESSION["search_sort"];
					} else {
						if ( $_SESSION["search_sort_reverse"] == "" ) {
							$_SESSION["search_sort_reverse"] = 0;
						} else {
							$_SESSION["search_sort_reverse"] = !$_SESSION["search_sort_reverse"];
						}
					}

					$sort_reverse = $_SESSION["search_sort_reverse"];
					if ( $sort_order != "" ) {
						$_SESSION["search_sort"] = $sort_order;
						usort(&$search, "my_cmp");
					}

					foreach ($search as $file) {
						echo '<tr class="search-row">';
						echo '<td style="width: 20px; padding: 0.5rem;"><input type="checkbox" name="', $file->hash, '" ></td>';
						echo '<td><label style="font-size:12px;">',$file->name,'</label></td>';
						echo '<td style="font-size: 12px;">', CastToXBytes($file->size), '</td>';
						echo '<td style="font-size: 12px;"><span class="badge bg-primary">', $file->sources, '</span></td>';
						echo '</tr>';
					}


				?>
				</tbody>
			</table>
		</div>
	</form>

 	<!-- Footer -->
	<div id="footer">
		<div class="container">
			<div class="row align-items-center" style="min-height: auto;">
				<div class="col-md-6">
					<form name="formlink" method="post" class="d-flex gap-2 align-items-center" action="amuleweb-main-search.php" role="form" id="formed2link">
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
</form>
</body>
</html>
