<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Eselon2 extends CI_Controller
{

    public $title = "Eselon 2";
    public $table = "tbl_eselon2";

    public function __construct()
    {
        parent::__construct();
        $this->load->model('builder/m_global', 'mg');
        $this->load->model('M_eselon2');
    }

    public function index()
    {
        $data['title'] = $this->title;
        $data['plugins'] = array('datatables');
        $data['page'] = 'master_data/eselon2/list';

        $data['list'] = $this->M_eselon2->get_data();
        $data['e1'] = $this->gd->get_eselon1()->result();
        // $data['join_code_eselon1'] = $this->Eselon2_model->data_join()->result();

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
            "a.eselon2_name",
            "a.eselon1_code",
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
            $row[] = $d->eselon2_name;
            $row[] = $d->eselon1_code;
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
            'eselon2_name' => $this->input->post('eselon2_name'),
            'eselon1_code' => $this->input->post('eselon1_code'),
            'status'       => $this->input->post('status'),
            'created_at'   => time()
        );
        $this->db->insert('tbl_eselon2', $data);
        redirect(site_url('master_data/eselon2'));
    }

    function edit()
    {
        $id = $this->input->post('id');

        $r = $this->db->query("SELECT * FROM tbl_eselon2 WHERE id = '$id' ")->row();

        echo json_encode($r);
    }

    function update()
    {
        $id = $this->input->post('id');
        $data = array(
            'code'         => $this->input->post('code'),
            'eselon2_name' => $this->input->post('eselon2_name'),
            'eselon1_code' => $this->input->post('eselon1_code'),
            'status'       => $this->input->post('status'),
            'updated_at'   => time()
        );
        $this->M_eselon2->update($data, $id);
        redirect(site_url('master_data/eselon2'));
    }

    public function delete()
    {
        $id = $this->input->post('id');
        $where  = ['id' => $id];
        $cek = $this->M_eselon2->delete('tbl_eselon2', $where);
    }
}
