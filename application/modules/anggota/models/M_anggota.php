<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_anggota extends CI_Model
{
    private $table = "anggota";

    function get_anggota($id = "")
    {
        $this->db->select('*');
        $this->db->from($this->table);
        ($id != "" ? $this->db->where('id', $id) : "");

        return $this->db->get();
    }
}
