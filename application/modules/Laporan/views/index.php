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
				<button onclick="window.location.href='<?= site_url('laporan/print_pdf') ?>'" class="btn col-sm-2 mb-2 ml-3 btn-sm btn-primary">Print Laporan</button>
				<!-- <div class="col-12">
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
									$data = $this->db->query("SELECT a.nama_alternatif, k.nama_kriteria, AVG(p.nilai) AS rata_rata FROM m_alternatif a JOIN t_penilaian p ON a.id = p.id_alternatif JOIN m_kriteria k ON p.id_kriteria = k.id WHERE p.id_kriteria = 1 GROUP BY a.nama_alternatif, k.nama_kriteria ORDER BY rata_rata DESC")->result();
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
									$data = $this->db->query("SELECT a.nama_alternatif, k.nama_kriteria, AVG(p.nilai) AS rata_rata FROM m_alternatif a JOIN t_penilaian p ON a.id = p.id_alternatif JOIN m_kriteria k ON p.id_kriteria = k.id WHERE p.id_kriteria = 2 GROUP BY a.nama_alternatif, k.nama_kriteria ORDER BY rata_rata DESC")->result();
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
									$data = $this->db->query("SELECT a.nama_alternatif, k.nama_kriteria, AVG(p.nilai) AS rata_rata FROM m_alternatif a JOIN t_penilaian p ON a.id = p.id_alternatif JOIN m_kriteria k ON p.id_kriteria = k.id WHERE p.id_kriteria = 3 GROUP BY a.nama_alternatif, k.nama_kriteria ORDER BY rata_rata DESC")->result();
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
									$data = $this->db->query("SELECT a.nama_alternatif, k.nama_kriteria, AVG(p.nilai) AS rata_rata FROM m_alternatif a JOIN t_penilaian p ON a.id = p.id_alternatif JOIN m_kriteria k ON p.id_kriteria = k.id WHERE p.id_kriteria = 4 GROUP BY a.nama_alternatif, k.nama_kriteria ORDER BY rata_rata DESC")->result();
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
									$data = $this->db->query("SELECT a.nama_alternatif, k.nama_kriteria, AVG(p.nilai) AS rata_rata FROM m_alternatif a JOIN t_penilaian p ON a.id = p.id_alternatif JOIN m_kriteria k ON p.id_kriteria = k.id WHERE p.id_kriteria = 5 GROUP BY a.nama_alternatif, k.nama_kriteria ORDER BY rata_rata DESC")->result();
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
									$data = $this->db->query("SELECT a.nama_alternatif, k.nama_kriteria, AVG(p.nilai) AS rata_rata FROM m_alternatif a JOIN t_penilaian p ON a.id = p.id_alternatif JOIN m_kriteria k ON p.id_kriteria = k.id WHERE p.id_kriteria = 6 GROUP BY a.nama_alternatif, k.nama_kriteria ORDER BY rata_rata DESC")->result();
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
									$data = $this->db->query("SELECT a.nama_alternatif, k.nama_kriteria, AVG(p.nilai) AS rata_rata FROM m_alternatif a JOIN t_penilaian p ON a.id = p.id_alternatif JOIN m_kriteria k ON p.id_kriteria = k.id WHERE p.id_kriteria = 7 GROUP BY a.nama_alternatif, k.nama_kriteria ORDER BY rata_rata DESC")->result();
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
				</div> -->
			</div>
		</div>
	</div>

</div>

<script>
	$(function() {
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
