<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

	<div class="content-header">
		<div class="container-fluid">

			<div class="row mb-2">
				<div class="col-sm-6">
				</div>
			</div>
		</div>
	</div>

	<!-- Main content -->
	<div class="content">
		<div class="container-fluid">

			<div class="row">
				<div class="col-12">
					<div class="card">
						<div class="card-header">
							<a href="<?= site_url('kriteria/form') ?>"><button class="btn btn-success">Form</button></a>
						</div>
						<div class="card-body">
							<table id="table-kriteria" class="table table-sm table-bordered">
								<thead>
									<tr>
										<th>No</th>
										<th>Nama</th>
										<th>Bobot</th>
										<th>Normalisasi</th>
										<th>#</th>
									</tr>
								</thead>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

</div>

<script>
	$(function() {
		$("#table-kriteria").DataTable({
			"processing": true,
			"serverSide": true,
			"order": [],

			"ajax": {
				"url": "<?= site_url($module . 'get_table') ?>",
				"type": "POST"
			},

			"responsive": true,
			"lengthChange": false,
			"autoWidth": false,
		});
	});
</script>
<script>
	function deleteData(id) {
		Swal.fire({
			title: 'Hapus Data?',
			showCancelButton: true,
			confirmButtonText: 'Hapus',
			confirmButtonColor: '#cc2f2f',
			denyButtonText: 'Batal',
		}).then((result) => {
			/* Read more about isConfirmed, isDenied below */
			if (result.isConfirmed) {
				$.ajax({
					url: '<?php echo site_url($module . 'delete_data'); ?>',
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
