<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light" style="background-color: #a9d0c6;">
	<!-- Left navbar links -->
	<ul class="navbar-nav">
		<li class="nav-item">
			<a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
		</li>
	</ul>
	<h3 class="m-0"><?= $title; ?></h3>
	<!-- Right navbar links -->
	<ul class="navbar-nav ml-auto">

		<!-- Notifications Dropdown Menu -->
		<li class="nav-item">
			<a class="nav-link" href="<?= site_url('login/logout') ?>" role="button">
				<button type="button" class="btn btn-danger">Logout</button>
			</a>
		</li>
	</ul>
</nav>
<!-- /.navbar -->
