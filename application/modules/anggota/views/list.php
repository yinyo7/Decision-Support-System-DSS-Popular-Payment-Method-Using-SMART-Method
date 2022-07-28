<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<div class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-sm-6">
					<h1 class="m-0"><?= $title; ?></h1>
				</div><!-- /.col -->
				<div class="col-sm-6">
					<ol class="breadcrumb float-sm-right">
						<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>">Home</a></li>
						<li class="breadcrumb-item active"><?= $title; ?></li>
					</ol>
				</div><!-- /.col -->
			</div><!-- /.row -->
		</div><!-- /.container-fluid -->
	</div>
	<!-- /.content-header -->

	<!-- Main content -->
	<div class="content">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
					<div class="card">
						<div class="card-header">
							<a href="<?= site_url($module . 'manage'); ?>" class="btn btn-sm btn-success">
								<i class="fas fa-plus"></i> Tambah Anggota
							</a>
						</div>
						<!-- /.card-header -->
						<div class="card-body">
							<table id="table-anggota" class="table table-sm table-bordered">
								<thead>
									<tr>
										<th>No</th>
										<th>No Anggota</th>
<<<<<<< HEAD
										<th>NIP</th>
										<th>Nama</th>
										<th>Status Pegawai</th>
										<th>Status</th>
=======
										<th>Nama</th>
										<th>NIP</th>
										<th>Unit Kerja E1</th>
										<th>Unit Kerja E2</th>
>>>>>>> 43aa121fb11a98faa67265cd0b3c33eb76d4f5d1
										<th>Aksi</th>
									</tr>
								</thead>
							</table>
						</div>
						<!-- /.card-body -->
					</div>
				</div>
				<!-- /.col-md-12 -->
			</div>
			<!-- /.row -->
		</div><!-- /.container-fluid -->
	</div>
	<!-- /.content -->
</div>
<!-- /.content-wrapper -->

<script>
	$(function() {
		$("#table-anggota").DataTable({
			"processing": true,
			"serverSide": true,
			"order": [],

			"ajax": {
				"url": "<?= site_url($module . 'get_table') ?>",
				"type": "POST"
			},

			// "columnDefs": [{
			// 	targets: [0, 6],
			// 	orderable: false
			// }],

			"responsive": true,
			"lengthChange": false,
			"autoWidth": false,
		});
	});

	function deleteAnggota(id) {
		Swal.fire({
			title: 'Hapus Anggota?',
			showCancelButton: true,
			confirmButtonText: 'Hapus',
			confirmButtonColor: '#cc2f2f',
			denyButtonText: 'Batal',
		}).then((result) => {
			/* Read more about isConfirmed, isDenied below */
			if (result.isConfirmed) {
				$.ajax({
					url: '<?php echo site_url($module . 'delete_anggota'); ?>',
					method: 'post',
					data: {
						id: id
					},
					success: function(data) {
						location.reload();
					}
				});
			}
		})
	}
</script>