<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_daftar_perkiraan extends CI_Model
{
    function get_data()
    { //ambil data kategori dari table kategori
        $hsl = $this->db->get('tbl_perkiraan4');
        return $hsl;
    }

    function update($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update('tbl_perkiraan4', $data);
        return TRUE;
    }

    function delete($table, $where)
    {
        $this->db->where($where);
        $this->db->delete($table);
    }
}
