<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_admin extends CI_Model {

    // ==========================================
    // 1. FUNGSI UMUM
    // ==========================================
    public function insert_data($table, $data) {
        $this->db->insert($table, $data);
    }
    public function update_data($table, $data, $where) {
        $this->db->where($where);
        $this->db->update($table, $data);
    }
    public function delete_data($where, $table) {
        $this->db->where($where);
        $this->db->delete($table);
    }
    public function count_all($table) {
        return $this->db->count_all($table);
    }

    // ==========================================
    // 2. MANAJEMEN MENU
    // ==========================================
    public function get_all_menu() {
        $this->db->select('menu.*, kategori_menu.nama_kategori');
        $this->db->from('menu');
        $this->db->join('kategori_menu', 'menu.id_kategori = kategori_menu.id', 'left');
        $this->db->order_by('menu.id', 'DESC');
        return $this->db->get()->result();
    }
    public function get_menu_by_id($id) {
        return $this->db->get_where('menu', ['id' => $id])->row();
    }

    // ==========================================
    // 3. MANAJEMEN KATEGORI
    // ==========================================
    public function get_kategori() {
        return $this->db->get('kategori_menu')->result();
    }
    public function get_kategori_by_id($id) {
        return $this->db->get_where('kategori_menu', ['id' => $id])->row();
    }

    // ==========================================
    // 4. MANAJEMEN USER
    // ==========================================
    public function get_all_users() {
        return $this->db->get('users')->result();
    }
    public function get_user_by_id($id) {
        return $this->db->get_where('users', ['id' => $id])->row();
    }

    // ==========================================
    // 5. MANAJEMEN BOOKING
    // ==========================================
    public function get_all_bookings() {
        $this->db->select('booking.*, customer.nama as nama_pemesan, customer.telepon as no_hp');
        $this->db->from('booking');
        $this->db->join('customer', 'booking.id_customer = customer.id', 'left');
        $this->db->order_by('booking.created_at', 'DESC');
        return $this->db->get()->result();
    }

    // ==========================================
    // 6. MANAJEMEN ARTIKEL
    // ==========================================
    public function get_all_artikel() {
        $this->db->select('artikel.*, kategori_artikel.nama_kategori, penulis.nama_penulis');
        $this->db->from('artikel');
        $this->db->join('kategori_artikel', 'artikel.id_kategori = kategori_artikel.id', 'left');
        $this->db->join('penulis', 'artikel.id_penulis = penulis.id', 'left');
        $this->db->order_by('artikel.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_artikel_by_id($id) {
        return $this->db->get_where('artikel', ['id' => $id])->row();
    }

    public function get_kategori_artikel() {
        return $this->db->get('kategori_artikel')->result();
    }

    public function get_penulis() {
        return $this->db->get('penulis')->result();
    }

    // ==========================================
    // 7. MANAJEMEN PROMOSI
    // ==========================================
    public function get_all_promosi() {
        return $this->db->order_by('id', 'DESC')->get('promosi')->result();
    }

    public function get_promosi_by_id($id) {
        return $this->db->get_where('promosi', ['id' => $id])->row();
    }

    // ==========================================
    // 8. DETAIL BOOKING (FITUR BARU)
    // ==========================================
    
    // Ambil data satu booking lengkap dengan info customer
    public function get_booking_by_id($id) {
        $this->db->select('booking.*, customer.nama as nama_pemesan, customer.telepon, customer.email');
        $this->db->from('booking');
        $this->db->join('customer', 'booking.id_customer = customer.id');
        $this->db->where('booking.id', $id);
        return $this->db->get()->row();
    }

    // Ambil item makanan yang dipesan pada booking tersebut
    public function get_booking_items($id_booking) {
        $this->db->select('booking_detail.*, menu.nama_menu, menu.gambar');
        $this->db->from('booking_detail');
        $this->db->join('menu', 'booking_detail.id_menu = menu.id');
        $this->db->where('booking_detail.id_booking', $id_booking);
        return $this->db->get()->result();
    }
}