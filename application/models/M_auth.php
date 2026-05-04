<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_auth extends CI_Model {
    
    // Cek apakah username ada di database
    public function cek_login($username) {
        $this->db->where('username', $username);
        return $this->db->get('users')->row();
    }

    // [BARU] Simpan user baru ke database
    public function daftar_user($data) {
        return $this->db->insert('users', $data);
    }
}