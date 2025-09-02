<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Sistem Pendukung Keputusan</title>

	<!-- Font and Icons -->
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
	<link rel="stylesheet" href="<?= site_url('assets/') ?>plugins/fontawesome-free/css/all.min.css">
	<link rel="stylesheet" href="<?= site_url('assets/') ?>plugins/icheck-bootstrap/icheck-bootstrap.min.css">
	<link rel="stylesheet" href="<?= site_url('assets/') ?>dist/css/adminlte.min.css?v=3.2.0">

	<!-- Bootstrap CSS for Navbar -->
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

	<style>
		/* Make sure navbar sticks at the very top */
		.navbar {
			position: fixed;
			top: 0;
			width: 100%;
			z-index: 1030;
		}
	</style>
</head>

<body class="login-page" style="min-height: 494.802px;">
	<!-- Top Bar (Navbar) -->
	<nav class="navbar navbar-expand-lg navbar-light" style="background-color: #a9d0c6;">
		<div class="container-fluid">
			<a class="navbar-brand" href="#">
				<img src="<?= site_url('assets/dist/img/') ?>gopay_logo.png" alt="Logo" style="width: 30px; height: 30px;">
				Payment Experience Intools
			</a>
			<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarNav">
				<ul class="navbar-nav ml-auto"> <!-- Changed to ml-auto to push to the right -->
					<li class="nav-item">
						<a class="nav-link" href="https://gopay.co.id/">About</a>
					</li>
				</ul>
			</div>
		</div>
	</nav>

	<!-- Login Box -->
	<div class="login-box">
		<div class="login-logo">
			<a href="#" data-bcup-haslogintext="no"><b>Payment Experience</b>Intools</a>
		</div>

		<div class="card">
			<div class="card-body login-card-body">
				<form action="<?= site_url('login/cek_login') ?>" method="post">
					<div class="input-group mb-3">
						<input type="text" name="username" class="form-control" placeholder="Username">
						<div class="input-group-append">
							<div class="input-group-text">
								<span class="fas fa-envelope"></span>
							</div>
						</div>
					</div>
					<div class="input-group mb-3">
						<input type="password" name="password" class="form-control" placeholder="Password">
						<div class="input-group-append">
							<div class="input-group-text">
								<span class="fas fa-lock"></span>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-4">
							<button type="submit" class="btn btn-primary btn-block" data-bcup-haslogintext="yes">Sign In</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
	<footer class="text-center" style="background-color: #f8f9fa; padding: 10px 0; position: fixed; bottom: 0; width: 100%; left: 0;">
		<strong>© 2023 GoPay - PT Dompet Anak Bangsa.</strong> All Rights Reserved.
	</footer>
	<script src="<?= site_url('assets') ?>/plugins/jquery/jquery.min.js"></script>
	<script src="<?= site_url('assets') ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
	<script src="<?= site_url('assets') ?>/dist/js/adminlte.min.js?v=3.2.0"></script>
</body>

</html>