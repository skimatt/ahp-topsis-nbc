<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ahp extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Proteksi: Hanya dosen yang bisa mengakses
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'dosen') {
            redirect('auth');
        }
    }

    public function penilaian() {
        $data['kriteria'] = $this->db->get('kriteria')->result_array();
        $id_dosen = $this->session->userdata('id_user');

        // Mengambil nilai yang sudah pernah diinput oleh dosen ini
        $data['penilaian'] = $this->db->get_where('ahp_nilai_dosen', ['id_dosen' => $id_dosen])->result_array();
        
        $data['konten'] = 'dosen/ahp_v'; 
        $this->load->view('layout/templates_dosen', $data);
    }

    public function simpan_ahp() {
        $id_dosen = $this->session->userdata('id_user');
        $perbandingan = $this->input->post('nilai'); 

        if (empty($perbandingan)) {
            redirect('ahp/penilaian');
        }

        // 1. Simpan Data Perbandingan ke Tabel ahp_nilai_dosen
        $this->db->trans_start(); // Menggunakan transaction agar data aman
        $this->db->delete('ahp_nilai_dosen', ['id_dosen' => $id_dosen]);

        foreach ($perbandingan as $key => $nilai) {
            $ids = explode('-', $key);
            $this->db->insert('ahp_nilai_dosen', [
                'id_dosen' => $id_dosen,
                'id_kriteria_baris' => $ids[0],
                'id_kriteria_kolom' => $ids[1],
                'nilai' => $nilai
            ]);
        }
        $this->db->trans_complete();

        // 2. PROSES HITUNG EIGENVECTOR & UPDATE BOBOT GLOBAL DI TABEL KRITERIA
        $this->_hitung_dan_update_bobot();

        $this->session->set_flashdata('msg', 'Penilaian AHP berhasil disimpan & Bobot Global Kriteria telah diperbarui!');
        redirect('ahp/penilaian');
    }

    /**
     * Fungsi Privat untuk menghitung Bobot (Prioritas) AHP
     * Menggunakan rata-rata geometrik (jika lebih dari 1 dosen) atau rata-rata biasa
     */
    private function _hitung_dan_update_bobot() {
        $kriteria = $this->db->get('kriteria')->result_array();
        $n = count($kriteria);
        $matriks = [];

        // A. Konstruksi Matriks Perbandingan
        foreach ($kriteria as $i => $baris) {
            foreach ($kriteria as $j => $kolom) {
                if ($i == $j) {
                    $matriks[$i][$j] = 1; // Diagonal pasti 1
                } else {
                    // Ambil nilai dari database (diagregasi rata-rata dari semua dosen)
                    $this->db->select_avg('nilai');
                    $this->db->where('id_kriteria_baris', $baris['id_kriteria']);
                    $this->db->where('id_kriteria_kolom', $kolom['id_kriteria']);
                    $query = $this->db->get('ahp_nilai_dosen')->row();
                    
                    if ($query->nilai) {
                        $matriks[$i][$j] = (float)$query->nilai;
                    } else {
                        // Jika tidak ada data baris-kolom, cek kebalikannya (kolom-baris)
                        $this->db->select_avg('nilai');
                        $this->db->where('id_kriteria_baris', $kolom['id_kriteria']);
                        $this->db->where('id_kriteria_kolom', $baris['id_kriteria']);
                        $rev = $this->db->get('ahp_nilai_dosen')->row();
                        
                        $matriks[$i][$j] = ($rev->nilai) ? (1 / $rev->nilai) : 1;
                    }
                }
            }
        }

        // B. Hitung Jumlah per Kolom
        $total_kolom = array_fill(0, $n, 0);
        for ($j = 0; $j < $n; $j++) {
            for ($i = 0; $i < $n; $i++) {
                $total_kolom[$j] += $matriks[$i][$j];
            }
        }

        // C. Normalisasi & Hitung Eigenvector (Bobot)
        $bobot_global = [];
        for ($i = 0; $i < $n; $i++) {
            $jml_normalisasi_baris = 0;
            for ($j = 0; $j < $n; $j++) {
                $matriks_normalisasi = $matriks[$i][$j] / $total_kolom[$j];
                $jml_normalisasi_baris += $matriks_normalisasi;
            }
            // Rata-rata baris adalah bobot kriteria tersebut
            $bobot_global[$i] = $jml_normalisasi_baris / $n;
        }

        // D. UPDATE NILAI KE TABEL KRITERIA
        foreach ($kriteria as $index => $k) {
            $this->db->where('id_kriteria', $k['id_kriteria']);
            $this->db->update('kriteria', [
                'bobot_global' => $bobot_global[$index]
            ]);
        }
    }
}