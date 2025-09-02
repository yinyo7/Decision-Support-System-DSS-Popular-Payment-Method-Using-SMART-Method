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
							<h3 class="card-title">ALTERNATIF</h3>
						</div>
						<!-- /.card-header -->
						<div class="card-body">

							<form action="<?= site_url('alternatif/'); ?>update" class="form-horizontal" id="form-qurban" method="POST" enctype="multipart/form-data">

								<input class="form-control" type="hidden" name="id" id="id" value="<?= $row->id ?>">

								<div class="form-group row">
									<label for="" class="col-sm-4 col-form-label">Nama Alternatif</label>
									<div class="col-sm-8">
										<input class="form-control" type="text" name="nama_alternatif" id="nama_alternatif" value="<?= $row->nama_alternatif ?>">
									</div>
								</div>

							</form>

						</div>

						<div class="card-footer">
							<div class="text-right">
								<a href="<?= site_url('alternatif'); ?>" class="btn btn-sm btn-warning">Kembali</a>
								<button class="btn btn-sm btn-success" type="button" id="btn_save" onclick="saveAlternatif();">Simpan</button>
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

	function saveAlternatif() {
		$("#form-qurban").submit();
	}
</script>
