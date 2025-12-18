<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>aMule - Login</title>

	<!-- Bootstrap 5 CSS -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
	<!-- Bootstrap Icons -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
	<!-- Animate.css -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
	<!-- Bootstrap 5 JS -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

	<script language="JavaScript" type="text/javascript">
		function login_init()
		{
			breakout_of_frame();
			document.login.pass.focus();
		}
	</script>

	<style>
		:root {
			--bg-primary: #1a1d29;
			--bg-secondary: #252836;
			--bg-navbar: #1e2028;
			--accent-color: #00d4aa;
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
			padding: 0.5rem 0;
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

		.logo-cont {
			padding: 60px 15px;
			text-align: center;
		}

		.logo-img {
			border: 3px solid var(--accent-color);
			border-radius: 30px;
			box-shadow: 0 4px 20px rgba(0, 212, 170, 0.3);
		}

		.form-control {
			background-color: var(--bg-secondary);
			border: 1px solid rgba(0, 212, 170, 0.3);
			color: var(--text-primary);
			border-radius: 8px;
			transition: all 0.3s ease;
		}

		.form-control:focus {
			background-color: var(--bg-secondary);
			border-color: var(--accent-color);
			color: var(--text-primary);
			box-shadow: 0 0 0 0.2rem rgba(0, 212, 170, 0.25);
		}

		.form-control::placeholder {
			color: var(--text-secondary);
		}

		.btn-primary {
			background-color: var(--accent-color);
			border-color: var(--accent-color);
			border-radius: 8px;
			transition: all 0.3s ease;
		}

		.btn-primary:hover {
			background-color: var(--accent-hover);
			border-color: var(--accent-hover);
			transform: translateY(-1px);
			box-shadow: 0 4px 12px rgba(0, 212, 170, 0.4);
		}

		.bi {
			color: var(--accent-color);
		}

		.btn-primary .bi {
			color: #fff;
		}

		h1 {
			color: var(--accent-color);
			font-weight: 700;
			margin-top: 2rem;
		}

		p {
			color: var(--text-secondary);
			font-size: 1.1rem;
		}

		.badge-success {
			background-color: var(--accent-color);
		}

		.badge-default {
			background-color: #fff;
			color: var(--accent-color);
		}
	</style>

</head>

<body class="animate__animated animate__fadeIn" style="animation-duration: 1.5s" onload="login_init();">

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
	    <div class="container">
	    	<a class="navbar-brand" href="#">
	    		<img src="logo-nav-brax.png" class="logo-nav" alt="aMule Logo">
	    		aMule
	    	</a>
	    	<form class="d-flex ms-auto" role="form" name="login">
				<div class="input-group">
			   		<input name="pass" type="password" class="form-control" placeholder="Password" required autofocus style="max-width: 200px;">
			   		<button class="btn btn-primary" type="submit" name="submit" value="Submit">
			   			<i class="bi bi-box-arrow-in-right"></i>
			   		</button>
		    	</div>
    		</form>
    	</div>
    </nav>

    <div class="container logo-cont">
    	<img class="animate__animated animate__rubberBand" style="animation-duration: 1s" src="logo-brax.png" width="400" height="400" alt="aMule Logo">
    	<h1>aMule Web Interface</h1>
    	<p>Welcome!<br>Please login to access the complete interface!</p>
    </div>
</body>
</html>
