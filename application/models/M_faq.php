<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_faq extends CI_Model {

    public function get_all_faq() {
        $this->db->select('faq.*, kategori_faq.nama_kategori');
        $this->db->from('faq');
        // Gabungkan dengan tabel kategori agar bisa dikelompokkan
        $this->db->join('kategori_faq', 'kategori_faq.id = faq.id_kategori');
        $this->db->where('faq.status', 'aktif');
        // Urutkan berdasarkan urutan kategori, lalu urutan pertanyaan
        $this->db->order_by('kategori_faq.urutan', 'ASC');
        $this->db->order_by('faq.urutan', 'ASC');
        return $this->db->get()->result();
    }
}