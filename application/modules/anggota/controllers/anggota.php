<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Anggota extends CI_Controller
{
    // function __construct()
    // {
    //     parent::__construct();
    //     $this->load->model('m_anggota');
    // }

    public function index()
    {
        $data['page'] = 'anggota/v_anggota';
        $this->load->view('struktur/master_template', $data);
    }
}
