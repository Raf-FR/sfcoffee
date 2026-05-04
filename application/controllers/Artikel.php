<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Artikel extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->model('M_artikel');
        $this->load->model('M_home');
        $this->load->helper(['url', 'text', 'date']);
    }

    public function index() {
        $data['title'] = 'Blog & Artikel - SF Coffee';
        $data['info'] = $this->M_home->get_info_cafe();
        
        // [UPDATE] Ambil SEMUA artikel (tanpa limit) agar bisa difilter JS
        $data['artikel'] = $this->M_artikel->get_all_artikel(); 
        
        $data['recent_posts'] = $this->M_artikel->get_recent_sidebar();
        $data['kategori'] = $this->M_artikel->get_kategori();
        
        $data['page'] = 'artikel_list';
        $this->load->view('layout/main', $data);
    }

    public function baca($slug = NULL) {
        if ($slug === NULL) redirect('artikel');
        
        $data['detail'] = $this->M_artikel->get_artikel_by_slug($slug);
        if (empty($data['detail'])) show_404();
        
        $data['title'] = $data['detail']->judul;
        $data['info'] = $this->M_home->get_info_cafe();
        $data['recent_posts'] = $this->M_artikel->get_recent_sidebar();
        $data['kategori'] = $this->M_artikel->get_kategori();
        
        $data['page'] = 'artikel_detail';
        $this->load->view('layout/main', $data);
    }
}