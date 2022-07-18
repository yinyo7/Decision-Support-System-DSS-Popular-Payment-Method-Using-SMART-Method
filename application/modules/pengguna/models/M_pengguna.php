<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_pengguna extends CI_Model
{
    function get_data()
    { //ambil data kategori dari table kategori
        $hsl = $this->db->get('tbl_user');
        return $hsl;
    }

    function update($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update('tbl_user', $data);
        return TRUE;
    }

    function delete($table, $where)
    {
        $this->db->where($where);
        $this->db->delete($table);
    }
}
