<style>
	.chart-container {
		display: flex;
		justify-content: center;
		align-items: center;
		width: 100%;
		height: 100%;
	}

	#myChart {
		width: 400px !important;
		height: 400px !important;
	}

	.modal {
		display: none;
		position: fixed;
		z-index: 1;
		left: 0;
		top: 0;
		width: 100%;
		height: 100%;
		overflow: auto;
		background-color: rgba(0, 0, 0, 0.5);
		padding-top: 60px;
	}

	.modal-content {
		background-color: #fefefe;
		margin: 5% auto;
		padding: 20px;
		border: 1px solid #888;
		width: 90%;
		max-width: 600px;
	}

	.close {
		color: #aaa;
		float: right;
		font-size: 28px;
		font-weight: bold;
	}

	.close:hover,
	.close:focus {
		color: black;
		text-decoration: none;
		cursor: pointer;
	}

	#modalPaymentMethods {
		list-style-type: none;
		padding: 0;
	}

	#modalPaymentMethods li {
		margin: 5px 0;
	}
</style>

<div class="content-wrapper">
	<div class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-sm-6"></div>
				<div class="col-sm-4"></div>
				<div class="col-sm-2">
					<!-- <button type="button" class="btn btn-sm btn-danger" onclick="deleteData()">Hapus Data Q1-Q4</button> -->
					<a href="<?= site_url('dashboard/delete_data') ?>"><button class="btn btn-sm btn-danger">Hapus Data Q1-Q4</button></a>
				</div>
			</div>
		</div>
	</div>

	<div class="content">
		<div class="container-fluid">
			<div class="row">
				<div class="col-md-8">
					<div class="chart-container">
						<canvas id="myChart"></canvas>
					</div>
				</div>
				<div class="col-md-4">
					<ul id="paymentMethods" style="padding-top: 40%;">
						<li>List Metode Pembayaran Kuartal I</li>
						<li>List Metode Pembayaran Kuartal II</li>
						<li>List Metode Pembayaran Kuartal III</li>
						<li>List Metode Pembayaran Kuartal IV</li>
					</ul>
				</div>
			</div>
		</div>
	</div>
</div>

<div id="quarterModal" class="modal">
	<div class="modal-content">
		<span class="close" onclick="closeModal()">&times;</span>
		<h2 id="modalQuarter">Detail Kriteria</h2>
		<ul id="modalPaymentMethods"></ul>
		<div class="row">
			<div class="col-12">
				<!-- Tabel Kemudahan -->
				<div class="card">
					<div class="card-header">Kemudahan</div>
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
							<tbody></tbody>
						</table>
					</div>
				</div>
				<!-- Tabel Keamanan -->
				<div class="card">
					<div class="card-header">Keamanan</div>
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
							<tbody></tbody>
						</table>
					</div>
				</div>
				<!-- Tabel Kenyamanan -->
				<div class="card">
					<div class="card-header">Kenyamanan</div>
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
							<tbody></tbody>
						</table>
					</div>
				</div>
				<!-- Tabel Keuntungan -->
				<div class="card">
					<div class="card-header">Keuntungan</div>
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
							<tbody></tbody>
						</table>
					</div>
				</div>
				<!-- Tabel Dukungan Masalah -->
				<div class="card">
					<div class="card-header">Dukungan Masalah</div>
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
							<tbody></tbody>
						</table>
					</div>
				</div>
				<!-- Tabel Kecepatan -->
				<div class="card">
					<div class="card-header">Kecepatan</div>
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
							<tbody></tbody>
						</table>
					</div>
				</div>
				<!-- Tabel Keakuratan -->
				<div class="card">
					<div class="card-header">Keakuratan</div>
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
							<tbody></tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
<script>
	document.addEventListener("DOMContentLoaded", function() {
		// Fungsi untuk mendapatkan nama kriteria berdasarkan ID
		function getKriteriaName(kriteriaId) {
			switch (kriteriaId) {
				case 1:
					return 'Kemudahan';
				case 2:
					return 'Keamanan';
				case 3:
					return 'Kenyamanan';
				case 4:
					return 'Keuntungan';
				case 5:
					return 'Dukungan Masalah';
				case 6:
					return 'Kecepatan';
				case 7:
					return 'Keakuratan';
				default:
					return '';
			}
		}

		function updateTables(quarter) {
			document.getElementById('modalQuarter').textContent = quarter; // Update judul modal

			// Array untuk menyimpan Promise dari setiap fetch
			const fetchPromises = [];

			// Loop melalui semua kriteria (1 hingga 7)
			for (let kriteriaId = 1; kriteriaId <= 7; kriteriaId++) {
				fetchPromises.push(
					fetch(`<?= base_url() ?>dashboard/get${getKriteriaName(kriteriaId)}/${quarter}`)
					.then(response => {
						if (!response.ok) {
							throw new Error('Network response was not ok');
						}
						return response.json();
					})
					.then(data => {
						const tbody = document.querySelector(`#table-${getKriteriaName(kriteriaId).toLowerCase()} tbody`);
						tbody.innerHTML = ''; // Kosongkan isi tabel

						// Pengisian tabel berdasarkan data yang diterima
						data.forEach((row, index) => {
							const tableRow = `<tr><td>${index + 1}</td><td>${row.nama_alternatif}</td><td>${row.nama_kriteria}</td><td>${row.rata_rata}</td></tr>`;
							tbody.innerHTML += tableRow;
						});
					})
					.catch(error => console.error('Error fetching data:', error))
				);
			}

			// Tunggu semua Promise selesai
			Promise.all(fetchPromises)
				.then(() => {
					document.getElementById('quarterModal').style.display = 'block'; // Tampilkan modal setelah semua data diambil
				});
		}


		const data = {
			labels: ['Q1', 'Q2', 'Q3', 'Q4'],
			datasets: [{
				label: 'My Pie Chart',
				data: [25, 25, 25, 25],
				backgroundColor: [
					'rgba(255, 99, 132, 0.2)',
					'rgba(54, 162, 235, 0.2)',
					'rgba(255, 206, 86, 0.2)',
					'rgba(75, 192, 192, 0.2)'
				],
				borderColor: [
					'rgba(255, 99, 132, 1)',
					'rgba(54, 162, 235, 1)',
					'rgba(255, 206, 86, 1)',
					'rgba(75, 192, 192, 1)'
				],
				borderWidth: 1
			}]
		};

		const config = {
			type: 'pie',
			data: data,
			options: {
				responsive: true,
				onClick: (event) => {
					const points = myPieChart.getElementsAtEventForMode(event, 'nearest', {
						intersect: true
					}, false);
					if (points.length) {
						const firstPoint = points[0];
						const label = myPieChart.data.labels[firstPoint.index];
						updateTables(label, firstPoint.index + 1); // Menggunakan index untuk menentukan kriteriaId
					}
				}
			}
		};

		const canvas = document.getElementById('myChart');
		const ctx = canvas.getContext('2d');
		const myPieChart = new Chart(ctx, config);

		// Fungsi untuk menutup modal
		window.closeModal = function() {
			document.getElementById('quarterModal').style.display = 'none';
		};
	});
</script>
