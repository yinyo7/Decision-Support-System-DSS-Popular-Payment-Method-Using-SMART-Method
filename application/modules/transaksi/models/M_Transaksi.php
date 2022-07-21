<?php

    class M_transaksi extends CI_Model {

        private $table = "tran";

        function getTransaction($id) {
            $this->db->select('
                a.*,
                ts.amount
            ');
            $this->db->from('transactions a');
            $this->db->join('transactions_saving ts', 'ts.transaction_id = a.id');
            $this->db->where('a.id', $id);

            return $this->db->get();
        }

    }
