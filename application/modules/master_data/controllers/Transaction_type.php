<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Transaction_type extends CI_Controller
{

    public $title = "Jenis Transaksi";
    public $table = "transaction_type";

    public function __construct()
    {
        parent::__construct();
        $this->load->model('builder/m_global', 'mg');
    }

    public function index()
    {
        $data['title'] = $this->title;
        $data['plugins'] = array('datatables');

        $data['page'] = 'master_data/transaction_type/list';
        $this->load->view('struktur/master_template', $data);
    }

    public function get_table()
    {
        $select = array(
            "code",
            "name",
            "status"
        );
        $where = array(
            "status" => 1
        );

        $table_config = array(
            "table" => $this->table,
            "select" => $select,
            "where" => $where
        );

        $list = $this->mg->get_all($table_config);
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $d) {
            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $d->code;
            $row[] = $d->name;
            $row[] = ($d->status == 1 ? "Aktif" : "Nonaktif");
            $row[] = "action_here";

            $data[] = $row;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->mg->count_all($table_config),
            "recordsFiltered" => $this->mg->count_filtered($table_config),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }
}
