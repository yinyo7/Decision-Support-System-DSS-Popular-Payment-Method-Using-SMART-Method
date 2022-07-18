<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengguna extends CI_Controller
{
    public $title = 'Pengaturan pengguna';
    public $table = 'tbl_user';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('builder/m_global', 'mg');
        $this->load->model('M_pengguna');
    }

    public function index()
    {
        $data['page'] = 'pengguna/v_pengguna';
        $data['title'] = $this->title;
        $data['plugins'] = array('datatables');
        $this->load->view('struktur/master_template', $data);

        $this->load->model('M_pengguna');
        $data['list'] = $this->M_pengguna->get_data();
    }

    public function get_table()
    {
        $select =  array(
            "username",
            "nama",
            "status",
            "user_type"
        );
        $table_config = array(
            "table" => $this->table,
            "select" => $select
        );

        $list = $this->mg->get_all($table_config);
        $join_data = $this->mg->get_all($table_config);
        $join_data = $this->mg->get_all($table_config);
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $d) {
            $no++;
            $row = array();

            $btn = '
            <button title="ubah" type="button" class="edit_record btn btn-primary btn-sm" onclick="edit_data(' . $d->id . ')"><i class="fas fa-edit"></i></button>
            <button title="hapus" type="button" class="hapus_record btn btn-danger btn-sm" onclick="delete_data(' . $d->id . ')"><i class="fas fa-trash"></i></button>';

            $row[] = $no;
            $row[] = $d->username;
            $row[] = $d->name;
            $row[] = $d->user_type;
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
            'username'         => $this->input->post('username'),
            'password' => md5($this->input->post('password')),
            'name' => $this->input->post('name'),
            'status'  => $this->input->post('status'),
            'user_type'       => $this->input->post('user_type')
        );
        $this->db->insert('tbl_user', $data);
        redirect(site_url('pengguna/pengguna'));
    }

    function edit()
    {
        $id = $this->input->post('id');

        $r = $this->db->query("SELECT * FROM tbl_user WHERE id = '$id' ")->row();

        echo json_encode($r);
    }

    function update()
    {
        $id = $this->input->post('id');
        $data = array(
            'username'         => $this->input->post('username'),
            'name' => $this->input->post('name'),
            'status'  => $this->input->post('status'),
            'user_type'       => $this->input->post('user_type')
        );
        $this->M_pengguna->update($data, $id);
        redirect(site_url('pengguna/pengguna'));
    }

    public function delete()
    {
        $id = $this->input->post('id');
        $where  = ['id' => $id];
        $cek = $this->M_pengguna->delete('tbl_user', $where);
    }
}
