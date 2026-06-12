<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function login()
    {
        // Jika user sudah login, langsung lempar ke halaman utama masing-masing role
        if ($this->session->userdata('logged_in')) {
            redirect($this->session->userdata('role'));
        }
        $this->load->view('auth/login');
    }

    public function attemptLogin()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $user = $this->User_model->get_by_username($username);

        if ($user) {
            // Memeriksa password (menggunakan password_verify agar aman)
            if (password_verify($password, $user['password'])) {
                $loginData = array(
                    'id'        => $user['id'],
                    'username'  => $user['username'],
                    'role'      => $user['role'],
                    'logged_in' => TRUE
                );
                $this->session->set_userdata($loginData);

                // Arahkan ke dashboard sesuai role masing-masing
                redirect($user['role']);
            } else {
                $this->session->set_flashdata('msg', 'Password salah!');
                redirect('auth');
            }
        } else {
            $this->session->set_flashdata('msg', 'Username tidak ditemukan!');
            redirect('auth');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
