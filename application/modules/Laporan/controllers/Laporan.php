<?php
defined('BASEPATH') or exit('No direct script access allowed');

require 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

class Laporan extends CI_Controller
{

	private $module = "laporan/";

	public $title = "Halaman Laporan";
	function __construct()
	{
		parent::__construct();
		$this->load->model('builder/m_global', 'mg');
		$this->load->model('m_laporan', 'm_laporan');
	}

	public function index()
	{
		$data['title'] = 'Laporan';
		$data['module'] = $this->module;

		$data['page'] = 'laporan/index';
		$this->load->view('struktur/master_template', $data);
	}

	public function print_pdf()
	{
		$data['alternatif'] = $this->m_laporan->get_data_alternatif();
		$data['kuartal'] = $this->m_laporan->get_kuartal();
		$html = $this->load->view('print', $data, true);
	
		require_once 'vendor/autoload.php';
		$dompdf = new Dompdf();
		$dompdf->loadHtml($html);

		$dompdf->setPaper('A4', 'portrait');

		$dompdf->render();

		$dompdf->stream("file_name.pdf", array("Attachment" => 0));
	}

	public function get_table_kemudahan()
	{
		$select = array(
			"a.id",
			"a.kuartal_penilaian",
			"a.nilai"
		);
		$order = array(
			null,
			"a.kuartal_penilaian",
			"a.nilai"
		);

		$where = array(
			"a.id_kriteria" => 1
		);

		$table_config = array(
			"table" => "t_penilaian a",
			"select" => $select,
			"order" => $order,
			"where" => $where
		);

		$list = $this->mg->get_all($table_config);
		$data = array();
		$no = $_POST['start'];
		foreach ($list as $d) {
			$no++;
			$row = array();

			$row[] = $no;
			$row[] = $d->kuartal_penilaian;
			$row[] = $d->nilai;

			$data[] = $row;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->mg->count_all($table_config),
			"recordsFiltered" => $this->mg->count_filtered($table_config),
			"data" => $data,
		);
		echo json_encode($output);
	}
}
