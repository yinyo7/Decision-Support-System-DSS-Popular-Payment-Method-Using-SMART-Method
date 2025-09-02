<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kriteria extends CI_Controller
{

	private $module = "kriteria/";

	public $title = "Halaman Kriteria";
	function __construct()
	{
		parent::__construct();
		$this->load->model('builder/m_global', 'mg');
	}

	public function index()
	{
		$data['title'] = 'Kriteria';
		$data['module'] = $this->module;

		$data['page'] = 'kriteria/index';
		$this->load->view('struktur/master_template', $data);
	}

	public function get_table()
	{
		$select = array(
			"a.id",
			"a.nama_kriteria",
			"a.bobot",
			"a.normalisasi"
		);
		$order = array(
			null,
			"a.nama_kriteria",
			"a.bobot",
		);

		$table_config = array(
			"table" => "m_kriteria a",
			"select" => $select,
			"order" => $order
		);

		$list = $this->mg->get_all($table_config);
		$data = array();
		$no = $_POST['start'];
		foreach ($list as $d) {
			$no++;
			$row = array();

			$btn = '
				<a href="' . site_url('kriteria/edit/' . $d->id) . '" class="btn btn-sm btn-info"><i class="fas fa-edit"></i></a>
            	<button type="button" class="btn btn-sm btn-danger" onclick="deleteData(' . $d->id . ');"><i class="fas fa-trash"></i></button>
			';

			$row[] = $no;
			$row[] = $d->nama_kriteria;
			$row[] = $d->bobot;
			$row[] = $d->normalisasi;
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

		$data['page'] = 'kriteria/form';
		$this->load->view('struktur/master_template', $data);
	}

	function save()
	{
		$input = $this->input->post();

		$nama_kriteria = $input['nama_kriteria'];
		$bobot = $input['bobot'];
		$normalisasi = $input['normalisasi'];

		$data['nama_kriteria'] = $nama_kriteria;
		$data['bobot'] = $bobot;
		$data['normalisasi'] = $normalisasi;

		$this->db->insert("m_kriteria", $data);

		$this->session->set_flashdata('info_title', 'Data user berhasil disimpan');
		$this->session->set_flashdata('info_type', 'success');

		redirect(site_url('kriteria'));
	}

	function edit($id = "")
	{
		$row = $this->db->query("SELECT * FROM m_kriteria WHERE id = $id")->row();

		// Page Setting
		$a['row'] = $row;
		$a['title'] = $this->title;

		// Template
		$a['page'] = 'kriteria/manage';
		$this->load->view('struktur/master_template', $a);
	}

	function update()
	{
		$input = $this->input->post();

		$id = $input['id'];
		$nama_kriteria = $input['nama_kriteria'];
		$bobot = $input['bobot'];
		$normalisasi = $input['normalisasi'];

		$data['nama_kriteria'] = $nama_kriteria;
		$data['bobot'] = $bobot;
		$data['normalisasi'] = $normalisasi;

		$this->db->where('id', $id);
		$this->db->update("m_kriteria", $data);

		$this->session->set_flashdata('info_title', 'Data user berhasil diupdate');
		$this->session->set_flashdata('info_type', 'success');

		redirect(site_url('kriteria'));
	}

	public function delete_data()
	{
		$id = $this->input->post('id');

		$this->db->where('id', $id);
		$this->db->delete('m_kriteria');
	}
}
