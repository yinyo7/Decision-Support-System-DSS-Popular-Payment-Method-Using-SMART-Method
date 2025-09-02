<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Subkriteria extends CI_Controller
{

	private $module = "subkriteria/";

	public $title = "Halaman Sub-kriteria";
	function __construct()
	{
		parent::__construct();
		$this->load->model('builder/m_global', 'mg');
	}

	public function index()
	{
		$data['title'] = 'Sub Kriteria';
		$data['module'] = $this->module;

		$data['page'] = 'subkriteria/index';
		$this->load->view('struktur/master_template', $data);
	}

	public function get_table()
	{
		$select = array(
			"a.id",
			"a.id_kriteria",
			"b.nama_kriteria",
			"a.nama_subkriteria",
			"a.nilai"
		);
		$order = array(
			null,
			"b.nama_kriteria",
			"a.nama_subkriteria",
			"a.nilai",
		);
		$join = array(
			array(
				"table" => "m_kriteria b",
				"clause" => "a.id_kriteria = b.id",
				"type" => "left"
			)
		);
		$group_by = array(
			"b.nama_kriteria"
		);
		$table_config = array(
			"table" => "m_subkriteria a",
			"select" => $select,
			"order" => $order,
			"join" => $join,
			"group_by" => $group_by
		);

		$list = $this->mg->get_all($table_config);
		$data = array();
		$no = $_POST['start'];
		foreach ($list as $d) {
			$no++;
			$row = array();

			$query = $this->db->query("SELECT * FROM m_subkriteria WHERE id_kriteria = $d->id_kriteria")->result();
			$sub_kriteria = array();

			$row[] = $no;
			$row[] = $d->nama_kriteria;

			// Loop untuk sub-kriteria
			foreach ($query as $q) {
				$sub_kriteria[] = "" . $q->nama_subkriteria . " (" . $d->nilai . ")<pre style='display: inline;'>\t</pre> " . " <a href='" . site_url('subkriteria/edit/' . $q->id) . "' class='btn btn-sm mb-4' style='background-color: transparent; border-color: #ccc;'><i class='fas fa-edit'></i></a>
																<button type='button' class='btn btn-sm btn-danger mb-4' onclick='deleteData(" . $q->id . ");'><i class='fas fa-trash'></i></button>";
			}

			// Gabungkan sub-kriteria menjadi string
			$row[] = implode("<br>", $sub_kriteria);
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

		$data['page'] = 'subkriteria/form';
		$this->load->view('struktur/master_template', $data);
	}

	function save()
	{
		$input = $this->input->post();

		$id_kriteria = $input['id_kriteria'];
		$nama_subkriteria = $input['nama_subkriteria'];
		$nilai = $input['nilai'];

		$data['id_kriteria'] = $id_kriteria;
		$data['nama_subkriteria'] = $nama_subkriteria;
		$data['nilai'] = $nilai;

		$this->db->insert("m_subkriteria", $data);

		$this->session->set_flashdata('info_title', 'Data user berhasil disimpan');
		$this->session->set_flashdata('info_type', 'success');

		redirect(site_url('subkriteria'));
	}

	function edit($id = "")
	{
		$row = $this->db->query("SELECT * FROM m_subkriteria WHERE id = $id")->row();

		// Page Setting
		$a['row'] = $row;
		$a['title'] = $this->title;

		// Template
		$a['page'] = 'subkriteria/manage';
		$this->load->view('struktur/master_template', $a);
	}

	function update()
	{
		$input = $this->input->post();

		$id = $input['id'];
		$id_kriteria = $input['id_kriteria'];
		$nama_subkriteria = $input['nama_subkriteria'];
		$nilai = $input['nilai'];

		$data['id_kriteria'] = $id_kriteria;
		$data['nama_subkriteria'] = $nama_subkriteria;
		$data['nilai'] = $nilai;

		$this->db->where('id', $id);
		$this->db->update("m_subkriteria", $data);

		$this->session->set_flashdata('info_title', 'Data user berhasil diupdate');
		$this->session->set_flashdata('info_type', 'success');

		redirect(site_url('subkriteria'));
	}

	public function delete_data()
	{
		$id = $this->input->post('id');

		$this->db->where('id', $id);
		$this->db->delete('m_subkriteria');
	}
}
