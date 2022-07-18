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
        if ($this->session->userdata('logged_in')) {
            redirect(site_url('dashboard'));
            exit();
        }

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
            if (md5($password) == $user['password']) {
                $data = [
                    'logged_in' => true,
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'name' => $user['name'],
                    'image' => $user['image']
                ];
                $this->session->set_userdata($data);
                redirect('dashboard');
            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
                Password yang anda masukan salah</div>');
                redirect('login');
            }
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();

        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
        Anda berhasil logout</div>');
        redirect('login');

        // $this->session-session_destroy()
    }
}
