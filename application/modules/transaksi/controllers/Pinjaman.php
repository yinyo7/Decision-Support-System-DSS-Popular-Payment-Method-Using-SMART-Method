<?php

class Pinjaman extends CI_Controller
{

    private $title = "Data Pinjaman";
    private $table = "transactions";
    private $module = "transaksi/pinjaman/";

    public function __construct()
    {
        parent::__construct();

        $this->load->model('builder/m_global', 'mg');
        $this->load->model('m_transaksi', 'ts');
    }

    function index()
    {
        $a['title'] = $this->title;
        $a['module'] = $this->module;
        $a['plugins'] = array('datatables');

        $a['page'] = $this->module . 'list';
        $this->load->view('struktur/master_template', $a);
    }

    function manage($id = "")
    {
        $type = "create";
        $title_form = "Tambah";
        if ($id != "") {
            $type = "edit";
            $title_form = "Ubah";
            $row = $this->ts->getTransaction($id)->row();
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
        $a['jenis_transaksi_detail'] = $this->gd->get_jenis_transaksi_detail(02)->result();
        $a['anggota'] = $this->gd->get_anggota()->result();

        // Template
        $a['page'] = $this->module . 'manage';
        $this->load->view('struktur/master_template', $a);
    }

    function process()
    {
        $input = $this->input->post();

        $type = $input['type'];
        $id = $input['id'];
        $transaction_date = $input['transaction_date'];
        $transaction_date = strtotime($transaction_date);
        $transaction_code_detail = $input['transaction_code_detail'];
        $anggota_id = $input['anggota_id'];
        $saving_amount = $input['saving_amount'];

        $data['anggota_id'] = $anggota_id;
        $data['transaction_number'] = date("YmdHIs");
        $data['transaction_date'] = $transaction_date;
        $data['transaction_code'] = "01";
        $data['transaction_code_detail'] = $transaction_code_detail;

        if ($type == "create") {
            $data['created_at'] = time();
            $this->db->insert('transactions', $data);
            $id = $this->db->insert_id();

            $detail['transaction_id'] = $id;
            $detail['anggota_id'] = $anggota_id;
            $detail['amount'] = $saving_amount;
            $detail['transaction_date'] = $transaction_date;
            $detail['created_at'] = time();
            $this->db->insert('transactions_saving', $detail);

            $this->session->set_flashdata('info_title', 'Data Simpanan <br> berhasil disimpan.');
        } else if ($type == "edit") {
            $data['updated_at'] = time();

            $this->db->where('id', $id);
            $this->db->update('transactions', $data);

            $detail['amount'] = $saving_amount;
            $detail['updated_at'] = time();
            $this->db->where('transaction_id', $id);
            $this->db->update('transactions_saving', $detail);

            $this->session->set_flashdata('info_title', 'Data Simpanan <br> berhasil diupdate.');
        }
        $this->session->set_flashdata('info_type', 'success');

        redirect(site_url($this->module . 'manage/' . $id));
    }

    function get_table()
    {
        $select = array(
            "ts.id",
            "ts.anggota_id",
            "ts.transaction_number",
            "ts.transaction_date",
            "ts.transaction_code",
            "ts.transaction_code_detail",
            "a.nama AS nama_anggota",
            "tss.amount",
            "ttd.name AS jenis_simpanan",
        );
        $where = array(
            "ts.transaction_code" => "02"
        );
        $order = array(
            null,
            "code",
            "name",
            "status"
        );
        $join = array(
            array(
                "table" => "transactions_saving tss",
                "clause" => "tss.transaction_id = ts.id",
                "type" => "left"
            ),
            array(
                "table" => "anggota a",
                "clause" => "a.id = ts.anggota_id",
                "type" => "left"
            ),
            array(
                "table" => "transaction_type_detail ttd",
                "clause" => "ttd.code = ts.transaction_code_detail AND ttd.transaction_code = '01'",
                "type" => "left"
            )
        );

        $table_config = array(
            "table" => "$this->table ts",
            "select" => $select,
            "where" => $where,
            "order" => $order,
            "join" => $join,
        );

        $list = $this->mg->get_all($table_config);
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $d) {
            $no++;
            $row = array();

            $btn = '
                <a href="' . site_url($this->module . 'manage/' . $d->id) . '" class="btn btn-sm btn-info"><i class="fas fa-edit"></i></a>
                <button type="button" class="btn btn-sm btn-danger hidden" onclick="delete_data(' . $d->id . ');"><i class="fas fa-trash"></i></button>
            ';

            $row[] = $no;
            $row[] = date("d-m-Y", $d->transaction_date);
            $row[] = $d->transaction_number;
            $row[] = $d->jenis_simpanan;
            $row[] = $d->nama_anggota;
            $row[] = $d->amount;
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
