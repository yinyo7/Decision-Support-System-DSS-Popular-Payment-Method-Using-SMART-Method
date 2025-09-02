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
			<div class="card">
				<div class="card-header">
					<h3 class="card-title">
						<i class="fas fa-chart-pie mr-1"></i>
						Ranking
					</h3>
					<div class="card-tools">
						<ul class="nav nav-pills ml-auto">
							<li class="nav-item">
								<a class="nav-link active" href="#ranking" data-toggle="tab">Ranking</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="#alternatif" data-toggle="tab">Alternatif</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="#utility" data-toggle="tab">Utility</a>
							</li>
						</ul>
					</div>
				</div><!-- /.card-header -->
				<div class="card-body">
					<div class="tab-content p-0">
						<!-- Morris chart - Sales -->
						<div class="chart tab-pane active" id="ranking" style="position: relative">
							<div class="row">
								<div class="col-12">
									<div class="card">
										<div class="card-header">
											Kemudahan
										</div>
										<div class="card-body">
											<table id="table-kemudahan" class="table table-sm table-bordered">
												<thead>
													<tr>
														<th>No</th>
														<th>Nama</th>
														<th>Kriteria</th>
														<th>Nilai Rata-rata</th>
													</tr>
												</thead>
												<tbody>
													<?php
													$data = $this->db->query("SELECT a.nama_alternatif, k.nama_kriteria, TRUNCATE(AVG(p.nilai), 0) AS rata_rata FROM m_alternatif a JOIN t_penilaian p ON a.id = p.id_alternatif JOIN m_kriteria k ON p.id_kriteria = k.id WHERE p.id_kriteria = 1 GROUP BY a.nama_alternatif, k.nama_kriteria ORDER BY rata_rata DESC")->result();
													$no = 1;
													foreach ($data as $d) { ?>
													<tr>
														<td><?= $no ?></td>
														<td><?= $d->nama_alternatif ?></td>
														<td><?= $d->nama_kriteria ?></td>
														<td><?= $d->rata_rata ?></td>
													</tr>
													<?php $no++;
													} ?>
												</tbody>
											</table>
										</div>
									</div>
									<div class="card">
										<div class="card-header">
											Keamanan
										</div>
										<div class="card-body">
											<table id="table-keamanan" class="table table-sm table-bordered">
												<thead>
													<tr>
														<th>No</th>
														<th>Nama</th>
														<th>Kriteria</th>
														<th>Nilai Rata-rata</th>
													</tr>
												</thead>
												<tbody>
													<?php
													$data = $this->db->query("SELECT a.nama_alternatif, k.nama_kriteria, TRUNCATE(AVG(p.nilai), 0) AS rata_rata FROM m_alternatif a JOIN t_penilaian p ON a.id = p.id_alternatif JOIN m_kriteria k ON p.id_kriteria = k.id WHERE p.id_kriteria = 2 GROUP BY a.nama_alternatif, k.nama_kriteria ORDER BY rata_rata DESC")->result();
													$no = 1;
													foreach ($data as $d) { ?>
													<tr>
														<td><?= $no ?></td>
														<td><?= $d->nama_alternatif ?></td>
														<td><?= $d->nama_kriteria ?></td>
														<td><?= $d->rata_rata ?></td>
													</tr>
													<?php $no++;
													} ?>
												</tbody>
											</table>
										</div>
									</div>
									<div class="card">
										<div class="card-header">
											Kenyamanan
										</div>
										<div class="card-body">
											<table id="table-kenyamanan" class="table table-sm table-bordered">
												<thead>
													<tr>
														<th>No</th>
														<th>Nama</th>
														<th>Kriteria</th>
														<th>Nilai Rata-rata</th>
													</tr>
												</thead>
												<tbody>
													<?php
													$data = $this->db->query("SELECT a.nama_alternatif, k.nama_kriteria, TRUNCATE(AVG(p.nilai), 0) AS rata_rata FROM m_alternatif a JOIN t_penilaian p ON a.id = p.id_alternatif JOIN m_kriteria k ON p.id_kriteria = k.id WHERE p.id_kriteria = 3 GROUP BY a.nama_alternatif, k.nama_kriteria ORDER BY rata_rata DESC")->result();
													$no = 1;
													foreach ($data as $d) { ?>
													<tr>
														<td><?= $no ?></td>
														<td><?= $d->nama_alternatif ?></td>
														<td><?= $d->nama_kriteria ?></td>
														<td><?= $d->rata_rata ?></td>
													</tr>
													<?php $no++;
													} ?>
												</tbody>
											</table>
										</div>
									</div>
									<div class="card">
										<div class="card-header">
											Keuntungan
										</div>
										<div class="card-body">
											<table id="table-keuntungan" class="table table-sm table-bordered">
												<thead>
													<tr>
														<th>No</th>
														<th>Nama</th>
														<th>Kriteria</th>
														<th>Nilai Rata-rata</th>
													</tr>
												</thead>
												<tbody>
													<?php
													$data = $this->db->query("SELECT a.nama_alternatif, k.nama_kriteria, TRUNCATE(AVG(p.nilai), 0) AS rata_rata FROM m_alternatif a JOIN t_penilaian p ON a.id = p.id_alternatif JOIN m_kriteria k ON p.id_kriteria = k.id WHERE p.id_kriteria = 4 GROUP BY a.nama_alternatif, k.nama_kriteria ORDER BY rata_rata DESC")->result();
													$no = 1;
													foreach ($data as $d) { ?>
													<tr>
														<td><?= $no ?></td>
														<td><?= $d->nama_alternatif ?></td>
														<td><?= $d->nama_kriteria ?></td>
														<td><?= $d->rata_rata ?></td>
													</tr>
													<?php $no++;
													} ?>
												</tbody>
											</table>
										</div>
									</div>
									<div class="card">
										<div class="card-header">
											Dukungan Masalah
										</div>
										<div class="card-body">
											<table id="table-dukungan-masalah" class="table table-sm table-bordered">
												<thead>
													<tr>
														<th>No</th>
														<th>Nama</th>
														<th>Kriteria</th>
														<th>Nilai Rata-rata</th>
													</tr>
												</thead>
												<tbody>
													<?php
													$data = $this->db->query("SELECT a.nama_alternatif, k.nama_kriteria, TRUNCATE(AVG(p.nilai), 0) AS rata_rata FROM m_alternatif a JOIN t_penilaian p ON a.id = p.id_alternatif JOIN m_kriteria k ON p.id_kriteria = k.id WHERE p.id_kriteria = 5 GROUP BY a.nama_alternatif, k.nama_kriteria ORDER BY rata_rata DESC")->result();
													$no = 1;
													foreach ($data as $d) { ?>
													<tr>
														<td><?= $no ?></td>
														<td><?= $d->nama_alternatif ?></td>
														<td><?= $d->nama_kriteria ?></td>
														<td><?= $d->rata_rata ?></td>
													</tr>
													<?php $no++;
													} ?>
												</tbody>
											</table>
										</div>
									</div>
									<div class="card">
										<div class="card-header">
											Kecepatan
										</div>
										<div class="card-body">
											<table id="table-kecepatan" class="table table-sm table-bordered">
												<thead>
													<tr>
														<th>No</th>
														<th>Nama</th>
														<th>Kriteria</th>
														<th>Nilai Rata-rata</th>
													</tr>
												</thead>
												<tbody>
													<?php
													$data = $this->db->query("SELECT a.nama_alternatif, k.nama_kriteria, TRUNCATE(AVG(p.nilai), 0) AS rata_rata FROM m_alternatif a JOIN t_penilaian p ON a.id = p.id_alternatif JOIN m_kriteria k ON p.id_kriteria = k.id WHERE p.id_kriteria = 6 GROUP BY a.nama_alternatif, k.nama_kriteria ORDER BY rata_rata DESC")->result();
													$no = 1;
													foreach ($data as $d) { ?>
													<tr>
														<td><?= $no ?></td>
														<td><?= $d->nama_alternatif ?></td>
														<td><?= $d->nama_kriteria ?></td>
														<td><?= $d->rata_rata ?></td>
													</tr>
													<?php $no++;
													} ?>
												</tbody>
											</table>
										</div>
									</div>
									<div class="card">
										<div class="card-header">
											Keakuratan
										</div>
										<div class="card-body">
											<table id="table-keakuratan" class="table table-sm table-bordered">
												<thead>
													<tr>
														<th>No</th>
														<th>Nama</th>
														<th>Kriteria</th>
														<th>Nilai Rata-rata</th>
													</tr>
												</thead>
												<tbody>
													<?php
													$data = $this->db->query("SELECT a.nama_alternatif, k.nama_kriteria, TRUNCATE(AVG(p.nilai), 0) AS rata_rata FROM m_alternatif a JOIN t_penilaian p ON a.id = p.id_alternatif JOIN m_kriteria k ON p.id_kriteria = k.id WHERE p.id_kriteria = 7 GROUP BY a.nama_alternatif, k.nama_kriteria ORDER BY rata_rata DESC")->result();
													$no = 1;
													foreach ($data as $d) { ?>
													<tr>
														<td><?= $no ?></td>
														<td><?= $d->nama_alternatif ?></td>
														<td><?= $d->nama_kriteria ?></td>
														<td><?= $d->rata_rata ?></td>
													</tr>
													<?php $no++;
													} ?>
												</tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="chart tab-pane" id="alternatif" style="position: relative">
							<div class="row">
								<div class="col-12">
									<div class="card">
										<div class="card-header">
											Nilai Alternatif
										</div>
										<div class="card-body">
											<table id="table-kemudahan" class="table table-sm table-bordered">
												<thead>
													<tr>
														<th rowspan="2" style="vertical-align: center; text-align: center">No</th>
														<th rowspan="2" style="vertical-align: center; text-align: center">Alternatif</th>
														<th colspan="7" style="vertical-align: center; text-align: center">Kriteria</th>
													</tr>
													<tr>
														<th>C1</th>
														<th>C2</th>
														<th>C3</th>
														<th>C4</th>
														<th>C5</th>
														<th>C6</th>
														<th>C7</th>
													</tr>
												</thead>
												<tbody>
													<?php
													$data = $this->db->query("SELECT a.nama_alternatif, ROUND( ( AVG(CASE WHEN p.id_kriteria = 1 THEN p.nilai END) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 1) ) / ( (SELECT MAX(nilai) FROM t_penilaian WHERE id_kriteria = 1) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 1) ) , 2) AS C1, ROUND( ( AVG(CASE WHEN p.id_kriteria = 2 THEN p.nilai END) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 2) ) / ( (SELECT MAX(nilai) FROM t_penilaian WHERE id_kriteria = 2) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 2) ) , 2) AS C2, ROUND( ( AVG(CASE WHEN p.id_kriteria = 3 THEN p.nilai END) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 3) ) / ( (SELECT MAX(nilai) FROM t_penilaian WHERE id_kriteria = 3) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 3) ) , 2) AS C3, ROUND( ( AVG(CASE WHEN p.id_kriteria = 4 THEN p.nilai END) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 4) ) / ( (SELECT MAX(nilai) FROM t_penilaian WHERE id_kriteria = 4) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 4) ) , 2) AS C4, ROUND( ( AVG(CASE WHEN p.id_kriteria = 5 THEN p.nilai END) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 5) ) / ( (SELECT MAX(nilai) FROM t_penilaian WHERE id_kriteria = 5) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 5) ) , 2) AS C5, ROUND( ( AVG(CASE WHEN p.id_kriteria = 6 THEN p.nilai END) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 6) ) / ( (SELECT MAX(nilai) FROM t_penilaian WHERE id_kriteria = 6) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 6) ) , 2) AS C6, ROUND( ( AVG(CASE WHEN p.id_kriteria = 7 THEN p.nilai END) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 7) ) / ( (SELECT MAX(nilai) FROM t_penilaian WHERE id_kriteria = 7) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 7) ) , 2) AS C7 FROM m_alternatif a JOIN t_penilaian p ON a.id = p.id_alternatif GROUP BY a.nama_alternatif ORDER BY a.id;")->result();													
													$no = 1;
													foreach ($data as $d) { ?>
													<tr>
														<td><?= $no ?></td>
														<td><?= $d->nama_alternatif ?></td>
														<td><?= $d->C1 ?></td>
														<td><?= $d->C2 ?></td>
														<td><?= $d->C3 ?></td>
														<td><?= $d->C4 ?></td>
														<td><?= $d->C5 ?></td>
														<td><?= $d->C6 ?></td>
														<td><?= $d->C7 ?></td>
													</tr>
													<?php $no++;
													} ?>
												</tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class='chart tab-pane' id="utility" style="position: relative">
						<div class="row">
								<div class="col-12">
									<div class="card">
										<div class="card-header">
											Nilai Utility
										</div>
										<div class="card-body">
											<table id="table-kemudahan" class="table table-sm table-bordered">
												<thead>
													<tr>
														<th rowspan="2" style="vertical-align: center; text-align: center">No</th>
														<th rowspan="2" style="vertical-align: center; text-align: center">Alternatif</th>
														<th colspan="9" style="vertical-align: center; text-align: center">Kriteria</th>
													</tr>
													<tr>
														<th>C1</th>
														<th>C2</th>
														<th>C3</th>
														<th>C4</th>
														<th>C5</th>
														<th>C6</th>
														<th>C7</th>
														<th>Jumlah</th>
														<th>Ranking</th>
													</tr>
												</thead>
												<tbody>
													<?php
													$data = $this->db->query("SET @rank = 0, @prev_val = NULL");
													$data = $this->db->query("SELECT sub.nama_alternatif, sub.C1, sub.C2, sub.C3, sub.C4, sub.C5, sub.C6, sub.C7, sub.Jumlah, @rank := IF(@prev_val = sub.Jumlah, @rank, @rank + 1) AS Ranking, @prev_val := sub.Jumlah FROM ( SELECT  a.nama_alternatif, ROUND( 0.2 * ( (AVG(CASE WHEN p.id_kriteria = 1 THEN p.nilai END) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 1) ) / ( (SELECT MAX(nilai) FROM t_penilaian WHERE id_kriteria = 1) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 1) ) ), 3 ) AS C1, ROUND( 0.16 * ( (AVG(CASE WHEN p.id_kriteria = 2 THEN p.nilai END) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 2) ) / ( (SELECT MAX(nilai) FROM t_penilaian WHERE id_kriteria = 2) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 2) ) ), 3 ) AS C2, ROUND( 0.15 * ( (AVG(CASE WHEN p.id_kriteria = 3 THEN p.nilai END) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 3) ) / ( (SELECT MAX(nilai) FROM t_penilaian WHERE id_kriteria = 3) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 3) ) ), 3 ) AS C3, ROUND( 0.15 * ( (AVG(CASE WHEN p.id_kriteria = 4 THEN p.nilai END) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 4) ) / ( (SELECT MAX(nilai) FROM t_penilaian WHERE id_kriteria = 4) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 4) ) ), 3 ) AS C4, ROUND( 0.14 * ( (AVG(CASE WHEN p.id_kriteria = 5 THEN p.nilai END) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 5) ) / ( (SELECT MAX(nilai) FROM t_penilaian WHERE id_kriteria = 5) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 5) ) ), 3 ) AS C5, ROUND( 0.1 * ( (AVG(CASE WHEN p.id_kriteria = 6 THEN p.nilai END) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 6) ) / ( (SELECT MAX(nilai) FROM t_penilaian WHERE id_kriteria = 6) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 6) ) ), 3 ) AS C6, ROUND( 0.1 * ( (AVG(CASE WHEN p.id_kriteria = 7 THEN p.nilai END) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 7) ) / ( (SELECT MAX(nilai) FROM t_penilaian WHERE id_kriteria = 7) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 7) ) ), 3 ) AS C7, ROUND( ( 0.2 * ( (AVG(CASE WHEN p.id_kriteria = 1 THEN p.nilai END) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 1) ) / ( (SELECT MAX(nilai) FROM t_penilaian WHERE id_kriteria = 1) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 1) ) ) + 0.16 * ( (AVG(CASE WHEN p.id_kriteria = 2 THEN p.nilai END) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 2) ) / ( (SELECT MAX(nilai) FROM t_penilaian WHERE id_kriteria = 2) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 2) ) ) + 0.15 * ( (AVG(CASE WHEN p.id_kriteria = 3 THEN p.nilai END) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 3) ) / ( (SELECT MAX(nilai) FROM t_penilaian WHERE id_kriteria = 3) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 3) ) ) + 0.15 * ( (AVG(CASE WHEN p.id_kriteria = 4 THEN p.nilai END) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 4) ) / ( (SELECT MAX(nilai) FROM t_penilaian WHERE id_kriteria = 4) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 4) ) ) + 0.14 * ( (AVG(CASE WHEN p.id_kriteria = 5 THEN p.nilai END) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 5) ) / ( (SELECT MAX(nilai) FROM t_penilaian WHERE id_kriteria = 5) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 5) ) ) + 0.1 * ( (AVG(CASE WHEN p.id_kriteria = 6 THEN p.nilai END) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 6) ) / ( (SELECT MAX(nilai) FROM t_penilaian WHERE id_kriteria = 6) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 6) ) ) + 0.1 * ( (AVG(CASE WHEN p.id_kriteria = 7 THEN p.nilai END) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 7) ) / ( (SELECT MAX(nilai) FROM t_penilaian WHERE id_kriteria = 7) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 7) ) ) ),  3 ) AS Jumlah FROM m_alternatif a JOIN t_penilaian p ON a.id = p.id_alternatif GROUP BY a.nama_alternatif ORDER BY a.id ) AS sub ORDER BY sub.Jumlah DESC")->result();
													$no = 1;
													foreach ($data as $d) { ?>
													<tr>
														<td><?= $no ?></td>
														<td><?= $d->nama_alternatif ?></td>
														<td><?= $d->C1 ?></td>
														<td><?= $d->C2 ?></td>
														<td><?= $d->C3 ?></td>
														<td><?= $d->C4 ?></td>
														<td><?= $d->C5 ?></td>
														<td><?= $d->C6 ?></td>
														<td><?= $d->C7 ?></td>
														<td><?= $d->Jumlah ?></td>
        												<td><?= $d->Ranking ?></td>
													</tr>
													<?php $no++;
													} ?>
												</tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div><!-- /.card-body -->
			</div>
			<!-- /.card -->
		</div>
	</div>

</div>

<script>
	$(function () {
		$("#table-alternatif").DataTable({
			"processing": true,
			"serverSide": true,
			"order": [],

			"ajax": {
				"url": "<?= site_url($module . 'get_table_kemudahan') ?>",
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
					url: '<?php echo site_url($module . '
					delete_data '); ?>',
					method: 'post',
					data: {
						id: id
					},
					success: function (data) {
						location.reload();
					}
				});
			}
		})
	}

</script>
