<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kalkulator extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->model('M_kalkulator');
        $this->load->model('M_home'); // Untuk layout footer
        $this->load->helper(['url', 'number']);
    }

    public function index() {
        $data['title'] = 'Kalkulator Jajan - SF Coffee';
        $data['info'] = $this->M_home->get_info_cafe();
        
        $data['page'] = 'kalkulator';
        $this->load->view('layout/main', $data);
    }

    // API untuk menghitung (dipanggil via AJAX)
    public function hitung() {
        $budget = $this->input->post('budget');
        
        if (!$budget || $budget < 3000) {
            echo json_encode(['status' => 'error', 'message' => 'Minimal budget Rp 3.000 ya kak!']);
            return;
        }

        $rekomendasi = $this->M_kalkulator->rekomendasi($budget);

        if (empty($rekomendasi)) {
            echo json_encode(['status' => 'empty', 'message' => 'Waduh, belum ada menu yang pas nih. Coba tambah dikit lagi budgetnya?']);
        } else {
            echo json_encode(['status' => 'success', 'data' => $rekomendasi]);
        }
    }
}