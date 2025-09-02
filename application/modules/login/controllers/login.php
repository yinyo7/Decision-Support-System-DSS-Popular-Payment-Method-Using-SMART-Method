<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
	}

	public function index()
	{
		$this->load->view('v_login');
	}

	public function cek_login()
	{
		if ($this->session->userdata('logged_in')) {
			redirect('dashboard');
			exit();
		}

		$username = $this->input->post("username");
		$password = $this->input->post("password");
		$md5 = md5($password);

		$data_login = $this->db->query("SELECT * FROM t_users WHERE username = '$username'")->row();

		if ($data_login->password == $md5) {
			$data = [
				'id' => $data_login->id,
				'nama' => $data_login->nama,
				'username' => $data_login->username,
				'alamat' => $data_login->alamat,
				'kontak' => $data_login->kontak,
				'roles' => $data_login->roles
			];

			$this->session->set_userdata('logged_in', true);
			$this->session->set_userdata($data);

			redirect('Dashboard');
		} else {
			$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
			Username atau Password yang anda masukan salah</div>');
			redirect('Login');
			exit();
		}
	}

	public function logout()
	{
		$this->session->sess_destroy();

		$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
        Anda berhasil logout</div>');
		redirect('login');
	}
}
