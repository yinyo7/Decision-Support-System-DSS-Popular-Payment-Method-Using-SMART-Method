<?php

class Dashboard extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['page'] = 'anggota/v_anggota';
        $this->load->view('struktur/master_template', $data);
    }
}
