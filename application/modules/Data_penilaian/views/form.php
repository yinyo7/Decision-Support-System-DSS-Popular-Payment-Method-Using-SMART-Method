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
							<h3 class="card-title">DATA PENILAIAN</h3>
						</div>
						<!-- /.card-header -->
						<div class="card-body">

							<!-- <form action="<?= site_url('data_penilaian/'); ?>upload" class="form-horizontal" id="form-excel" method="POST" enctype="multipart/form-data">
								<div class="form-group row">
									<label for="" class="col-sm-4 col-form-label">Upload Excel</label>
									<div class="col-sm-4">
										<input type="file" name="file" required>
									</div>
									<div class="col-sm-4">
										<button class="btn btn-sm btn-success" type="button" id="btn_save" onclick="saveExcel();">Simpan</button>
									</div>
								</div>
							</form> -->
							<form action="<?= site_url('data_penilaian/'); ?>save" class="form-horizontal" id="form-qurban" method="POST" enctype="multipart/form-data">

								<div class="form-group row">
									<label for="" class="col-sm-4 col-form-label">Kuartal Penilaian</label>
									<div class="col-sm-8">
										<input class="form-control" type="text" name="kuartal_penilaian" id="kuartal_penilaian" value="">
									</div>
								</div>

								<div class="form-group row">
									<label for="" class="col-sm-4 col-form-label">Alternatif</label>
									<div class="col-sm-8">
										<select class="form-control" name="id_alternatif" id="id_alternatif">
											<option value="">--Pilih Alternatif--</option>
											<?php $alternatif = $this->db->query("SELECT * FROM m_alternatif")->result();
											foreach ($alternatif as $a) { ?>
												<option value="<?= $a->id ?>"><?= $a->nama_alternatif ?></option>
											<?php } ?>
										</select>
									</div>
								</div>

								<div class="form-group row">
									<label for="" class="col-sm-4 col-form-label">Kriteria</label>
									<div class="col-sm-8">
										<select class="form-control" name="id_kriteria" id="id_kriteria">
											<option value="">--Pilih Kriteria--</option>
											<?php $kriteria = $this->db->query("SELECT * FROM m_kriteria")->result();
											foreach ($kriteria as $a) { ?>
												<option value="<?= $a->id ?>"><?= $a->nama_kriteria ?></option>
											<?php } ?>
										</select>
									</div>
								</div>

								<div class="form-group row">
									<label for="" class="col-sm-4 col-form-label">Nilai</label>
									<div class="col-sm-8">
										<input class="form-control" type="number" name="nilai" id="nilai" value="">
									</div>
								</div>

							</form>

						</div>

						<div class="card-footer">
							<div class="text-right">
								<a href="<?= site_url('data_penilaian'); ?>" class="btn btn-sm btn-warning">Kembali</a>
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

	function saveExcel() {
		$("#form-excel").submit();
	}
</script>
