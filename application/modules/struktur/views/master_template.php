<?php
// Pastikan ini adalah file PHP
defined('BASEPATH') or exit('No direct script access allowed');

// Periksa apakah pengguna sudah login
if (!$this->session->userdata('logged_in')) {
	redirect(site_url('Login'));
	exit();
}

// Muat bagian header
$this->load->view('header');

// Muat bagian topbar
$this->load->view('topbar');

// Muat halaman konten utama
$this->load->view($page);

// Muat bagian sidebar
$this->load->view('sidebar');

// Muat bagian footer
$this->load->view('footer');
