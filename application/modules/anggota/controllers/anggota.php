<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Anggota extends CI_Controller {

    public function index()
    {
        $data['page'] = 'anggota/v_anggota';
        $this->load->view('struktur/master_template', $data);
        
    }

}