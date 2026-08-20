<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper('url');
    }

    public function index() {
        if ($this->session->userdata('admin_logged_in')) redirect('admin/dashboard');
        $this->load->view('admin/login');
    }

    public function login() {
        if (!$this->input->method(TRUE) === 'POST') redirect('admin');
        $username = $this->input->post('username', TRUE);
        $password = $this->input->post('password');

        $admin = $this->db->where('username',$username)->get('admins')->row();

        if ($admin && password_verify($password, $admin->password)) {
            $this->session->set_userdata([
                'admin_logged_in'=>TRUE,
                'admin_id'=>$admin->id,
                'admin_username'=>$admin->username
            ]);
            redirect('admin/dashboard');
        }
        $this->session->set_flashdata('error','Username atau password salah.');
        redirect('admin');
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('admin');
    }
}
