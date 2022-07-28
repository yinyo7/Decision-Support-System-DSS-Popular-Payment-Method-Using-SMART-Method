<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Anggota extends CI_Controller
{

    private $title = "Data Anggota";
    private $table = "anggota";
    private $module = "anggota/";

    function __construct()
    {
        parent::__construct();

        $this->load->model('builder/m_global', 'mg');
        $this->load->model('m_anggota', 'ang');
    }

    function index()
    {
        $data['title'] = $this->title;
        $data['module'] = $this->module;
        $data['plugins'] = array('datatables');

        // Template
        $data['page'] = $this->module . 'list';
        $this->load->view('struktur/master_template', $data);
    }

    function manage($id = "")
    {
        $type = "create";
        $title_form = "Tambah";
        if ($id != "") {
            $type = "edit";
            $title_form = "Ubah";
            $row = $this->ang->get_anggota($id)->row();
            if (empty($row)) {
                redirect(site_url($this->module));
            } else {
                $a['row'] = $row;
            }
        }

        // Page Setting
        $a['title'] = $this->title;
        $a['module'] = $this->module;
        $a['plugins'] = array('select2', 'datepicker');
        $a['title_form'] = $title_form . ' ' . $this->title;

        // Form Setting
        $a['type'] = $type;
        $a['status_pegawai'] = $this->gd->get_status_pegawai()->result();
<<<<<<< HEAD
=======
        $a['eselon1'] = $this->gd->get_eselon1()->result();
        $a['eselon2'] = $this->gd->get_eselon2()->result();
>>>>>>> 43aa121fb11a98faa67265cd0b3c33eb76d4f5d1
        $a['jabatan'] = $this->gd->get_jabatan()->result();
        $a['golongan'] = $this->gd->get_golongan()->result();

        // Template
        $a['page'] = $this->module . 'manage';
        $this->load->view('struktur/master_template', $a);
    }

    function process()
    {
        $input = $this->input->post();

        $type = $input['type'];
        $id = $input['id'];
        $no_anggota = $input['no_anggota'];
<<<<<<< HEAD
        $nip = $input['nip'];
        $nama = $input['nama'];
        $tempat_lahir = $input['tempat_lahir'];
        $tanggal_lahir = $input['tanggal_lahir'];
=======
        $nama = $input['nama'];
        $tempat_lahir = $input['tempat_lahir'];
        $tanggal_lahir = $input['tanggal_lahir'];
        $jenis_kelamin = $input['jenis_kelamin'];
        $nip = $input['nip'];
        $no_npwp = $input['no_npwp'];
        $alamat_ktp = $input['alamat_ktp'];
        $alamat_domisili = $input['alamat_domisili'];
>>>>>>> 43aa121fb11a98faa67265cd0b3c33eb76d4f5d1
        $status_pegawai = $input['status_pegawai'];
        $eselon1 = $input['eselon1'];
        $eselon2 = $input['eselon2'];
        $jabatan = $input['jabatan'];
        $golongan = $input['golongan'];
<<<<<<< HEAD

        $data['no_anggota'] = $no_anggota;
        $data['nip'] = $nip;
        $data['nama'] = $nama;
        $data['tempat_lahir'] = $tempat_lahir;
        $data['tanggal_lahir'] = $tanggal_lahir;
=======
        $gaji = $input['gaji'];
        $no_telp = $input['no_telp'];
        $tmt_masuk = $input['tmt_masuk'];
        $tmt_keluar = $input['tmt_keluar'];
        $no_rekening = $input['no_rekening'];
        $photo = $input['photo'];
        $kondisi_keanggotaan = $input['kondisi_keanggotaan'];

        $data['no_anggota'] = $no_anggota;
        $data['nama'] = $nama;
        $data['tempat_lahir'] = $tempat_lahir;
        $data['tanggal_lahir'] = $tanggal_lahir;
        $data['jenis_kelamin'] = $jenis_kelamin;
        $data['nip'] = $nip;
        $data['no_npwp'] = $no_npwp;
        $data['alamat_ktp'] = $alamat_ktp;
        $data['alamat_domisili'] = $alamat_domisili;
>>>>>>> 43aa121fb11a98faa67265cd0b3c33eb76d4f5d1
        $data['status_pegawai'] = $status_pegawai;
        $data['eselon1'] = $eselon1;
        $data['eselon2'] = $eselon2;
        $data['jabatan'] = $jabatan;
        $data['golongan'] = $golongan;
<<<<<<< HEAD
=======
        $data['gaji'] = $gaji;
        $data['no_telp'] = $no_telp;
        $data['tmt_masuk'] = $tmt_masuk;
        $data['tmt_keluar'] = $tmt_keluar;
        $data['no_rekening'] = $no_rekening;
        $data['photo'] = $photo;
        $data['kondisi_keanggotaan'] = $kondisi_keanggotaan;

>>>>>>> 43aa121fb11a98faa67265cd0b3c33eb76d4f5d1
        $data['status'] = 1;

        if ($type == "create") {
            $data['created_at'] = time();
            $this->db->insert($this->table, $data);
            $id = $this->db->insert_id();

            $this->session->set_flashdata('info_title', 'Data anggota <br> berhasil disimpan.');
        } else if ($type == "edit") {
            $data['updated_at'] = time();

            $this->db->where('id', $id);
            $this->db->update($this->table, $data);

            $this->session->set_flashdata('info_title', 'Data anggota <br> berhasil diupdate.');
        }
        $this->session->set_flashdata('info_type', 'success');

        redirect(site_url($this->module . 'manage/' . $id));
    }

    // AJAX REQUEST
    public function get_table()
    {
        $select = array(
            "a.id",
            "a.no_anggota",
<<<<<<< HEAD
            "a.nip",
            "a.nama",
            "sp.status_name",
            "a.status",
=======
            "a.nama",
            "a.nip",
            "e1.eselon1_name",
            "e2.eselon2_name"
>>>>>>> 43aa121fb11a98faa67265cd0b3c33eb76d4f5d1
        );
        $where = array(
            "a.status" => 1
        );
        $order = array(
            null,
            "a.no_anggota",
<<<<<<< HEAD
            "a.nip",
            "a.nama",
            "a.status_pegawai",
            "a.status",
        );
        $join = array(
            array(
                "table" => "tbl_status_pegawai sp",
                "clause" => "sp.code = a.status_pegawai",
                "type" => "inner"
=======
            "a.nama",
            "a.nip",
            "a.eselon1",
            "a.eselon2"
        );

        $join = array(
            array(
                "table" => "tbl_eselon1 e1",
                "clause" => "e1.code = a.eselon1",
                "type" => "left"
            ),
            array(
                "table" => "tbl_eselon2 e2",
                "clause" => "e2.code = a.eselon2",
                "type" => "left"
>>>>>>> 43aa121fb11a98faa67265cd0b3c33eb76d4f5d1
            )
        );

        $table_config = array(
            "table" => "$this->table a",
            "select" => $select,
            "where" => $where,
            "order" => $order,
            "join" => $join

        );

        $list = $this->mg->get_all($table_config);
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $d) {
            $no++;
            $row = array();

            $btn = '
                <a href="' . site_url($this->module . 'manage/' . $d->id) . '" class="btn btn-sm btn-info"><i class="fas fa-edit"></i></a>
                <button type="button" class="btn btn-sm btn-danger" onclick="deleteAnggota(' . $d->id . ');"><i class="fas fa-trash"></i></button>
            ';

            $row[] = $no;
            $row[] = $d->no_anggota;
<<<<<<< HEAD
            $row[] = $d->nip;
            $row[] = $d->nama;
            $row[] = $d->status_name;
            $row[] = ($d->status == 1 ? "Aktif" : "Nonaktif");
=======
            $row[] = $d->nama;
            $row[] = $d->nip;
            $row[] = $d->eselon1_name;
            $row[] = $d->eselon2_name;
>>>>>>> 43aa121fb11a98faa67265cd0b3c33eb76d4f5d1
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

    function delete_anggota()
    {
        $id = $this->input->post('id');

        $this->db->where('id', $id);
        $this->db->delete($this->table);

        $this->session->set_flashdata('info_type', 'success');
        $this->session->set_flashdata('info_title', 'Data anggota <br> berhasil dihapus.');
    }
}
