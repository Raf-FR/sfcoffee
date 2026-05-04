<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_promosi extends CI_Model {

    // Ambil semua data (terbaru di atas)
    public function get_all() {
        return $this->db->order_by('id', 'DESC')->get('promosi')->result();
    }

    // Ambil 1 data by ID
    public function get_by_id($id) {
        return $this->db->get_where('promosi', ['id' => $id])->row();
    }

    // Hitung total data (untuk Dashboard)
    public function count_all() {
        return $this->db->count_all('promosi');
    }

    // Insert Data
    public function insert($data) {
        return $this->db->insert('promosi', $data);
    }

    // Update Data
    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('promosi', $data);
    }

    // Delete Data
    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete('promosi');
    }
}