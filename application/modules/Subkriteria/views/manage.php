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
							<h3 class="card-title">SUB KRITERIA</h3>
						</div>
						<!-- /.card-header -->
						<div class="card-body">

							<form action="<?= site_url('subkriteria/'); ?>update" class="form-horizontal" id="form-qurban" method="POST" enctype="multipart/form-data">

								<input class="form-control" type="hidden" name="id" id="id" value="<?= $row->id ?>">

								<div class="form-group row">
									<label for="" class="col-sm-4 col-form-label">Kriteria</label>
									<div class="col-sm-8">
										<select class="form-control" name="id_kriteria" id="id_kriteria">
											<option value="">--Pilih Kriteria--</option>
											<?php $kriteria = $this->db->query("SELECT * FROM m_kriteria")->result();
											foreach ($kriteria as $k) {
												$selected = ($k->id == $row->id_kriteria) ? "selected" : ""; ?>
												<option value="<?= $k->id ?>" <?= $selected ?>><?= $k->nama_kriteria ?></option>
											<?php } ?>
										</select>
									</div>
								</div>

								<div class="form-group row">
									<label for="" class="col-sm-4 col-form-label">Nama Subkriteria</label>
									<div class="col-sm-8">
										<input class="form-control" type="text" name="nama_subkriteria" id="nama_subkriteria" value="<?= $row->nama_subkriteria ?>">
									</div>
								</div>

								<div class="form-group row">
									<label for="" class="col-sm-4 col-form-label">Nilai</label>
									<div class="col-sm-8">
										<input class="form-control" type="number" name="nilai" id="nilai" value="<?= $row->nilai ?>">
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
