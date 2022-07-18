<?php

class Simpanan extends CI_Controller
{

    public $title = "Simpanan";
    public $table = "transactions_saving";
    public $module = "transaksi/simpanan/";

    public function __construct()
    {
        parent::__construct();

        $this->load->model('builder/m_global', 'mg');
    }

    function index()
    {
        $a['title'] = $this->title;
        $a['module'] = $this->module;
        $a['plugins'] = array('datatables');

        $a['page'] = $this->module . 'list';
        $this->load->view('struktur/master_template', $a);
    }

    function form($type = "", $id = "")
    {
        $title_form = "";
        if ($type == "") {
            redirect(site_url($this->module));
        } else {
            if ($type == "create") {
                $title_form = "Tambah Data";
            } else if ($type == "edit") {
                $title_form = "Ubah Data";
            } else {
                redirect(site_url($this->module));
            }
        }

        // Page Setting
        $a['title'] = $this->title;
        $a['module'] = $this->module;
        $a['plugins'] = array('select2');

        $a['title_form'] = $title_form . ' ' . $this->title;

        // Form Setting
        $transaction_code = "01";
        $jenis_transaksi_detail = $this->gd->select_jenis_transaksi_detail($transaction_code)->result();

        $a['type'] = $type;
        $a['jenis_transaksi_detail'] = $jenis_transaksi_detail;

        $a['page'] = $this->module . 'form';
        $this->load->view('struktur/master_template', $a);
    }

    function get_table()
    {
        $select = array(
            "id",
            "code",
            "name",
            "status"
        );
        $where = array(
            "status" => 1
        );
        $order = array(
            null,
            "code",
            "name",
            "status"
        );

        $table_config = array(
            "table" => $this->table,
            "select" => $select,
            "where" => $where,
            "order" => $order
        );

        $list = $this->mg->get_all($table_config);
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $d) {
            $no++;
            $row = array();

            $btn = '
                <button type="button" class="btn btn-sm btn-info" onclick="edit_data(' . $d->id . ');"><i class="fas fa-edit"></i></button>
                <button type="button" class="btn btn-sm btn-danger" onclick="delete_data(' . $d->id . ');"><i class="fas fa-trash"></i></button>
            ';

            $row[] = $no;
            $row[] = $d->code;
            $row[] = $d->name;
            $row[] = ($d->status == 1 ? "Aktif" : "Nonaktif");
            $row[] = $btn;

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
