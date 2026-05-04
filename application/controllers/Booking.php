<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Booking extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_booking');
        $this->load->library('form_validation');
    }

    // Halaman Form Booking
    public function index() {
        $data['title'] = 'Reservasi Meja & Pesan Menu - SF Coffee';
        
        // [BARU] Ambil data menu & kategori untuk fitur pesan makan
        $data['kategori'] = $this->db->get('kategori_menu')->result();
        // Hanya ambil menu yang tersedia
        $data['menu_list'] = $this->db->get_where('menu', ['status' => 'tersedia'])->result();

        $data['page']  = 'booking'; 
        $this->load->view('layout/main', $data);
    }

    // Proses Simpan Booking
    public function submit() {
        // Validasi Input
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('telepon', 'No WhatsApp', 'required|numeric');
        $this->form_validation->set_rules('tanggal', 'Tanggal', 'required');
        $this->form_validation->set_rules('jam', 'Jam', 'required');
        $this->form_validation->set_rules('jumlah', 'Jumlah Orang', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->index(); 
        } else {
            // 1. Data Customer
            $data_customer = [----
                'nama'    => $this->input->post('nama'),
                'email'   => $this->input->post('email'),
                'telepon' => $this->input->post('telepon'),
                'alamat'  => '-' 
            ];

            // 2. Kode Booking
            $kode_booking = 'BKG-' . rand(1000, 9999);

            // 3. Data Booking
            $data_booking = [
                'kode_booking'    => $kode_booking,
                'tanggal_booking' => $this->input->post('tanggal'),
                'waktu_booking'   => $this->input->post('jam'),
                'jumlah_orang'    => $this->input->post('jumlah'),
                'catatan'         => $this->input->post('catatan'),
                'status'          => 'pending'--
            ];

            // 4. [BARU] Ambil Data Pesanan Makanan dari Form
            // Input berupa array: name="menu_===[id_menu]"
            $menu_qty = $this->input->post('menu_qty'); 
            $items_to_save = [];

            if (!empty($menu_qty)) {
                foreach ($menu_qty as $id_menu => $qty) {
                    if ($qty > 0) {
                        $items_to_save[] = [
                            'id_menu' => $id_menu,
                            'jumlah'  => $qty
                        ];
                    }
                }
            }

            // 5. Kirim ke Model (Customer + Booking + Menu)
            $simpan = $this->M_booking->simpan_booking($data_customer, $data_booking, $items_to_save);

            if ($simpan) {
                redirect('booking/sukses/' . $kode_booking);
            } else {
                $this->session->set_flashdata('pesan', '<div class="alert alert-danger">Gagal membuat booking. Silakan coba lagi.</div>');
                redirect('booking');
            }
        }
    }

    // Halaman Sukses
    public function sukses($kode) {
        $data['title'] = 'Booking Berhasil';
        $data['booking'] = $this->M_booking->get_booking_by_kode($kode);
        
        if(!$data['booking']) { redirect('booking'); }

        $this->load->view('booking_sukses', $data);
    }
}