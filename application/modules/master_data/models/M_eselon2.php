<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_eselon2 extends CI_Model
{
    function get_data()
    { //ambil data kategori dari table kategori
        $hsl = $this->db->get('tbl_eselon2');
        // $this->db->join('tbl_eselon1', 'tbl_eselon1.code = tbl_eselon2.eselon1_code');
        return $hsl;
    }

    public function data_join()
    {
        $this->db->select('e2.code, e2.eselon2_name, e2.status, e2.eselon1_code');
        $this->db->from('tbl_eselon2 e2');
        $this->db->join('tbl_eselon1 e1', 'e1.code = e2.eselon1_code');
        $query = $this->db->get();
        return $query;
    }

    function update($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update('tbl_eselon2', $data);
        return TRUE;
    }

    function delete($table, $where)
    {
        $this->db->where($where);
        $this->db->delete($table);
    }
}
