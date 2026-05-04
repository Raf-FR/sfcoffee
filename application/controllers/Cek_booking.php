<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cek_booking extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_booking');
        $this->load->helper('security'); // Load helper security untuk xss_clean
    }

    public function index() {
        $data['title'] = 'Cek Status Booking - SF Coffee';
        $data['page']  = 'cek_booking'; 
        $data['hasil'] = null; 
        $data['kode_dicari'] = '';

        // 1. Cek apakah ada input dari FORM (POST) - Cara Manual
        $kode = $this->input->post('kode_booking');

        // 2. Jika tidak ada POST, Cek apakah ada input dari URL/QR Code (GET)
        // Contoh URL: cek_booking?kode=BKG-1234
        if (empty($kode)) {
            $kode = $this->input->get('kode');
        }

        // 3. Jika kode ditemukan (baik dari POST atau GET)
        if ($kode) {
            // Bersihkan input agar aman dari karakter aneh
            $kode = $this->security->xss_clean($kode);
            
            $data['hasil'] = $this->M_booking->cek_booking($kode);
            $data['kode_dicari'] = $kode;
        }

        $this->load->view('layout/main', $data); 
    }
}