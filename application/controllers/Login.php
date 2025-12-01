<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Login_model');
        $this->load->library('session');
        $this->load->helper('url');
    }

    public function index() {
        // Jika user sudah login, redirect ke dashboard
        if($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }
        
        $this->load->view('login');
    }

    public function auth() {
        $this->load->library('form_validation');
        
        // Set rules validation
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');
        
        if($this->form_validation->run() == FALSE) {
            // Jika validasi gagal, tampilkan form login kembali
            $this->load->view('login');
        } else {
            $email = $this->input->post('email');
            $password = $this->input->post('password');
            
            // Cek user di database
            $user = $this->Login_model->check_login($email, $password);
            
            if($user) {
                // Set session
                $user_data = array(
                    'id_user' => $user->id_user,
                    'name' => $user->name,
                    'email' => $user->email,
                    'logged_in' => TRUE
                );
                
                $this->session->set_userdata($user_data);
                
                // Redirect ke dashboard
                redirect('dashboard');
            } else {
                // Login gagal
                $this->session->set_flashdata('error', 'Email atau password salah!');
                redirect('login');
            }
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('login');
    }
}