<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_dashboard extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('admin_logged_in')) redirect('admin');
        $this->load->model('Game_model');
    }
    public function index() {
        $data['title']='Dashboard';
        $data['total_games']=$this->Game_model->count();
        $this->load->view('admin/dashboard',$data);
    }
}
