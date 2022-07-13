<?php
    if(!$this->session->userdata('logged_in')) {
        redirect(site_url('login'));
        exit();
    }

    $this->load->view('header');
    
    $this->load->view('topbar');

    $this->load->view($page);
    
    $this->load->view('sidebar');

    $this->load->view('footer');
