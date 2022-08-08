<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Daftar_perkiraan extends CI_Controller
{

    public $title = "Daftar Perkiraan";
    public $table = "tbl_perkiraan1";
    private $module = "master_data/daftar_perkiraan/";

    public function __construct()
    {
        parent::__construct();
        $this->load->model('builder/m_global', 'mg');
        $this->load->model('M_daftar_perkiraan');
    }

    public function index()
    {
        $data['title'] = $this->title;
        $data['plugins'] = array('datatables');
        $data['page'] = 'master_data/daftar_perkiraan/list';

        $data['list'] = $this->M_daftar_perkiraan->get_data();
        // $data['e1'] = $this->gd->get_eselon1()->result();

        $this->load->view('struktur/master_template', $data);
    }

    public function getp2($id_p1)
    {
        $data['title'] = $this->title;
        $data['plugins'] = array('datatables');
        $data['page'] = 'master_data/daftar_perkiraan/list_p2';

        $data['list'] = $this->M_daftar_perkiraan->get_data();
        $data['id_p1'] = $id_p1;

        $this->load->view('struktur/master_template', $data);
    }

    public function getp3($id_p2)
    {
        $data['title'] = $this->title;
        $data['plugins'] = array('datatables');
        $data['page'] = 'master_data/daftar_perkiraan/list_p3';

        $data['list'] = $this->M_daftar_perkiraan->get_data();
        $data['id_p2'] = $id_p2;

        $this->load->view('struktur/master_template', $data);
    }

    public function getp4($id_p3)
    {
        $data['title'] = $this->title;
        $data['plugins'] = array('datatables');
        $data['page'] = 'master_data/daftar_perkiraan/list_p4';

        $data['list'] = $this->M_daftar_perkiraan->get_data();
        $data['id_p3'] = $id_p3;

        $this->load->view('struktur/master_template', $data);
    }

    public function get_table()
    {
        $select =  array(
            "*",
        );
        $where = array();
        $order = array(
            null,
            "a.no_perkiraan",
            "a.nm_perkiraan",
            "a.kelompok",
        );
        $table_config = array(
            "table" => "$this->table a",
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

            $nm_perkiraan =
                '
            <a href="' . site_url($this->module . 'getp2/' . $d->no_perkiraan) . '" >' . $d->nm_perkiraan . '</a>';

            $btn = '
            <button title="ubah" type="button" class="edit_record btn btn-primary btn-sm" onclick="edit_data(' . $d->id . ')"><i class="fas fa-edit"></i></button>
            <button title="hapus" type="button" class="hapus_record btn btn-danger btn-sm" onclick="delete_data(' . $d->id . ')"><i class="fas fa-trash"></i></button>';

            $row[] = $no;
            $row[] = $d->no_perkiraan;
            $row[] = $nm_perkiraan;
            $row[] = $d->kelompok;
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

    public function get_table_p2()
    {
        $id_p1 = $this->input->post('id_p1');

        $select =  array(
            "*",
        );
        $where = array(
            "a.code_perkiraan1" => $id_p1
        );
        $order = array(
            null,
            "a.no_perkiraan",
            "a.nm_perkiraan",
            "a.kelompok",
        );
        $table_config = array(
            "table" => "tbl_perkiraan2 a",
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

            $nm_perkiraan =
                '
            <a href="' . site_url($this->module . 'getp3/' . $d->no_perkiraan) . '" >' . $d->nm_perkiraan . '</a>';

            $btn = '
            <button title="ubah" type="button" class="edit_record btn btn-primary btn-sm" onclick="edit_data(' . $d->id . ')"><i class="fas fa-edit"></i></button>
            <button title="hapus" type="button" class="hapus_record btn btn-danger btn-sm" onclick="delete_data(' . $d->id . ')"><i class="fas fa-trash"></i></button>';

            $row[] = $no;
            $row[] = $d->no_perkiraan;
            $row[] = $nm_perkiraan;
            $row[] = $d->kelompok;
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

    public function get_table_p3()
    {
        $id_p2 = $this->input->post('id_p2');

        $select =  array(
            "*",
        );
        $where = array(
            "a.code_perkiraan2" => $id_p2
        );
        $order = array(
            null,
            "a.no_perkiraan",
            "a.nm_perkiraan",
            "a.kelompok",
        );
        $table_config = array(
            "table" => "tbl_perkiraan3 a",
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

            $nm_perkiraan =
                '
            <a href="' . site_url($this->module . 'getp4/' . $d->no_perkiraan) . '" >' . $d->nm_perkiraan . '</a>';

            $btn = '
            <button title="ubah" type="button" class="edit_record btn btn-primary btn-sm" onclick="edit_data(' . $d->id . ')"><i class="fas fa-edit"></i></button>
            <button title="hapus" type="button" class="hapus_record btn btn-danger btn-sm" onclick="delete_data(' . $d->id . ')"><i class="fas fa-trash"></i></button>';

            $row[] = $no;
            $row[] = $d->no_perkiraan;
            $row[] = $nm_perkiraan;
            $row[] = $d->kelompok;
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

    public function get_table_p4()
    {
        $id_p3 = $this->input->post('id_p3');

        $select =  array(
            "*",
        );
        $where = array(
            "a.code_perkiraan3" => $id_p3
        );
        $order = array(
            null,
            "a.no_perkiraan",
            "a.nm_perkiraan",
            "a.kelompok",
        );
        $table_config = array(
            "table" => "tbl_perkiraan4 a",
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
            $row[] = $d->no_perkiraan;
            $row[] = $d->nm_perkiraan;
            $row[] = $d->kelompok;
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
            'no_perkiraan' => $this->input->post('no_perkiraan'),
            'nm_perkiraan' => $this->input->post('nm_perkiraan'),
            'kelompok'       => $this->input->post('kelompok'),
            'created_at'   => time()
        );
        $this->db->insert('tbl_perkiraan4', $data);
        redirect(site_url('master_data/daftar_perkiraan'));
    }

    function edit()
    {
        $id = $this->input->post('id');

        $r = $this->db->query("SELECT * FROM tbl_perkiraan1 WHERE id = '$id' ")->row();

        echo json_encode($r);
    }

    function edit2()
    {
        $id = $this->input->post('id');

        $r = $this->db->query("SELECT * FROM tbl_perkiraan2 WHERE id = '$id' ")->row();

        echo json_encode($r);
    }

    function edit3()
    {
        $id = $this->input->post('id');

        $r = $this->db->query("SELECT * FROM tbl_perkiraan3 WHERE id = '$id' ")->row();

        echo json_encode($r);
    }

    function edit4()
    {
        $id = $this->input->post('id');

        $r = $this->db->query("SELECT * FROM tbl_perkiraan4 WHERE id = '$id' ")->row();

        echo json_encode($r);
    }

    function update()
    {
        $id = $this->input->post('id');
        $data = array(
            'no_perkiraan' => $this->input->post('no_perkiraan'),
            'nm_perkiraan' => $this->input->post('nm_perkiraan'),
            'kelompok'       => $this->input->post('kelompok'),
            'updated_at'   => time()
        );
        $this->M_daftar_perkiraan->update($data, $id);
        redirect(site_url('master_data/daftar_perkiraan'));
    }

    public function delete()
    {
        $id = $this->input->post('id');
        $where  = ['id' => $id];
        $cek = $this->M_daftar_perkiraan->delete('tbl_perkiraan1', $where);
    }

    public function delete2()
    {
        $id = $this->input->post('id');
        $where  = ['id' => $id];
        $cek = $this->M_daftar_perkiraan->delete('tbl_perkiraan2', $where);
    }

    public function delete3()
    {
        $id = $this->input->post('id');
        $where  = ['id' => $id];
        $cek = $this->M_daftar_perkiraan->delete('tbl_perkiraan3', $where);
    }

    public function delete4()
    {
        $id = $this->input->post('id');
        $where  = ['id' => $id];
        $cek = $this->M_daftar_perkiraan->delete('tbl_perkiraan4', $where);
    }
}
