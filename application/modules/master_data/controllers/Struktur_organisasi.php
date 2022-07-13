<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Struktur_organisasi extends CI_Controller
{

    public $title = "Struktur Organisasi";
    public $table = "tbl_status_pegawai";

    public function __construct()
    {
        parent::__construct();
        $this->load->model('builder/m_global', 'mg');
        $this->load->model('Struktur_organisasi_model');
    }

    public function index()
    {
        $data['title'] = $this->title;
        $data['plugins'] = array('datatables');
        $data['page'] = 'master_data/struktur_organisasi/v_struktur_organisasi';

        $this->load->model('Struktur_organisasi_model');
        $data['list'] = $this->Struktur_organisasi_model->get_data();

        $this->load->view('struktur/master_template', $data);
    }

    public function get_table()
    {
        $select =  array(
            "code",
            "status_name",
            "status"
        );
        $table_config = array(
            "table" => $this->table,
            "select" => $select
        );

        $list = $this->mg->get_all($table_config);
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $d) {
            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $d->code;
            $row[] = $d->status_name;
            $row[] = $d->status == 1 ? "Aktif" : "Nonaktif";
            $row[] = '
            <button type="button" class="edit_record btn btn-block btn-primary btn-sm" onclick="edit_data(' . $d->id . ')">Edit</button>
            <button type="button" class="hapus_record btn btn-block btn-danger btn-sm" onclick="delete_data(' . $d->id . ')">Hapus</button>';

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

    function simpan()
    { //function simpan data
        $data = array(
            'code'  => $this->input->post('code'),
            'status_name'     => $this->input->post('status_name'),
            'status'    => $this->input->post('status')
        );
        $this->db->insert('tbl_status_pegawai', $data);
        redirect(site_url('master_data/struktur_organisasi'));
    }

    function edit()
    {
        $id = $this->input->post('id');

        $r = $this->db->query("SELECT * FROM tbl_status_pegawai WHERE id = '$id' ")->row();

        echo json_encode($r);
    }

    function update()
    {
        $id = $this->input->post('id');
        $data = array(
            'code'  => $this->input->post('code'),
            'status_name' => $this->input->post('status_name'),
            'status' => $this->input->post('status')
        );
        $this->Struktur_organisasi_model->update($data, $id);
        redirect(site_url('master_data/struktur_organisasi'));
    }

    public function delete()
    {
        $id = $this->input->post('id');
        $where  = ['id' => $id];
        $cek = $this->Struktur_organisasi_model->delete('tbl_status_pegawai', $where);
    }
}
