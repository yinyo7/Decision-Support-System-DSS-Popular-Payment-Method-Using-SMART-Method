<?php

class M_laporan extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
	}
	
	function get_data_kemudahan()
	{
		$query = $this->db->query("SELECT a.nama_alternatif, k.nama_kriteria, AVG(p.nilai) AS rata_rata FROM m_alternatif a JOIN t_penilaian p ON a.id = p.id_alternatif JOIN m_kriteria k ON p.id_kriteria = k.id WHERE p.id_kriteria = 1 GROUP BY a.nama_alternatif, k.nama_kriteria ORDER BY rata_rata DESC");
		return $query->result();
	}

	function get_data_keamanan()
	{
		$query = $this->db->query("SELECT a.nama_alternatif, k.nama_kriteria, AVG(p.nilai) AS rata_rata FROM m_alternatif a JOIN t_penilaian p ON a.id = p.id_alternatif JOIN m_kriteria k ON p.id_kriteria = k.id WHERE p.id_kriteria = 2 GROUP BY a.nama_alternatif, k.nama_kriteria ORDER BY rata_rata DESC");
		return $query->result();
	}

	function get_data_kenyamanan()
	{
		$query = $this->db->query("SELECT a.nama_alternatif, k.nama_kriteria, AVG(p.nilai) AS rata_rata FROM m_alternatif a JOIN t_penilaian p ON a.id = p.id_alternatif JOIN m_kriteria k ON p.id_kriteria = k.id WHERE p.id_kriteria = 3 GROUP BY a.nama_alternatif, k.nama_kriteria ORDER BY rata_rata DESC");
		return $query->result();
	}

	function get_data_keuntungan()
	{
		$query = $this->db->query("SELECT a.nama_alternatif, k.nama_kriteria, AVG(p.nilai) AS rata_rata FROM m_alternatif a JOIN t_penilaian p ON a.id = p.id_alternatif JOIN m_kriteria k ON p.id_kriteria = k.id WHERE p.id_kriteria = 4 GROUP BY a.nama_alternatif, k.nama_kriteria ORDER BY rata_rata DESC");
		return $query->result();
	}

	function get_data_dukungan()
	{
		$query = $this->db->query("SELECT a.nama_alternatif, k.nama_kriteria, AVG(p.nilai) AS rata_rata FROM m_alternatif a JOIN t_penilaian p ON a.id = p.id_alternatif JOIN m_kriteria k ON p.id_kriteria = k.id WHERE p.id_kriteria = 5 GROUP BY a.nama_alternatif, k.nama_kriteria ORDER BY rata_rata DESC");
		return $query->result();
	}

	function get_data_kecepatan()
	{
		$query = $this->db->query("SELECT a.nama_alternatif, k.nama_kriteria, AVG(p.nilai) AS rata_rata FROM m_alternatif a JOIN t_penilaian p ON a.id = p.id_alternatif JOIN m_kriteria k ON p.id_kriteria = k.id WHERE p.id_kriteria = 6 GROUP BY a.nama_alternatif, k.nama_kriteria ORDER BY rata_rata DESC");
		return $query->result();
	}

	function get_data_keakuratan()
	{
		$query = $this->db->query("SELECT a.nama_alternatif, k.nama_kriteria, AVG(p.nilai) AS rata_rata FROM m_alternatif a JOIN t_penilaian p ON a.id = p.id_alternatif JOIN m_kriteria k ON p.id_kriteria = k.id WHERE p.id_kriteria = 7 GROUP BY a.nama_alternatif, k.nama_kriteria ORDER BY rata_rata DESC");
		return $query->result();
	}

	function get_data_alternatif()
	{
		$query = $this->db->query("SELECT a.nama_alternatif, ROUND( ( AVG(CASE WHEN p.id_kriteria = 1 THEN p.nilai END) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 1) ) / ( (SELECT MAX(nilai) FROM t_penilaian WHERE id_kriteria = 1) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 1) ) , 2) AS C1, ROUND( ( AVG(CASE WHEN p.id_kriteria = 2 THEN p.nilai END) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 2) ) / ( (SELECT MAX(nilai) FROM t_penilaian WHERE id_kriteria = 2) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 2) ) , 2) AS C2, ROUND( ( AVG(CASE WHEN p.id_kriteria = 3 THEN p.nilai END) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 3) ) / ( (SELECT MAX(nilai) FROM t_penilaian WHERE id_kriteria = 3) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 3) ) , 2) AS C3, ROUND( ( AVG(CASE WHEN p.id_kriteria = 4 THEN p.nilai END) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 4) ) / ( (SELECT MAX(nilai) FROM t_penilaian WHERE id_kriteria = 4) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 4) ) , 2) AS C4, ROUND( ( AVG(CASE WHEN p.id_kriteria = 5 THEN p.nilai END) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 5) ) / ( (SELECT MAX(nilai) FROM t_penilaian WHERE id_kriteria = 5) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 5) ) , 2) AS C5, ROUND( ( AVG(CASE WHEN p.id_kriteria = 6 THEN p.nilai END) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 6) ) / ( (SELECT MAX(nilai) FROM t_penilaian WHERE id_kriteria = 6) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 6) ) , 2) AS C6, ROUND( ( AVG(CASE WHEN p.id_kriteria = 7 THEN p.nilai END) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 7) ) / ( (SELECT MAX(nilai) FROM t_penilaian WHERE id_kriteria = 7) - (SELECT MIN(nilai) FROM t_penilaian WHERE id_kriteria = 7) ) , 2) AS C7 FROM m_alternatif a JOIN t_penilaian p ON a.id = p.id_alternatif GROUP BY a.nama_alternatif ORDER BY a.id");
		return $query->result();
	}

	function get_kuartal()
	{
		$query = $this->db->query("SELECT kuartal_penilaian FROM t_penilaian GROUP BY kuartal_penilaian");
		return $query->row();
	}
}
