<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Promosi extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Cek Login Admin (Sesuaikan dengan sistem login Anda)
        if (!$this->session->userdata('username')) { redirect('auth'); }
        
        $this->load->model('M_promosi');
        $this->load->library('form_validation');
    }

    public function index() {
        $data['title'] = 'Kelola Promosi';
        $data['promosi'] = $this->M_promosi->get_all();

        // Sesuaikan path ini dengan struktur template admin Anda
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar');
        $this->load->view('admin/promosi/index', $data);
        $this->load->view('admin/layout/footer');
    }

    public function tambah() {
        $this->form_validation->set_rules('judul', 'Judul Promo', 'required');
        $this->form_validation->set_rules('tanggal_mulai', 'Tanggal Mulai', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Tambah Promosi';
            $this->load->view('admin/layout/header', $data);
            $this->load->view('admin/layout/sidebar');
            $this->load->view('admin/promosi/form_tambah');
            $this->load->view('admin/layout/footer');
        } else {
            $gambar = $this->_upload_gambar();
            
            $data = [
                'judul'           => $this->input->post('judul'),
                'deskripsi'       => $this->input->post('deskripsi'),
                'tanggal_mulai'   => $this->input->post('tanggal_mulai'),
                'tanggal_selesai' => $this->input->post('tanggal_selesai'),
                'diskon_persen'   => $this->input->post('diskon_persen'),
                'status'          => $this->input->post('status'),
                'gambar'          => $gambar
            ];

            $this->M_promosi->insert($data);
            $this->session->set_flashdata('message', '<div class="alert alert-success">Promosi Berhasil Ditambahkan!</div>');
            redirect('admin/promosi');
        }
    }

    public function edit($id) {
        $data['title'] = 'Edit Promosi';
        $data['p'] = $this->M_promosi->get_by_id($id);

        $this->form_validation->set_rules('judul', 'Judul Promo', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/layout/header', $data);
            $this->load->view('admin/layout/sidebar');
            $this->load->view('admin/promosi/form_edit', $data);
            $this->load->view('admin/layout/footer');
        } else {
            $upload_image = $_FILES['gambar']['name'];
            if ($upload_image) {
                $gambar = $this->_upload_gambar();
            } else {
                $gambar = $this->input->post('gambar_lama');
            }

            $data = [
                'judul'           => $this->input->post('judul'),
                'deskripsi'       => $this->input->post('deskripsi'),
                'tanggal_mulai'   => $this->input->post('tanggal_mulai'),
                'tanggal_selesai' => $this->input->post('tanggal_selesai'),
                'diskon_persen'   => $this->input->post('diskon_persen'),
                'status'          => $this->input->post('status'),
                'gambar'          => $gambar
            ];

            $this->M_promosi->update($id, $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success">Data Berhasil Diupdate!</div>');
            redirect('admin/promosi');
        }
    }

    public function hapus($id) {
        $data = $this->M_promosi->get_by_id($id);
        if ($data->gambar && file_exists('./assets/img/' . $data->gambar)) {
            unlink('./assets/img/' . $data->gambar);
        }
        $this->M_promosi->delete($id);
        $this->session->set_flashdata('message', '<div class="alert alert-danger">Promosi Dihapus!</div>');
        redirect('admin/promosi');
    }

    private function _upload_gambar() {
        $config['upload_path']   = './assets/img/';
        $config['allowed_types'] = 'jpg|png|jpeg';
        $config['max_size']      = 5048; // 5MB
        $config['file_name']     = 'promo_' . time();
        $this->load->library('upload', $config);

        if ($this->upload->do_upload('gambar')) {
            return $this->upload->data('file_name');
        }
        return 'default.jpg';
    }
}