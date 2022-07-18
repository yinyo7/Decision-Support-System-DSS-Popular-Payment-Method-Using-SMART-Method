<?php

class Getdata extends CI_Model
{

    function select_jenis_transaksi_detail($transaction_code = "")
    {
        $this->db->select('*');
        $this->db->from('transaction_type_detail');

        ($transaction_code != "" ? $this->db->where('transaction_code', $transaction_code) : "");

        $this->db->order_by('code', 'ASC');

        return $this->db->get();
    }
}
