<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<div class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-sm-6">
					<h1 class="m-0">Blank</h1>
				</div><!-- /.col -->
				<div class="col-sm-6">
				</div><!-- /.col -->
			</div><!-- /.row -->
		</div><!-- /.container-fluid -->
	</div>
	<!-- /.content-header -->
	<!-- Main content -->
	<div class="content">
		<h2>Daftar Anggota</h2>
		<div class="card">
			<!-- <div class="card-header">
                            <h3 class="card-title">DataTable with default features</h3>
                        </div> -->
			<!-- /.card-header -->

			<div class="card-body">
				<div>
					<button class="btn btn-success" data-toggle="modal" data-target="#myModalAdd">
						<i class="fas fa-plus"></i>
						Tambah
					</button>
				</div>
				<table id="table-anggota" class="table table-bordered table-striped">
					<thead>
						<tr>
							<th>#</th>
							<th>#</th>
							<th>#</th>
							<th>#</th>
							<th>#</th>
							<th>#<th>
						</tr>
					</thead>
					<tbody id="show_data">
					</tbody>
				</table>
			</div>
			<!-- /.card-body -->
		</div>
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-6">
				</div>
				<!-- /.col-md-6 -->
				<div class="col-lg-6">
				</div>
				<!-- /.col-md-6 -->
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
                "url": "<?= site_url('') ?>",
                "type": "POST"
            },

            "columnDefs": [{
                "targets": [0],
                "orderable": false,
            }, {
                "targets": [3],
                "orderable": false,
            }, {
                "targets": [4],
                "orderable": false,
            }],

            "responsive": true,
            "lengthChange": false,
            "autoWidth": true,
            // "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
        }).buttons().container().appendTo('#table-anggota_wrapper .col-md-6:eq(0)');
    });
</script>