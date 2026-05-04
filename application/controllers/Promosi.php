<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Promosi extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->model('M_home');
        $this->load->helper(['url', 'text', 'date']);
    }
    public function index() {
        $data['title'] = 'Promo Spesial - SF Coffee';
        $data['info'] = $this->M_home->get_info_cafe();
        $data['promosi'] = $this->M_home->get_active_promos(); 
        
        $data['page'] = 'promosi'; // Load view promosi.php
        $this->load->view('layout/main', $data);
    }
    public function detail($id = NULL) {
        if ($id === NULL) redirect('promosi');
        $data['promo'] = $this->M_home->get_promo_detail($id);
        if (empty($data['promo'])) show_404();
        
        $data['info'] = $this->M_home->get_info_cafe();
        $data['title'] = $data['promo']->judul;
        
        $data['page'] = 'promosi_detail';
        $this->load->view('layout/main', $data);
    }
}