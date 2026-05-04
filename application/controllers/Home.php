<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->model('M_home');
        $this->load->helper(['url', 'text', 'number']);
    }

    public function index() {
        $data['title'] = 'SF Coffee - Cita Rasa Nusantara';
        
        // Load data dari model
        $data['info'] = $this->M_home->get_info_cafe();
        $data['kategori'] = $this->M_home->get_kategori_menu();
        
        // Panggil Menu Favorit
        $data['rekomendasi'] = $this->M_home->get_rekomendasi_menu();
        
        $data['artikel'] = $this->M_home->get_recent_articles();
        $data['promosi'] = $this->M_home->get_active_promos(3);

        if (empty($data['info'])) {
            $data['info'] = (object) ['nama_cafe' => 'SF Coffee', 'alamat' => '-', 'deskripsi' => '-', 'jam_buka' => '-', 'gambar_hero' => ''];
        }

        $data['page'] = 'home';
        $this->load->view('layout/main', $data);
    }
}