<?php
defined('BASEPATH') or exit('No direct script access allowed');

// Load PhpSpreadsheet
require FCPATH . 'vendor/autoload.php';
// Namespace
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\Csv;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Reader\Xls;


class Data_penilaian extends CI_Controller
{

	private $module = "data_penilaian/";

	public $title = "Halaman Penilaian";
	function __construct()
	{
		parent::__construct();
		$this->load->model('builder/m_global', 'mg');
	}

	public function index()
	{
		$data['title'] = 'Data Penilaian';
		$data['module'] = $this->module;

		$data['page'] = 'data_penilaian/index';
		$this->load->view('struktur/master_template', $data);
	}

	public function get_table()
	{
		$select = array(
			"a.id",
			"a.kuartal_penilaian",
			"b.nama_alternatif",
			"c.nama_kriteria",
			"a.nilai"
		);
		$order = array(
			null,
			"a.kuartal_penilaian"
		);
		$join = array(
			array(
				"table" => "m_alternatif b",
				"clause" => "b.id = a.id_alternatif",
				"type" => "left"
			),
			array(
				"table" => "m_kriteria c",
				"clause" => "c.id = a.id_kriteria",
				"type" => "left"
			)
		);

		$table_config = array(
			"table" => "t_penilaian a",
			"select" => $select,
			"order" => $order,
			"join" => $join
		);

		$list = $this->mg->get_all($table_config);
		$data = array();
		$no = $_POST['start'];
		foreach ($list as $d) {
			$no++;
			$row = array();

			$btn = '
				<a href="' . site_url('data_penilaian/edit/' . $d->id) . '" class="btn btn-sm btn-info"><i class="fas fa-edit"></i></a>
            	<button type="button" class="btn btn-sm btn-danger" onclick="deleteData(' . $d->id . ');"><i class="fas fa-trash"></i></button>
			';

			$row[] = $no;
			$row[] = $d->kuartal_penilaian;
			$row[] = $d->nama_alternatif;
			$row[] = $d->nama_kriteria;
			$row[] = $d->nilai;
			$row[] = $btn;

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

	public function form()
	{
		$data['title'] = $this->title;
		$data['module'] = $this->module;
		$data['plugins'] = array('datatables');

		$data['page'] = 'data_penilaian/form';
		$this->load->view('struktur/master_template', $data);
	}

	function save()
	{
		$input = $this->input->post();

		$kuartal_penilaian = $input['kuartal_penilaian'];
		$id_alternatif = $input['id_alternatif'];
		$id_kriteria = $input['id_kriteria'];
		$nilai = $input['nilai'];

		$data['kuartal_penilaian'] = $kuartal_penilaian;
		$data['id_alternatif'] = $id_alternatif;
		$data['id_kriteria'] = $id_kriteria;
		$data['nilai'] = $nilai;

		$this->db->insert("t_penilaian", $data);

		$this->session->set_flashdata('info_title', 'Data user berhasil disimpan');
		$this->session->set_flashdata('info_type', 'success');

		redirect(site_url('data_penilaian'));
	}

	function edit($id = "")
	{
		$row = $this->db->query("SELECT * FROM t_penilaian WHERE id = $id")->row();

		// Page Setting
		$a['row'] = $row;
		$a['title'] = $this->title;

		// Template
		$a['page'] = 'data_penilaian/manage';
		$this->load->view('struktur/master_template', $a);
	}

	function update()
	{
		$input = $this->input->post();

		$id = $input['id'];
		$kuartal_penilaian = $input['kuartal_penilaian'];
		$id_alternatif = $input['id_alternatif'];
		$id_kriteria = $input['id_kriteria'];
		$nilai = $input['nilai'];

		$data['kuartal_penilaian'] = $kuartal_penilaian;
		$data['id_alternatif'] = $id_alternatif;
		$data['id_kriteria'] = $id_kriteria;
		$data['nilai'] = $nilai;

		$this->db->where('id', $id);
		$this->db->update("m_kriteria", $data);

		$this->session->set_flashdata('info_title', 'Data user berhasil diupdate');
		$this->session->set_flashdata('info_type', 'success');

		redirect(site_url('data_penilaian'));
	}

	public function delete_data()
	{
		$id = $this->input->post('id');

		$this->db->where('id', $id);
		$this->db->delete('t_penilaian');
	}

	// public function upload()
	// {
	// 	// Load library
	// 	$this->load->library('upload');

	// 	// Configure upload
	// 	$config['upload_path'] = FCPATH . 'assets/dist/uploads/';
	// 	$config['allowed_types'] = 'xls|xlsx|csv';
	// 	$this->upload->initialize($config);

	// 	if (!$this->upload->do_upload('file')) {
	// 		$error = $this->upload->display_errors();
	// 		$this->session->set_flashdata('error', $error);
	// 		print($error);
	// 		// redirect('Data_penilaian/form');
	// 	} else {
	// 		$file_data = $this->upload->data();
	// 		// $this->load->library('excel');
	// 		require_once APPPATH . 'vendor/phpoffice/PHPExcel/Classes/PHPExcel.php';

	// 		// Read the Excel file
	// 		$spreadsheet = IOFactory::load($file_data['full_path']);
	// 		$sheetData = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

	// 		// Insert data into the database
	// 		foreach ($sheetData as $row) {
	// 			$data = [
	// 				'kuartal_penilaian' => $row['A'],
	// 				'id_alternatif' => $row['B'],
	// 				'id_kriteria' => $row['C'],
	// 				'nilai' => $row['D']
	// 			];
	// 			$this->db->insert('t_penilaian1', $data);
	// 		}

	// 		// Redirect with success message
	// 		$this->session->set_flashdata('success', 'Data uploaded successfully!');
	// 		// redirect('Data_penilaian/index');
	// 	}
	// }

	public function upload()
	{
		// Load library CI3
		$this->load->library('upload');
	
		// Konfigurasi upload
		$config['upload_path'] = FCPATH . 'assets/dist/uploads/';
		$config['allowed_types'] = 'xls|xlsx|csv';
		$config['encrypt_name'] = TRUE;
		$this->upload->initialize($config);
	
		if (!$this->upload->do_upload('file')) {
			$error = $this->upload->display_errors();
			$this->session->set_flashdata('error', $error);
			echo $error;
		} else {
			require_once FCPATH . 'vendor/autoload.php';
			$file_data = $this->upload->data();
			$filePath = $file_data['full_path'];
			$extension = pathinfo($filePath, PATHINFO_EXTENSION);
	
			switch ($extension) {
				case 'csv':
					$reader = new Csv();
					break;
				case 'xls':
					$reader = new Xls();
					break;
				case 'xlsx':
					$reader = new Xlsx();
					break;
				default:
					$this->session->set_flashdata('error', 'Unsupported file format');
					redirect('Data_penilaian/form');
					return;
			}
	
			try {
				$spreadsheet = $reader->load($filePath);
				$sheetData = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
	
				// Lewatin header (baris pertama)
				$first = true;
				foreach ($sheetData as $row) {
					if ($first) {
						$first = false;
						continue;
					}
	
					$data = [
						'kuartal_penilaian' => $row['A'],
						'id_alternatif' => $row['B'],
						'id_kriteria' => $row['C'],
						'nilai' => $row['D']
					];
					$this->db->insert('t_penilaian', $data);
				}
	
				$this->session->set_flashdata('success', 'Upload sukses!');
				redirect('Data_penilaian/index');
			} catch (\PhpOffice\PhpSpreadsheet\Reader\Exception $e) {
				$this->session->set_flashdata('error', 'Gagal membaca file: ' . $e->getMessage());
				redirect('Data_penilaian/form');
			}
		}
	}
	
	


	public function bulk()
	{
		$data['title'] = $this->title;
		$data['module'] = $this->module;
		$data['plugins'] = array('datatables');

		$data['page'] = 'data_penilaian/bulk';
		$this->load->view('struktur/master_template', $data);
	}
}
