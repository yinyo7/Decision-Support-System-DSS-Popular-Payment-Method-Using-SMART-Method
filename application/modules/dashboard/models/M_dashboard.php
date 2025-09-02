<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_dashboard extends CI_Model
{
	public function get_data()
	{
		$this->db->select('*, AVG(p.nilai) as rata_rata');
		$this->db->from('m_alternatif a');
		$this->db->join('t_penilaian p', 'a.id = p.id_alternatif');
		$this->db->group_by('a.nama_alternatif');
		$query = $this->db->get();

		$data = [];
		foreach ($query->result() as $row) {
			$data[$row->kuartal_penilaian][] = $row->nama_alternatif;
		}
		return $data;
	}
}
