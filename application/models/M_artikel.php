<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_artikel extends CI_Model {

    // [UPDATE] Tambahkan default null agar bisa ambil semua data
    public function get_all_artikel($limit = null, $start = 0) {
        $this->db->select('artikel.*, penulis.nama_penulis, kategori_artikel.nama_kategori, kategori_artikel.slug as slug_kategori');
        $this->db->from('artikel');
        $this->db->join('penulis', 'penulis.id = artikel.id_penulis', 'left');
        $this->db->join('kategori_artikel', 'kategori_artikel.id = artikel.id_kategori', 'left');
        $this->db->where('artikel.status', 'published');
        $this->db->order_by('artikel.created_at', 'DESC');
        
        // Jika ada limit, pakai limit. Jika null, ambil semua.
        if ($limit != null) {
            $this->db->limit($limit, $start);
        }
        
        return $this->db->get()->result();
    }

    public function get_artikel_by_slug($slug) {
        $this->db->select('artikel.*, penulis.nama_penulis, kategori_artikel.nama_kategori, kategori_artikel.slug as slug_kategori');
        $this->db->from('artikel');
        $this->db->join('penulis', 'penulis.id = artikel.id_penulis', 'left');
        $this->db->join('kategori_artikel', 'kategori_artikel.id = artikel.id_kategori', 'left');
        $this->db->where('artikel.slug', $slug);
        return $this->db->get()->row();
    }

    public function get_recent_sidebar($limit = 5) {
        $this->db->select('judul, slug, gambar, created_at');
        $this->db->from('artikel');
        $this->db->where('status', 'published');
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    public function get_kategori() {
        return $this->db->get('kategori_artikel')->result();
    }
}