<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_kalkulator extends CI_Model {

    // Ambil menu yang masuk budget
    private function get_all_menu_feasible($budget) {
        $this->db->where('harga <=', $budget);
        $this->db->where('status', 'tersedia');
        $this->db->order_by('rand()'); // Acak biar variatif
        return $this->db->get('menu')->result();
    }

    // --- ALGORITMA PERACIK PAKET ---
    // Mode: 'quality' (Mahal->Murah), 'quantity' (Murah->Mahal), 'balanced' (Acak)
    private function racik_paket($budget, $target_pax, $mode = 'balanced') {
        $items_terpilih = [];
        $total_harga = 0;
        $sisa_budget = $budget;

        $all_menu = $this->get_all_menu_feasible($budget);
        
        // Sorting berdasarkan Mode
        if ($mode == 'quality') {
            usort($all_menu, function($a, $b) { return $b->harga - $a->harga; });
        } elseif ($mode == 'quantity') {
            usort($all_menu, function($a, $b) { return $a->harga - $b->harga; });
        }

        // FASE 1: Menu Wajib per Orang (Makan + Minum)
        for ($i = 0; $i < $target_pax; $i++) {
            // Cari Makan
            foreach ($all_menu as $key => $menu) {
                if ($menu->id_kategori <= 2 && $menu->harga <= $sisa_budget) {
                    $items_terpilih[] = $menu;
                    $total_harga += $menu->harga;
                    $sisa_budget -= $menu->harga;
                    unset($all_menu[$key]);
                    break; 
                }
            }
            // Cari Minum
            foreach ($all_menu as $key => $menu) {
                if (($menu->id_kategori == 3 || $menu->id_kategori == 4) && $menu->harga <= $sisa_budget) {
                    $items_terpilih[] = $menu;
                    $total_harga += $menu->harga;
                    $sisa_budget -= $menu->harga;
                    unset($all_menu[$key]);
                    break;
                }
            }
        }

        // FASE 2: Habiskan Sisa Budget (Snack/Add-on)
        foreach ($all_menu as $menu) {
            if ($menu->harga <= $sisa_budget) {
                $items_terpilih[] = $menu;
                $total_harga += $menu->harga;
                $sisa_budget -= $menu->harga;
            }
            if ($sisa_budget < 2000) break; 
        }

        // Validasi: Harus memenuhi kebutuhan makan/minum dasar sesuai pax
        // Kita longgarkan sedikit untuk 'Anak Kos' (asal ada item terpilih, oke)
        if (empty($items_terpilih) || ($target_pax > 1 && count($items_terpilih) < $target_pax)) {
            return null;
        }

        return [
            'items' => $items_terpilih,
            'total' => $total_harga,
            'sisa' => $sisa_budget
        ];
    }

    public function rekomendasi($budget) {
        $hasil = [];

        // --- 1. PAKET ANAK KOS AKHIR BULAN (Survival Mode) ---
        // Muncul kalau budget mepet (< 25rb) atau request spesifik
        // Mode: Quantity (Cari yang paling murah biar dapet makan+minum)
        $kos = $this->racik_paket($budget, 1, 'quantity');
        if ($kos) {
            $hasil['anakkos'] = array_merge($kos, [
                'nama_paket' => 'Anak Kos Akhir Bulan 😭',
                'deskripsi' => 'Menu penyelamat hidup. Murah, kenyang, alhamdulillah.'
            ]);
        }

        // --- 2. PAKET JOMBLO (Standard Single) ---
        // Muncul jika budget lumayan (> 20rb), Mode: Balanced
        if ($budget >= 20000) {
            $jomblo = $this->racik_paket($budget, 1, 'balanced');
            if ($jomblo) {
                $hasil['jomblo'] = array_merge($jomblo, [
                    'nama_paket' => 'Paket Jomblo Happy 🧘',
                    'deskripsi' => 'Sendiri bukan berarti sepi, nikmati me-time berkualitas.'
                ]);
            }
        }

        // --- 3. PAKET PDKT (2 Orang - Approach) ---
        // Muncul di budget menengah (35rb+). Mode: Balanced (Aman)
        if ($budget >= 35000) {
            $pdkt = $this->racik_paket($budget, 2, 'balanced');
            if ($pdkt) {
                $hasil['pdkt'] = array_merge($pdkt, [
                    'nama_paket' => 'Paket PDKT 💕',
                    'deskripsi' => 'Menu aman buat first date. Gak kemahalan, gak murahan.'
                ]);
            }
        }

        // --- 4. PAKET BUCIN AKUT (2 Orang - Premium) ---
        // Muncul di budget tinggi (50rb+). Mode: Quality (Menu Enak)
        if ($budget >= 50000) {
            $bucin = $this->racik_paket($budget, 2, 'quality');
            if ($bucin) {
                $hasil['bucin'] = array_merge($bucin, [
                    'nama_paket' => 'Paket Bucin Akut 👩‍❤️‍💋‍👨',
                    'deskripsi' => 'Dunia milik berdua, yang lain ngontrak. Menu spesial!'
                ]);
            }
        }

        // --- 5. PAKET KELUARGA (3+ Orang) ---
        if ($budget >= 50000) {
            $target_pax = floor($budget / 15000); 
            if($target_pax < 3) $target_pax = 3; 
            $keluarga = $this->racik_paket($budget, $target_pax, 'quantity');
            if ($keluarga) {
                $hasil['keluarga'] = array_merge($keluarga, [
                    'nama_paket' => 'Paket Keluarga 👨‍👩‍👧‍👦',
                    'deskripsi' => 'Porsi keroyokan! Makin rame makin seru.'
                ]);
            }
        }

        // --- 6. PAKET RAPAT DPR (Sultan Only) ---
        if ($budget >= 100000) {
            $dpr = $this->racik_paket($budget, 4, 'quality');
            if ($dpr) {
                $hasil['dpr'] = array_merge($dpr, [
                    'nama_paket' => 'Paket Rapat DPR 👔',
                    'deskripsi' => 'Menu premium biar diskusinya lancar.'
                ]);
            }
        }

        return $hasil;
    }
}