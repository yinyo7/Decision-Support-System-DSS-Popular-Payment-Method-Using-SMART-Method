<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
	<!-- Brand Logo -->
	<a href="#" class="brand-link">
		<span class="brand-text font-weight-light">Payment Experience Intools</span>
	</a>

	<!-- Sidebar -->
	<div class="sidebar">
		<!-- Sidebar Menu -->
		<nav class="mt-2">
			<ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
				<li class="nav-item">
					<a href="#" class="nav-link" data-bcup-haslogintext="no">
						<i class="nav-icon fas fa-th"></i>
						<p>
							Dashboard
						</p>
					</a>
					<ul class="nav nav-treeview" style="display: block;"> <!-- Changed to display: block -->
						<li class="nav-item">
							<a href="<?= site_url('dashboard') ?>" class="nav-link " data-bcup-haslogintext="no">
								<i class="far fa-circle nav-icon"></i>
								<p>Beranda</p>
							</a>
						</li>
					</ul>
				</li>
				<li class="nav-item">
					<a href="#" class="nav-link" data-bcup-haslogintext="no">
						<i class="nav-icon fas fa-th"></i>
						<p>
							Menu
						</p>
					</a>
					<ul class="nav nav-treeview" style="display: block;"> <!-- Changed to display: block -->
						<li class="nav-item">
							<a href="<?= site_url('data_penilaian') ?>" class="nav-link " data-bcup-haslogintext="no">
								<i class="far fa-circle nav-icon"></i>
								<p>Data Penilaian</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="<?= site_url('kriteria') ?>" class="nav-link " data-bcup-haslogintext="no">
								<i class="far fa-circle nav-icon"></i>
								<p>Kriteria</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="<?= site_url('subkriteria') ?>" class="nav-link " data-bcup-haslogintext="no">
								<i class="far fa-circle nav-icon"></i>
								<p>Sub-kriteria</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="<?= site_url('alternatif') ?>" class="nav-link " data-bcup-haslogintext="no">
								<i class="far fa-circle nav-icon"></i>
								<p>Alternatif</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="<?= site_url('ranking') ?>" class="nav-link " data-bcup-haslogintext="no">
								<i class="far fa-circle nav-icon"></i>
								<p>Perangkingan</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="<?= site_url('laporan') ?>" class="nav-link " data-bcup-haslogintext="no">
								<i class="far fa-circle nav-icon"></i>
								<p>Laporan</p>
							</a>
						</li>
					</ul>
				</li>
			</ul>
		</nav>
		<!-- /.sidebar-menu -->
	</div>
	<!-- /.sidebar -->
</aside>
