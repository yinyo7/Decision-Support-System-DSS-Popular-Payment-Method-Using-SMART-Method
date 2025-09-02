<?php

class Dashboard extends CI_Controller
{

	private $title = "Dashboard";
	private $module = "dashboard/";

	public function __construct()
	{
		parent::__construct();

		$this->load->model('builder/m_global', 'mg');
		$this->load->model('m_dashboard', 'm_dashboard');
	}

	public function index()
	{
		$data['title'] = $this->title;
		$data['module'] = $this->module;
		$data['plugins'] = array('datatables');

		$data['page'] = 'dashboard/index';
		$this->load->view('struktur/master_template', $data);
	}

	public function fetch_data()
	{
		$kriteria = $this->input->get('kriteria');
		$quarter = $this->input->get('quarter');
		$data = $this->db->query("SELECT a.nama_alternatif, k.nama_kriteria, AVG(p.nilai) AS rata_rata 
			FROM m_alternatif a 
			JOIN t_penilaian p ON a.id = p.id_alternatif 
			JOIN m_kriteria k ON p.id_kriteria = k.id 
			WHERE p.id_kriteria = ? AND p.kuartal_penilaian = ? 
			GROUP BY a.nama_alternatif, k.nama_kriteria", [$kriteria, $quarter])->result();

		echo json_encode($data);
	}


	public function delete_data()
	{
		$this->db->truncate('t_penilaian');
		redirect(site_url('dashboard'));
	}

	public function getKemudahan($quarter)
	{
		return $this->getDataByKriteria(1, $quarter);
	}

	public function getKeamanan($quarter)
	{
		return $this->getDataByKriteria(2, $quarter);
	}

	public function getKenyamanan($quarter)
	{
		return $this->getDataByKriteria(3, $quarter);
	}

	public function getKeuntungan($quarter)
	{
		return $this->getDataByKriteria(4, $quarter);
	}

	public function getDukunganMasalah($quarter)
	{
		return $this->getDataByKriteria(5, $quarter);
	}

	public function getKecepatan($quarter)
	{
		return $this->getDataByKriteria(6, $quarter);
	}

	public function getKeakuratan($quarter)
	{
		return $this->getDataByKriteria(7, $quarter);
	}

	// Fungsi pembantu untuk mengambil data
	private function getDataByKriteria($kriteriaId, $quarter)
	{
		$this->db->select('a.nama_alternatif, k.nama_kriteria, AVG(p.nilai) AS rata_rata');
		$this->db->from('m_alternatif a');
		$this->db->join('t_penilaian p', 'a.id = p.id_alternatif');
		$this->db->join('m_kriteria k', 'p.id_kriteria = k.id');
		$this->db->where('p.id_kriteria', $kriteriaId);
		$this->db->where('p.kuartal_penilaian', $quarter);
		$this->db->group_by('a.nama_alternatif, k.nama_kriteria');
		$this->db->order_by('rata_rata', 'DESC');
		$data = $this->db->get()->result_array();

		echo json_encode($data);
	}
}
