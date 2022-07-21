<?php

class Dashboard extends CI_Controller
{

    private $title = "Dashboard";
    private $module = "dahsboard/";

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['title'] = $this->title;
        $data['module'] = $this->module;

        $data['page'] = 'dashboard/index';
        $this->load->view('struktur/master_template', $data);
    }
}
