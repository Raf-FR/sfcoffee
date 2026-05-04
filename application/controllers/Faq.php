<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Faq extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->model('M_faq');
        $this->load->model('M_home');
        $this->load->helper('url');
    }
    public function index() {
        $data['title'] = 'FAQ - SF Coffee';
        $data['info'] = $this->M_home->get_info_cafe();
        $raw_faq = $this->M_faq->get_all_faq();
        $grouped_faq = [];
        foreach ($raw_faq as $row) {
            $grouped_faq[$row->nama_kategori][] = $row;
        }
        $data['faq_list'] = $grouped_faq;
        
        $data['page'] = 'faq';
        $this->load->view('layout/main', $data);
    }
}