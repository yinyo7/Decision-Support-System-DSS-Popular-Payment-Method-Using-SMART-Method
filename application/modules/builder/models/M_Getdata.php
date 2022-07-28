<?php

class M_getdata extends CI_Model
{

    function get_jenis_transaksi_detail($transaction_code = "")
    {
        $this->db->select('*');
        $this->db->from('transaction_type_detail');

        ($transaction_code != "" ? $this->db->where('transaction_code', $transaction_code) : "");

        $this->db->order_by('code', 'ASC');

        return $this->db->get();
    }

    function get_anggota($anggota_id = "")
    {
        $this->db->select('*');
        $this->db->from('anggota');

        ($anggota_id != "" ? $this->db->where('id', $anggota_id) : "");

        $this->db->order_by('nama', 'ASC');

        return $this->db->get();
    }

    // Fetch users
    function getAnggota($searchTerm = "", $selected = "")
    {
        // Fetch users
        $this->db->select('id, no_anggota, nama');
        $this->db->where("(no_anggota like '%" . $searchTerm . "%' OR nama like '%" . $searchTerm . "%')");
        ($selected != "" ? $this->db->or_where("no_anggota", $selected) : "");
        $this->db->order_by('nama', 'asc');
        $this->db->limit(20);
        $fetched_records = $this->db->get('anggota');
        $users = $fetched_records->result_array();

        // Initialize Array with fetched data
        $data = array();
        foreach ($users as $user) {
            $data[] = array("id" => $user['no_anggota'], "text" => $user['no_anggota'] . ' - ' . $user['nama']);
        }
        return $data;
    }

    function get_status_pegawai($code = "")
    {
        $this->db->select('*');
        $this->db->from('tbl_status_pegawai');
        $this->db->where('status', 1);

        ($code != "" ? $this->db->where('code', $code) : "");

        return $this->db->get();
    }

    function get_eselon1($where = array())
    {
        $this->db->select('*');
        $this->db->from('tbl_eselon1');
        $this->db->where('status', 1);

        if (!empty($where)) {
            foreach ($where as $f => $v) {
                $this->db->where($f, $v);
            }
        }

        return $this->db->get();
    }

    function get_eselon2($where = array())
    {
        $this->db->select('*');
        $this->db->from('tbl_eselon2');
        $this->db->where('status', 1);

        if (!empty($where)) {
            foreach ($where as $f => $v) {
                $this->db->where($f, $v);
            }
        }

        return $this->db->get();
    }

    function get_jabatan($code = "")
    {
        $this->db->select('*');
        $this->db->from('tbl_jabatan');
        $this->db->where('status', 1);

        ($code != "" ? $this->db->where('code', $code) : "");

        return $this->db->get();
    }

    function get_golongan($id = "")
    {
        $this->db->select('*');
        $this->db->from('tbl_golongan');
        $this->db->where('status', 1);

        ($id != "" ? $this->db->where('id', $id) : "");

        return $this->db->get();
    }
}
