<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class About extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->model('M_home'); // Butuh info cafe
        $this->load->helper('url');
    }
    public function index() {
        $data['title'] = 'Tentang Kami - SF Coffee';
        $data['info'] = $this->M_home->get_info_cafe();
        
        $data['page'] = 'about'; // Load view about.php
        $this->load->view('layout/main', $data);
    }
}