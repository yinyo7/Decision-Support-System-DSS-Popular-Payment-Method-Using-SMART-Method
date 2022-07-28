<?php

    class M_transaksi extends CI_Model {

        private $table = "tran";

        function getTransaction($id) {
            $this->db->select('
                t.*,
                ts.amount,
                a.nama as nama_anggota
            ');
            $this->db->from('transactions t');
            $this->db->join('transactions_saving ts', 'ts.transaction_id = t.id');
            $this->db->join('anggota a', 'a.no_anggota = t.no_anggota');
            $this->db->where('t.id', $id);

            return $this->db->get();
        }

    }
