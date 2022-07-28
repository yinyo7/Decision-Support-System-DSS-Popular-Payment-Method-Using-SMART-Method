<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Eselon1 extends CI_Controller
{

    public $title = "Eselon 1";
    public $table = "tbl_eselon1";

    public function __construct()
    {
        parent::__construct();
        $this->load->model('builder/m_global', 'mg');
        $this->load->model('M_eselon1');
    }

    public function index()
    {
        $data['title'] = $this->title;
        $data['plugins'] = array('datatables');
        $data['page'] = 'master_data/eselon1/list';

        $data['list'] = $this->M_eselon1->get_data();
        $data['sp'] = $this->gd->get_status_pegawai()->result();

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
            "a.status_name",
            "a.status_code",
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
            $row[] = $d->code;
            $row[] = $d->eselon1_name;
            $row[] = $d->status_code;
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
            'code'         => $this->input->post('code'),
            'eselon1_name' => $this->input->post('eselon1_name'),
            'status_code'  => $this->input->post('status_code'),
            'status'       => $this->input->post('status'),
            'created_at'   => time()
        );
        $this->db->insert('tbl_eselon1', $data);
        redirect(site_url('master_data/eselon1'));
    }

    function edit()
    {
        $id = $this->input->post('id');

        $r = $this->db->query("SELECT * FROM tbl_eselon1 WHERE id = '$id' ")->row();

        echo json_encode($r);
    }

    function update()
    {
        $id = $this->input->post('id');
        $data = array(
            'code'         => $this->input->post('code'),
            'eselon1_name' => $this->input->post('eselon1_name'),
            'status_code'  => $this->input->post('status_code'),
            'status'       => $this->input->post('status'),
            'updated_at'   => time()
        );
        $this->M_eselon1->update($data, $id);
        redirect(site_url('master_data/eselon1'));
    }

    public function delete()
    {
        $id = $this->input->post('id');
        $where  = ['id' => $id];
        $cek = $this->M_eselon1->delete('tbl_eselon1', $where);
    }
}
