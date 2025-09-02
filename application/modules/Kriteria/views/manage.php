<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<div class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-sm-6">
					<h1 class="m-0"><?= $title; ?></h1>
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
							<h3 class="card-title">KRITERIA</h3>
						</div>
						<!-- /.card-header -->
						<div class="card-body">

							<form action="<?= site_url('kriteria/'); ?>update" class="form-horizontal" id="form-qurban" method="POST" enctype="multipart/form-data">

								<input class="form-control" type="hidden" name="id" id="id" value="<?= $row->id ?>">

								<div class="form-group row">
									<label for="" class="col-sm-4 col-form-label">Nama Kriteria</label>
									<div class="col-sm-8">
										<input class="form-control" type="text" name="nama_kriteria" id="nama_kriteria" value="<?= $row->nama_kriteria ?>">
									</div>
								</div>

								<div class="form-group row">
									<label for="" class="col-sm-4 col-form-label">Bobot</label>
									<div class="col-sm-8">
										<input class="form-control" type="number" name="bobot" id="bobot" value="<?= $row->bobot ?>">
									</div>
								</div>

								<div class="form-group row">
									<label for="" class="col-sm-4 col-form-label">Normalisasi</label>
									<div class="col-sm-8">
										<input class="form-control" type="number" name="normalisasi" id="normalisasi" value="<?= $row->normalisasi ?>">
									</div>
								</div>

							</form>

						</div>

						<div class="card-footer">
							<div class="text-right">
								<a href="<?= site_url('kriteria'); ?>" class="btn btn-sm btn-warning">Kembali</a>
								<button class="btn btn-sm btn-success" type="button" id="btn_save" onclick="saveKriteria();">Simpan</button>
							</div>
						</div>

					</div>
				</div>

			</div>

		</div>
	</div>

</div>

<script>
	$(function() {
		$('.select2').select2();

		$('#tanggal_terima').datetimepicker({
			format: 'DD-MM-YYYY H:i:s'
		});
	});

	function saveKriteria() {
		$("#form-qurban").submit();
	}
</script>
