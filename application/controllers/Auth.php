<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model');
    }

    public function index()
    {
        $this->load->view('auth');
    }

    public function login()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $user = $this->Auth_model->cek_login($username, $password);

        if ($user) {
            $this->session->set_userdata([
                'id_user' => $user->id_user,
                'username' => $user->username,
                'role' => $user->role,
                'login' => true
            ]);

            if ($user->role == 1) {
                redirect('admin/dashboard');
            } elseif ($user->role == 2) {
                redirect('user/dashboard');
            }
        } else {
            $this->session->set_flashdata('error', 'Username atau Password salah');
            redirect('auth');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
