<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_home extends CI_Model {

    // 1. Ambil Info Dasar Cafe
    public function get_info_cafe() {
        return $this->db->get('info_cafe')->row();
    }

    // 2. Ambil Kategori Menu
    public function get_kategori_menu() {
        $this->db->order_by('urutan', 'ASC');
        return $this->db->get('kategori_menu')->result();
    }

    // 3. Ambil Menu Rekomendasi (BEST SELLER)
    public function get_rekomendasi_menu() {
        $this->db->select('menu.*, kategori_menu.nama_kategori');
        $this->db->from('menu');
        $this->db->join('kategori_menu', 'menu.id_kategori = kategori_menu.id', 'left');
        
        // FILTER BEST SELLER
        $this->db->where('menu.is_best_seller', 1);
        
        // Filter status tersedia (biar menu habis tidak tampil di depan)
        $this->db->where('menu.status', 'tersedia'); 
        
        $this->db->limit(8); // Tampilkan maksimal 8 menu
        return $this->db->get()->result();
    }

    // 4. Ambil Artikel Terbaru
    public function get_recent_articles() {
        $this->db->limit(3);
        $this->db->order_by('created_at', 'DESC');
        $this->db->where('status', 'published');
        return $this->db->get('artikel')->result();
    }

    // 5. Ambil Promo Aktif
    public function get_active_promos($limit = null) {
        $this->db->where('status', 'aktif');
        $this->db->order_by('id', 'DESC');
        if ($limit != null) {
            $this->db->limit($limit);
        }
        return $this->db->get('promosi')->result();
    }

    // 6. Detail Promo
    public function get_promo_detail($id) {
        return $this->db->get_where('promosi', ['id' => $id])->row();
    }
}