<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_menu extends CI_Model {

    // 1. Ambil Semua Menu
    public function get_all_menu() {
        $this->db->select('menu.*, kategori_menu.nama_kategori');
        $this->db->from('menu');
        $this->db->join('kategori_menu', 'menu.id_kategori = kategori_menu.id', 'left');
        $this->db->order_by('menu.id', 'DESC'); 
        return $this->db->get()->result();
    }

    // 2. Ambil Menu Berdasarkan Kategori
    public function get_menu_by_kategori($keyword) {
        $this->db->select('menu.*, kategori_menu.nama_kategori');
        $this->db->from('menu');
        $this->db->join('kategori_menu', 'menu.id_kategori = kategori_menu.id', 'left');
        $this->db->like('kategori_menu.nama_kategori', $keyword); 
        return $this->db->get()->result();
    }

    // 3. Ambil Detail 1 Menu
    public function get_menu_by_id($id) {
        $this->db->select('menu.*, kategori_menu.nama_kategori');
        $this->db->from('menu');
        $this->db->join('kategori_menu', 'menu.id_kategori = kategori_menu.id', 'left');
        $this->db->where('menu.id', $id);
        return $this->db->get()->row();
    }

    // [BARU] 4. Ambil Daftar Kategori untuk Tombol Filter
    public function get_all_kategori() {
        return $this->db->get('kategori_menu')->result();
    }
}