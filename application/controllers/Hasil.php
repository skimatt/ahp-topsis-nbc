<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Hasil extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    /**
     * Menu Ranking untuk Dosen & Admin (Melihat Semua)
     */
    public function ranking() {
        $kriteria = $this->db->get('kriteria')->result_array();
        
        $this->db->select('p.id_topik, p.judul_topik, u.nama_lengkap as mahasiswa, p.id_mahasiswa');
        $this->db->from('pengajuan_topik p');
        $this->db->join('users u', 'u.id_user = p.id_mahasiswa');
        $topik = $this->db->get()->result_array();

        if (empty($topik)) {
            $data['ranking'] = [];
        } else {
            $data['ranking'] = $this->_hitung_topsis($topik, $kriteria);
        }

        $data['konten'] = 'dosen/hasil_prioritas_v'; 
        $this->load->view('layout/templates_dosen', $data);
    }

    /**
     * Menu Hasil Rekomendasi untuk Mahasiswa (Hanya Milik Sendiri)
     */
    public function rekomendasi() {
        $id_mhs = $this->session->userdata('id_user');
        
        $kriteria = $this->db->get('kriteria')->result_array();
        
        $this->db->select('p.id_topik, p.judul_topik, u.nama_lengkap as mahasiswa, p.id_mahasiswa');
        $this->db->from('pengajuan_topik p');
        $this->db->join('users u', 'u.id_user = p.id_mahasiswa');
        $all_topik = $this->db->get()->result_array();

        $data['my_rank'] = null;
        $data['posisi'] = 0;

        if (!empty($all_topik)) {
            $hasil_ranking = $this->_hitung_topsis($all_topik, $kriteria);
            
            // Mencari data spesifik mahasiswa yang login
            foreach ($hasil_ranking as $index => $r) {
                if ($r['id_mahasiswa'] == $id_mhs) {
                    $data['my_rank'] = $r;
                    $data['posisi'] = $index + 1;
                    break;
                }
            }
        }

        $data['konten'] = 'mahasiswa/rekomendasi_v';
        $this->load->view('layout/templates_mhs', $data);
    }

    /**
     * PRIVATE ENGINE: Logika Perhitungan TOPSIS (AHP + NBC)
     * Mengikuti langkah Normalisasi, Jarak Ideal, dan Preferensi
     */
    private function _hitung_topsis($topik, $kriteria) {
        $matriks = [];
        foreach ($topik as $t) {
            foreach ($kriteria as $k) {
                // Ambil rata-rata nilai dari tabel penilaian_topik
                $this->db->select_avg('nilai_input');
                $val = $this->db->get_where('penilaian_topik', [
                    'id_topik' => $t['id_topik'], 
                    'id_kriteria' => $k['id_kriteria']
                ])->row()->nilai_input;
                $matriks[$t['id_topik']][$k['id_kriteria']] = ($val != null) ? (float)$val : 0;
            }
        }

        // 1. Hitung Pembagi Normalisasi
        $pembagi = [];
        foreach ($kriteria as $k) {
            $sum_sq = 0;
            foreach ($topik as $t) {
                $sum_sq += pow($matriks[$t['id_topik']][$k['id_kriteria']], 2);
            }
            $pembagi[$k['id_kriteria']] = sqrt($sum_sq);
        }

        // 2. Matriks Normalisasi Terbobot (V) & Solusi Ideal (A+ / A-)
        $v = [];
        $ideal_pos = [];
        $ideal_neg = [];
        foreach ($kriteria as $k) {
            $temp_v = [];
            foreach ($topik as $t) {
                $norm = ($pembagi[$k['id_kriteria']] > 0) ? ($matriks[$t['id_topik']][$k['id_kriteria']] / $pembagi[$k['id_kriteria']]) : 0;
                $v[$t['id_topik']][$k['id_kriteria']] = $norm * (float)$k['bobot_global'];
                $temp_v[] = $v[$t['id_topik']][$k['id_kriteria']];
            }

            if (!empty($temp_v)) {
                // Karena semua kriteria (C1, C2, C3) adalah BENEFIT
                $ideal_pos[$k['id_kriteria']] = max($temp_v);
                $ideal_neg[$k['id_kriteria']] = min($temp_v);
            } else {
                $ideal_pos[$k['id_kriteria']] = 0;
                $ideal_neg[$k['id_kriteria']] = 0;
            }
        }

        // 3. Hitung Jarak (D) & Nilai Preferensi (V)
        $hasil_akhir = [];
        foreach ($topik as $t) {
            $d_pos = 0; $d_neg = 0;
            foreach ($kriteria as $k) {
                $d_pos += pow($v[$t['id_topik']][$k['id_kriteria']] - $ideal_pos[$k['id_kriteria']], 2);
                $d_neg += pow($v[$t['id_topik']][$k['id_kriteria']] - $ideal_neg[$k['id_kriteria']], 2);
            }
            $dist_pos = sqrt($d_pos);
            $dist_neg = sqrt($d_neg);
            
            // Rumus Vi = D- / (D+ + D-)
            $preferensi = ($dist_pos + $dist_neg > 0) ? ($dist_neg / ($dist_pos + $dist_neg)) : 0;
            
            $hasil_akhir[] = [
                'id_mahasiswa' => $t['id_mahasiswa'],
                'mahasiswa' => $t['mahasiswa'],
                'judul' => $t['judul_topik'],
                'nilai' => $preferensi
            ];
        }

        // 4. Ranking dari yang terbesar
        usort($hasil_akhir, function($a, $b) {
            return $b['nilai'] <=> $a['nilai'];
        });

        return $hasil_akhir;
    }
}