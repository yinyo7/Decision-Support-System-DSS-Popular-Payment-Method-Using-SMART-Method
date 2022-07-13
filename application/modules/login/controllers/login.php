<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{
    public $title = "Halaman login";
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_login');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $this->form_validation->set_rules('username', 'Username', 'trim|required');
        $this->form_validation->set_rules('password', 'Password', 'trim|required');

        if ($this->form_validation->run() == false) {
            $data['title'] = $this->title;
            $this->load->view('v_login', $data);
        } else {
            $this->_login();
        }
    }

    private function _login()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $where = array(
            'username' => $username,
        );

        $user = $this->m_login->cek_data_login("tbl_user", $where)->row_array();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                $data = [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'name' => $user['name']
                ];
                $this->session->set_userdata($data);
                redirect('anggota');
            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
                Password yang anda masukan salah</div>');
                redirect('login');
            }
        }
    }

    public function logout()
    {
        $this->session->unset_userdata('username');
        $this->session->unset_userdata('status');

        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
        Anda berhasil logout</div>');
        redirect('login');
    }
}
