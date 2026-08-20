<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Games extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Game_model');
    }

    public function index() {
        $data['title'] = 'Games | Nexora Games';
        $data['games'] = $this->Game_model->get_all();
        $this->load->view('templates/header', $data);
        $this->load->view('games', $data);
        $this->load->view('templates/footer');
    }

    public function detail($id) {
        $game = $this->Game_model->get_by_id($id);
        if (!$game) show_404();
        $data['title'] = $game->title . ' | Nexora Games';
        $data['game'] = $game;
        $this->load->view('templates/header', $data);
        $this->load->view('game_detail', $data);
        $this->load->view('templates/footer');
    }
}
