<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ranking extends CI_Controller
{

	private $module = "ranking/";

	public $title = "Halaman Ranking";
	function __construct()
	{
		parent::__construct();
		$this->load->model('builder/m_global', 'mg');
	}

	public function index()
	{
		$data['title'] = 'Ranking';
		$data['module'] = $this->module;

		$data['page'] = 'ranking/index';
		$this->load->view('struktur/master_template', $data);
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
