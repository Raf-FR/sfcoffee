<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        $this->load->model('M_admin');
        $this->load->library('upload');
        $this->load->helper('text');
    }

    // ===============================================================
    // DASHBOARD
    // ===============================================================
    public function index() {
        $data['title'] = 'Dashboard - Admin Panel';
        $data['total_menu']     = $this->M_admin->count_all('menu');
        $data['total_kategori'] = $this->M_admin->count_all('kategori_menu');
        $data['total_user']     = $this->M_admin->count_all('users');
        $data['total_booking']  = $this->M_admin->count_all('booking');
        $data['total_promosi']  = $this->M_admin->count_all('promosi'); 
        
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/dashboard', $data);
        $this->load->view('admin/layout/footer');
    }

    // ===============================================================
    // MANAJEMEN MENU
    // ===============================================================
    public function menu() {
        $data['title'] = 'Manajemen Menu';
        $data['menu']  = $this->M_admin->get_all_menu();
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/menu/index', $data);
        $this->load->view('admin/layout/footer');
    }

    public function menu_tambah() {
        $data['title'] = 'Tambah Menu';
        $data['kategori'] = $this->M_admin->get_kategori();
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/menu/tambah', $data);
        $this->load->view('admin/layout/footer');
    }

    public function menu_simpan() {
        $config['upload_path'] = './assets/img/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['file_name'] = 'menu_' . time();
        $this->upload->initialize($config);
        
        $gambar = 'default.jpg';
        if ($this->upload->do_upload('gambar')) {
            $gambar = $this->upload->data('file_name');
        }

        $data = [
            'nama_menu'      => $this->input->post('nama_menu'),
            'id_kategori'    => $this->input->post('id_kategori'),
            'harga'          => $this->input->post('harga'),
            'status'         => $this->input->post('status'),
            'rekomendasi'    => $this->input->post('rekomendasi'),
            'deskripsi'      => $this->input->post('deskripsi'),
            'is_best_seller' => $this->input->post('is_best_seller') ? 1 : 0,
            'gambar'         => $gambar
        ];

        $this->M_admin->insert_data('menu', $data);
        $this->session->set_flashdata('pesan', '<div class="alert alert-success">Menu berhasil ditambahkan!</div>');
        redirect('admin/menu');
    }

    public function menu_edit($id) {
        $data['title'] = 'Edit Menu';
        $data['menu'] = $this->M_admin->get_menu_by_id($id);
        $data['kategori'] = $this->M_admin->get_kategori();
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/menu/edit', $data);
        $this->load->view('admin/layout/footer');
    }

    public function menu_update() {
        $id = $this->input->post('id');
        $config['upload_path'] = './assets/img/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['file_name'] = 'menu_' . time();
        $this->upload->initialize($config);
        
        $data = [
            'nama_menu'      => $this->input->post('nama_menu'),
            'id_kategori'    => $this->input->post('id_kategori'),
            'harga'          => $this->input->post('harga'),
            'status'         => $this->input->post('status'),
            'rekomendasi'    => $this->input->post('rekomendasi'),
            'deskripsi'      => $this->input->post('deskripsi'),
            'is_best_seller' => $this->input->post('is_best_seller') ? 1 : 0
        ];

        if ($this->upload->do_upload('gambar')) {
            $data['gambar'] = $this->upload->data('file_name');
        }

        $this->M_admin->update_data('menu', $data, ['id' => $id]);
        $this->session->set_flashdata('pesan', '<div class="alert alert-success">Menu berhasil diupdate!</div>');
        redirect('admin/menu');
    }

    public function menu_hapus($id) {
        $this->M_admin->delete_data(['id' => $id], 'menu');
        $this->session->set_flashdata('pesan', '<div class="alert alert-success">Menu berhasil dihapus!</div>');
        redirect('admin/menu');
    }

    // ===============================================================
    // MANAJEMEN KATEGORI
    // ===============================================================
    public function kategori() {
        $data['title'] = 'Manajemen Kategori';
        $data['kategori'] = $this->M_admin->get_kategori();
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/kategori/index', $data);
        $this->load->view('admin/layout/footer');
    }

    public function kategori_tambah() {
        $data['title'] = 'Tambah Kategori';
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/kategori/tambah', $data);
        $this->load->view('admin/layout/footer');
    }

    public function kategori_simpan() {
        $this->M_admin->insert_data('kategori_menu', ['nama_kategori' => $this->input->post('nama_kategori')]);
        $this->session->set_flashdata('pesan', '<div class="alert alert-success">Kategori berhasil ditambahkan!</div>');
        redirect('admin/kategori');
    }

    public function kategori_edit($id) {
        $data['title'] = 'Edit Kategori';
        $data['kategori'] = $this->M_admin->get_kategori_by_id($id);
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/kategori/edit', $data);
        $this->load->view('admin/layout/footer');
    }

    public function kategori_update() {
        $this->M_admin->update_data('kategori_menu', ['nama_kategori' => $this->input->post('nama_kategori')], ['id' => $this->input->post('id')]);
        $this->session->set_flashdata('pesan', '<div class="alert alert-success">Kategori berhasil diupdate!</div>');
        redirect('admin/kategori');
    }

    public function kategori_hapus($id) {
        $this->M_admin->delete_data(['id' => $id], 'kategori_menu');
        $this->session->set_flashdata('pesan', '<div class="alert alert-success">Kategori berhasil dihapus!</div>');
        redirect('admin/kategori');
    }

    // ===============================================================
    // MANAJEMEN ARTIKEL
    // ===============================================================
    public function artikel() {
        $data['title'] = 'Manajemen Artikel';
        $data['artikel'] = $this->M_admin->get_all_artikel();
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/artikel/index', $data);
        $this->load->view('admin/layout/footer');
    }

    public function artikel_tambah() {
        $data['title'] = 'Buat Artikel Baru';
        $data['kategori'] = $this->M_admin->get_kategori_artikel();
        $data['penulis'] = $this->M_admin->get_penulis();
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/artikel/tambah', $data);
        $this->load->view('admin/layout/footer');
    }

    public function artikel_simpan() {
        $this->load->helper('url');
        $config['upload_path'] = './assets/img/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['file_name'] = 'artikel_' . time();
        $this->upload->initialize($config);

        $gambar = 'default.jpg';
        if ($this->upload->do_upload('gambar')) {
            $gambar = $this->upload->data('file_name');
        }

        $data = [
            'judul' => $this->input->post('judul'),
            'slug' => url_title($this->input->post('judul'), 'dash', TRUE),
            'id_kategori' => $this->input->post('id_kategori'),
            'id_penulis' => $this->input->post('id_penulis'),
            'konten' => $this->input->post('konten'),
            'status' => $this->input->post('status'),
            'gambar' => $gambar,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->M_admin->insert_data('artikel', $data);
        $this->session->set_flashdata('pesan', '<div class="alert alert-success">Artikel berhasil diterbitkan!</div>');
        redirect('admin/artikel');
    }

    public function artikel_edit($id) {
        $data['title'] = 'Edit Artikel';
        $data['artikel'] = $this->M_admin->get_artikel_by_id($id);
        $data['kategori'] = $this->M_admin->get_kategori_artikel();
        $data['penulis'] = $this->M_admin->get_penulis();
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/artikel/edit', $data);
        $this->load->view('admin/layout/footer');
    }

    public function artikel_update() {
        $this->load->helper('url');
        $id = $this->input->post('id');
        $config['upload_path'] = './assets/img/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['file_name'] = 'artikel_' . time();
        $this->upload->initialize($config);

        $data = [
            'judul' => $this->input->post('judul'),
            'slug' => url_title($this->input->post('judul'), 'dash', TRUE),
            'id_kategori' => $this->input->post('id_kategori'),
            'id_penulis' => $this->input->post('id_penulis'),
            'konten' => $this->input->post('konten'),
            'status' => $this->input->post('status')
        ];

        if ($this->upload->do_upload('gambar')) {
            $data['gambar'] = $this->upload->data('file_name');
        }

        $this->M_admin->update_data('artikel', $data, ['id' => $id]);
        $this->session->set_flashdata('pesan', '<div class="alert alert-success">Artikel berhasil diperbarui!</div>');
        redirect('admin/artikel');
    }

    public function artikel_hapus($id) {
        $artikel = $this->M_admin->get_artikel_by_id($id);
        if ($artikel->gambar && $artikel->gambar != 'default.jpg' && file_exists('./assets/img/' . $artikel->gambar)) {
            unlink('./assets/img/' . $artikel->gambar);
        }
        $this->M_admin->delete_data(['id' => $id], 'artikel');
        $this->session->set_flashdata('pesan', '<div class="alert alert-success">Artikel berhasil dihapus!</div>');
        redirect('admin/artikel');
    }

    // ===============================================================
    // MANAJEMEN USER
    // ===============================================================
    public function users() {
        $data['title'] = 'Manajemen User';
        $data['users'] = $this->M_admin->get_all_users();
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/users/index', $data);
        $this->load->view('admin/layout/footer');
    }

    public function users_tambah() {
        $data['title'] = 'Tambah User';
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/users/tambah', $data);
        $this->load->view('admin/layout/footer');
    }

    public function users_simpan() {
        $data = [
            'nama_lengkap' => $this->input->post('nama_lengkap'),
            'username' => $this->input->post('username'),
            'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT)
        ];
        $this->M_admin->insert_data('users', $data);
        $this->session->set_flashdata('pesan', '<div class="alert alert-success">User berhasil ditambahkan!</div>');
        redirect('admin/users');
    }

    public function users_edit($id) {
        $data['title'] = 'Edit User';
        $data['user'] = $this->M_admin->get_user_by_id($id);
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/users/edit', $data);
        $this->load->view('admin/layout/footer');
    }

    public function users_update() {
        $id = $this->input->post('id');
        $data = [
            'nama_lengkap' => $this->input->post('nama_lengkap'),
            'username' => $this->input->post('username')
        ];
        if ($this->input->post('password')) {
            $data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
        }
        $this->M_admin->update_data('users', $data, ['id' => $id]);
        $this->session->set_flashdata('pesan', '<div class="alert alert-success">User berhasil diupdate!</div>');
        redirect('admin/users');
    }

    public function users_hapus($id) {
        if ($id == $this->session->userdata('id_user')) {
            $this->session->set_flashdata('pesan', '<div class="alert alert-danger">Tidak bisa menghapus akun sendiri!</div>');
        } else {
            $this->M_admin->delete_data(['id' => $id], 'users');
            $this->session->set_flashdata('pesan', '<div class="alert alert-success">User berhasil dihapus!</div>');
        }
        redirect('admin/users');
    }

    // ===============================================================
    // MANAJEMEN BOOKING (UPDATED: Detail, Print, Tolak)
    // ===============================================================
    public function booking() {
        $data['title'] = 'Data Pesanan Masuk (Booking)';
        $data['booking'] = $this->M_admin->get_all_bookings();
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/booking/index', $data);
        $this->load->view('admin/layout/footer');
    }

    // FITUR: LIHAT DETAIL BOOKING
    public function booking_detail($id) {
        $data['title'] = 'Detail Booking';
        $data['booking'] = $this->M_admin->get_booking_by_id($id);
        $data['items']   = $this->M_admin->get_booking_items($id);
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/booking/detail', $data); 
        $this->load->view('admin/layout/footer');
    }

    // FITUR: UBAH STATUS (TERIMA/SELESAI)
    public function booking_status($id, $status) {
        $data = ['status' => $status];
        // Jika diterima, reset alasan tolak (jaga-jaga)
        if($status == 'konfirmasi') { 
            $data['alasan_tolak'] = null; 
        }
        $this->M_admin->update_data('booking', $data, ['id' => $id]);
        $this->session->set_flashdata('pesan', '<div class="alert alert-success">Status berhasil diubah!</div>');
        redirect('admin/booking');
    }

    // FITUR: TOLAK BOOKING DENGAN ALASAN
    public function booking_tolak() {
        $id = $this->input->post('id_booking');
        $alasan = $this->input->post('alasan_tolak');

        $data = [
            'status' => 'batal',
            'alasan_tolak' => $alasan
        ];

        $this->M_admin->update_data('booking', $data, ['id' => $id]);
        $this->session->set_flashdata('pesan', '<div class="alert alert-danger">Booking berhasil ditolak.</div>');
        // Kembali ke halaman sebelumnya (bisa index atau detail)
        $referer = $this->input->server('HTTP_REFERER');
        redirect($referer ? $referer : 'admin/booking');
    }

    // FITUR: CETAK NOTA
    public function booking_print($id) {
        // Ambil data tanpa load header/footer admin agar tampilan nota bersih
        $data['booking'] = $this->M_admin->get_booking_by_id($id);
        $data['items']   = $this->M_admin->get_booking_items($id);
        $this->load->view('admin/booking/cetak', $data);
    }

    public function booking_hapus($id) {
        $this->M_admin->delete_data(['id' => $id], 'booking');
        $this->session->set_flashdata('pesan', '<div class="alert alert-success">Data booking berhasil dihapus!</div>');
        redirect('admin/booking');
    }

    // ===============================================================
    // MANAJEMEN PROMOSI
    // ===============================================================
    public function promosi() {
        $data['title'] = 'Kelola Promosi';
        $data['promosi'] = $this->M_admin->get_all_promosi();
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/promosi/index', $data);
        $this->load->view('admin/layout/footer');
    }

    public function promosi_tambah() {
        $data['title'] = 'Tambah Promosi';
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/promosi/tambah', $data);
        $this->load->view('admin/layout/footer');
    }

    public function promosi_simpan() {
        $config['upload_path']   = './assets/img/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['file_name']     = 'promo_' . time();
        $this->upload->initialize($config);

        $gambar = 'default.jpg';
        if ($this->upload->do_upload('gambar')) {
            $gambar = $this->upload->data('file_name');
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

        $this->M_admin->insert_data('promosi', $data);
        $this->session->set_flashdata('pesan', '<div class="alert alert-success">Promosi Berhasil Ditambahkan!</div>');
        redirect('admin/promosi');
    }

    public function promosi_edit($id) {
        $data['title'] = 'Edit Promosi';
        $data['p'] = $this->M_admin->get_promosi_by_id($id);
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/promosi/edit', $data);
        $this->load->view('admin/layout/footer');
    }

    public function promosi_update() {
        $id = $this->input->post('id');
        $config['upload_path']   = './assets/img/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['file_name']     = 'promo_' . time();
        $this->upload->initialize($config);

        $data = [
            'judul'           => $this->input->post('judul'),
            'deskripsi'       => $this->input->post('deskripsi'),
            'tanggal_mulai'   => $this->input->post('tanggal_mulai'),
            'tanggal_selesai' => $this->input->post('tanggal_selesai'),
            'diskon_persen'   => $this->input->post('diskon_persen'),
            'status'          => $this->input->post('status')
        ];

        if ($this->upload->do_upload('gambar')) {
            $data['gambar'] = $this->upload->data('file_name');
        }

        $this->M_admin->update_data('promosi', $data, ['id' => $id]);
        $this->session->set_flashdata('pesan', '<div class="alert alert-success">Promosi Berhasil Diupdate!</div>');
        redirect('admin/promosi');
    }

    public function promosi_hapus($id) {
        $data = $this->M_admin->get_promosi_by_id($id);
        if ($data->gambar && $data->gambar != 'default.jpg' && file_exists('./assets/img/' . $data->gambar)) {
            unlink('./assets/img/' . $data->gambar);
        }
        $this->M_admin->delete_data(['id' => $id], 'promosi');
        $this->session->set_flashdata('pesan', '<div class="alert alert-success">Promosi Dihapus!</div>');
        redirect('admin/promosi');
    }
}