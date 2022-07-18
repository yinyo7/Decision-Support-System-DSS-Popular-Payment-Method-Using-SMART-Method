<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Anggota extends CI_Controller
{
    
    public function __construct()
    {
        parent::__construct();
        $this->load->model('builder/m_global', 'mg');
        $this->load->model('M_anggota');
    }

    public function index()
    {
        $data['plugins'] = array('datatables');
        $data['page'] = 'anggota/v_anggota';
        $this->load->view('struktur/master_template', $data);
    }
}
