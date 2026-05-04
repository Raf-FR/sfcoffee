<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_booking extends CI_Model {

    // ==================================================
    // 1. FUNGSI SIMPAN BOOKING + MENU
    // ==================================================
    public function simpan_booking($data_customer, $data_booking, $items_menu = []) {
        $this->db->trans_start(); // Mulai Transaksi Database

        // A. Proses Customer
        // Cek apakah customer sudah ada (berdasarkan email/telepon)
        $this->db->where('email', $data_customer['email']);
        $this->db->or_where('telepon', $data_customer['telepon']);
        $customer = $this->db->get('customer')->row();

        if ($customer) {
            // JIKA ADA: Ambil ID-nya DAN UPDATE DATANYA
            $id_customer = $customer->id;
            $this->db->where('id', $id_customer);
            $this->db->update('customer', $data_customer); // Update data terbaru
        } else {
            // JIKA BELUM ADA: Simpan data baru
            $this->db->insert('customer', $data_customer);
            $id_customer = $this->db->insert_id();
        }

        // B. Proses Booking Utama
        $data_booking['id_customer'] = $id_customer;
        $this->db->insert('booking', $data_booking);
        $id_booking = $this->db->insert_id();

        // C. Proses Detail Menu (Jika ada pesanan makanan)
        $total_transaksi = 0;
        if (!empty($items_menu)) {
            foreach ($items_menu as $item) {
                // Ambil harga terbaru dari database menu untuk keamanan
                $menu_db = $this->db->get_where('menu', ['id' => $item['id_menu']])->row();
                
                if ($menu_db) {
                    $subtotal = $menu_db->harga * $item['jumlah'];
                    $total_transaksi += $subtotal;

                    $detail = [
                        'id_booking'   => $id_booking,
                        'id_menu'      => $item['id_menu'],
                        'jumlah'       => $item['jumlah'],
                        'harga_satuan' => $menu_db->harga,
                        'subtotal'     => $subtotal
                    ];
                    $this->db->insert('booking_detail', $detail);
                }
            }
            
            // Update total transaksi di tabel booking
            $this->db->where('id', $id_booking);
            $this->db->update('booking', ['total_transaksi' => $total_transaksi]);
        }

        $this->db->trans_complete(); // Selesai Transaksi
        
        return $this->db->trans_status(); 
    }

    // ==================================================
    // 2. FUNGSI AMBIL DATA BY KODE
    // ==================================================
    public function get_booking_by_kode($kode) {
        // Ambil Data Booking & Customer
        $this->db->select('booking.*, customer.nama, customer.email, customer.telepon');
        $this->db->from('booking');
        $this->db->join('customer', 'booking.id_customer = customer.id');
        $this->db->where('booking.kode_booking', $kode);
        $booking = $this->db->get()->row();

        if ($booking) {
            // Ambil Detail Pesanan Makanannya
            $this->db->select('booking_detail.*, menu.nama_menu');
            $this->db->from('booking_detail');
            $this->db->join('menu', 'booking_detail.id_menu = menu.id');
            $this->db->where('booking_detail.id_booking', $booking->id);
            $booking->pesanan = $this->db->get()->result(); 
        }

        return $booking;
    }

    // ==================================================
    // 3. FUNGSI CEK BOOKING
    // ==================================================
    public function cek_booking($kode) {
        return $this->get_booking_by_kode($kode);
    }
}