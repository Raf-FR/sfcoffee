<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_menu');
        $this->load->helper('text'); // Wajib load ini agar tidak error word_limiter
    }

    public function index() {
        $data['title'] = 'Daftar Menu - SF Coffee';
        $data['page']  = 'menu/index'; 
        
        // Ambil Data Menu
        $data['menu']  = $this->M_menu->get_all_menu();
        
        // [PERBAIKAN] Ambil Data Kategori agar tombol Filter muncul
        $data['kategori'] = $this->M_menu->get_all_kategori();
        
        $data['label'] = 'Semua Menu Kami';
        $this->load->view('layout/main', $data);
    }

    public function kategori($keyword) {
        $clean_keyword = str_replace('-', ' ', urldecode($keyword));
        $data['title'] = 'Kategori: ' . ucfirst($clean_keyword);
        $data['page']  = 'menu/index'; 
        
        // Ambil Data Menu sesuai filter
        $data['menu']  = $this->M_menu->get_menu_by_kategori($clean_keyword);
        
        // [PERBAIKAN] Tetap ambil Data Kategori agar tombol tidak hilang saat diklik
        $data['kategori'] = $this->M_menu->get_all_kategori();
        
        $data['label'] = 'Kategori: ' . ucfirst($clean_keyword);
        $this->load->view('layout/main', $data);
    }

    public function detail($id) {
        $menu = $this->M_menu->get_menu_by_id($id);
        if (!$menu) redirect('menu');

        $data['title'] = $menu->nama_menu . ' - SF Coffee';
        $data['page']  = 'menu/detail'; 
        $data['menu']  = $menu;
        
        // Tidak perlu kategori di halaman detail, tapi boleh jika footer memerlukannya
        $this->load->view('layout/main', $data);
    }
}