<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Golongan extends CI_Controller
{

    public $title = "Golongan";
    public $table = "tbl_golongan";

    public function __construct()
    {
        parent::__construct();
        $this->load->model('builder/m_global', 'mg');
        $this->load->model('M_golongan');
    }

    public function index()
    {
        $data['title'] = $this->title;
        $data['plugins'] = array('datatables');
        $data['page'] = 'master_data/golongan/list';

        $data['list'] = $this->M_golongan->get_data();

        $this->load->view('struktur/master_template', $data);
    }

    public function get_table()
    {
        $select =  array(
            "*",
        );
        $order = array(
            null,
            "a.golongan",
            "a.pokok",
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

            $btn = '
            <button title="ubah" type="button" class="edit_record btn btn-primary btn-sm" onclick="edit_data(' . $d->id . ')"><i class="fas fa-edit"></i></button>
            <button title="hapus" type="button" class="hapus_record btn btn-danger btn-sm" onclick="delete_data(' . $d->id . ')"><i class="fas fa-trash"></i></button>';

            $row[] = $no;
            $row[] = $d->golongan;
            $row[] = $d->pokok;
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
            'golongan' => $this->input->post('golongan'),
            'pokok' => $this->input->post('pokok'),
            'status'   => $this->input->post('status'),
            'created_at' => time()
        );
        $this->db->insert('tbl_golongan', $data);
        redirect(site_url('master_data/golongan'));
    }

    function edit()
    {
        $id = $this->input->post('id');

        $r = $this->db->query("SELECT * FROM tbl_golongan WHERE id = '$id' ")->row();

        echo json_encode($r);
    }

    function update()
    {
        $id = $this->input->post('id');
        $data = array(
            'golongan' => $this->input->post('golongan'),
            'pokok' => $this->input->post('pokok'),
            'status'   => $this->input->post('status'),
            'updated_at' => time()
        );
        $this->M_golongan->update($data, $id);
        redirect(site_url('master_data/golongan'));
    }

    public function delete()
    {
        $id = $this->input->post('id');
        $where  = ['id' => $id];
        $cek = $this->M_golongan->delete('tbl_golongan', $where);
    }
}
