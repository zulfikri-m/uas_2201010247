<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_games extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('admin_logged_in')) redirect('admin');
        $this->load->model('Game_model');
    }

    public function index() {
        $data['games']=$this->Game_model->get_all();
        $this->load->view('admin/games/index',$data);
    }

    public function create() { $this->load->view('admin/games/create'); }

    public function store() {
        $title=$this->input->post('title',TRUE);
        $this->Game_model->insert([
            'title'=>$title,
            'slug'=>url_title(strtolower($title),'dash',TRUE),
            'genre'=>$this->input->post('genre',TRUE),
            'description'=>$this->input->post('description',TRUE),
            'image'=>$this->input->post('image',TRUE),
            'release_date'=>$this->input->post('release_date',TRUE) ?: NULL,
            'platform'=>$this->input->post('platform',TRUE),
            'status'=>$this->input->post('status',TRUE)
        ]);
        redirect('admin/games');
    }

    public function edit($id) {
        $data['game']=$this->Game_model->get_by_id($id);
        if (!$data['game']) show_404();
        $this->load->view('admin/games/edit',$data);
    }

    public function update($id) {
        $title=$this->input->post('title',TRUE);
        $this->Game_model->update($id,[
            'title'=>$title,
            'slug'=>url_title(strtolower($title),'dash',TRUE),
            'genre'=>$this->input->post('genre',TRUE),
            'description'=>$this->input->post('description',TRUE),
            'image'=>$this->input->post('image',TRUE),
            'release_date'=>$this->input->post('release_date',TRUE) ?: NULL,
            'platform'=>$this->input->post('platform',TRUE),
            'status'=>$this->input->post('status',TRUE)
        ]);
        redirect('admin/games');
    }

    public function delete($id) {
        $this->Game_model->delete($id);
        redirect('admin/games');
    }
}
