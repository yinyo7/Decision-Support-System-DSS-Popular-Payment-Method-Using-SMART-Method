<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Transaction_type extends CI_Controller
{

    public $title = "Jenis Transaksi";
    public $table = "transaction_type";
    private $module = "master_data/transaction_type/";

    public function __construct()
    {
        parent::__construct();
        $this->load->model('builder/m_global', 'mg');
        $this->load->model('M_transaction_type');
    }

    public function index()
    {
        $data['title'] = $this->title;
        $data['plugins'] = array('datatables');
        $data['page'] = 'master_data/transaction_type/list';

        $data['list'] = $this->M_transaction_type->get_data();

        $this->load->view('struktur/master_template', $data);
    }

    public function get2($id_p1)
    {
        $data['title'] = $this->title;
        $data['plugins'] = array('datatables');
        $data['page'] = 'master_data/transaction_type/list2';

        $data['list'] = $this->M_transaction_type->get_data();
        $data['id_p1'] = $id_p1;

        $this->load->view('struktur/master_template', $data);
    }

    public function get_table()
    {
        $select =  array(
            "*",
        );
        $order = array(
            null,
            "a.code",
            "a.name",
            "a.status"
        );
        $table_config = array(
            "table" => "$this->table a",
            "select" => $select,
            "order" => $order
        );

        $list = $this->mg->get_all($table_config);
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $d) {
            $no++;
            $row = array();

            $name =
                '
            <a href="' . site_url($this->module . 'get2/' . $d->code) . '" >' . $d->name . '</a>';


            $btn = '
            <button title="ubah" type="button" class="edit_record btn btn-primary btn-sm" onclick="edit_data(' . $d->id . ')"><i class="fas fa-edit"></i></button>
            <button title="hapus" type="button" class="hapus_record btn btn-danger btn-sm" onclick="delete_data(' . $d->id . ')"><i class="fas fa-trash"></i></button>';

            $row[] = $no;
            $row[] = $d->code;
            $row[] = $name;
            $row[] = $d->status == 1 ? "Aktif" : "Nonaktif";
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

    public function get_table2()
    {
        $id_p1 = $this->input->post('id_p1');

        $select =  array(
            "*",
        );
        $where = array(
            "a.transaction_code" => $id_p1
        );
        $order = array(
            null,
            "a.code",
            "a.name",
            "a.status"
        );
        $table_config = array(
            "table" => "transaction_type_detail a",
            "select" => $select,
            "order" => $order,
            "where" => $where
        );

        $list = $this->mg->get_all($table_config);
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $d) {
            $no++;
            $row = array();

            $btn = '
            <button title="ubah" type="button" class="edit_record btn btn-primary btn-sm" onclick="edit_data(' . $d->id . ')"><i class="fas fa-edit"></i></button>
            <button title="hapus" type="button" class="hapus_record btn btn-danger btn-sm" onclick="delete_data(' . $d->id . ')"><i class="fas fa-trash"></i></button>';

            $row[] = $no;
            $row[] = $d->code;
            $row[] = $d->name;
            $row[] = $d->status == 1 ? "Aktif" : "Nonaktif";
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

    function save()
    { //function simpan data
        $data = array(
            'code' => $this->input->post('code'),
            'name' => $this->input->post('name'),
            'status'   => $this->input->post('status')
        );
        $this->db->insert('transaction_type', $data);
        redirect(site_url('master_data/transaction_type'));
    }

    function save2()
    { //function simpan data
        $data = array(
            'code'             => $this->input->post('code'),
            'name'             => $this->input->post('name'),
            'status'           => $this->input->post('status'),
            'transaction_code' => $this->input->post('transaction_code'),
            'created_at'       => time()
        );
        $this->db->insert('transaction_type_detail', $data);
        redirect(site_url('master_data/transaction_type'));
    }

    function edit()
    {
        $id = $this->input->post('id');

        $r = $this->db->query("SELECT * FROM transaction_type WHERE id = '$id' ")->row();

        echo json_encode($r);
    }

    function edit2()
    {
        $id = $this->input->post('id');

        $r = $this->db->query("SELECT * FROM transaction_type_detail WHERE id = '$id' ")->row();

        echo json_encode($r);
    }

    function update()
    {
        $id = $this->input->post('id');
        $data = array(
            'code' => $this->input->post('code'),
            'name' => $this->input->post('name'),
            'status'   => $this->input->post('status')
        );
        $this->M_transaction_type->update($data, $id);
        redirect(site_url('master_data/transaction_type'));
    }

    public function delete()
    {
        $id = $this->input->post('id');
        $where  = ['id' => $id];
        $cek = $this->M_transaction_type->delete('transaction_type', $where);
    }

    public function delete2()
    {
        $id = $this->input->post('id');
        $where  = ['id' => $id];
        $cek = $this->M_transaction_type->delete('transaction_type_detail', $where);
    }
}
