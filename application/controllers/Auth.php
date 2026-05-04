<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_auth');
        $this->load->library('form_validation');
    }

    // --- HALAMAN LOGIN ---
    public function index() {
        // PERBAIKAN 1: Jika user sudah login, arahkan langsung ke ADMIN, bukan home
        if ($this->session->userdata('logged_in')) {
            redirect('admin'); 
        }
        $this->load->view('login');
    }

    // --- PROSES LOGIN ---
    public function process() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $user = $this->M_auth->cek_login($username);

        if ($user) {
            if (password_verify($password, $user->password)) {
                $sess_data = [
                    'id_user'   => $user->id,
                    'username'  => $user->username,
                    'nama'      => $user->nama_lengkap,
                    'logged_in' => TRUE
                ];
                $this->session->set_userdata($sess_data);
                
                // PERBAIKAN 2: Setelah sukses login, masuk ke ADMIN
                redirect('admin'); 
            } else {
                $this->session->set_flashdata('error', 'Password salah!');
                redirect('auth');
            }
        } else {
            $this->session->set_flashdata('error', 'Username tidak terdaftar!');
            redirect('auth');
        }
    }

    // --- LOGOUT ---
    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }

    // ==========================================
    // FITUR REGISTER
    // ==========================================

    public function register() {
        $this->load->view('register');
    }

    public function process_register() {
        $nama     = $this->input->post('nama_lengkap');
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $cek = $this->M_auth->cek_login($username);
        
        if ($cek) {
            $this->session->set_flashdata('error', 'Username sudah dipakai, cari yang lain!');
            redirect('auth/register');
        } else {
            $data = [
                'nama_lengkap' => $nama,
                'username'     => $username,
                'password'     => password_hash($password, PASSWORD_DEFAULT)
            ];

            $this->M_auth->daftar_user($data);

            $this->session->set_flashdata('error', 'Pendaftaran Berhasil! Silakan Login.'); 
            redirect('auth');
        }
    }
}