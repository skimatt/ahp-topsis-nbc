<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Nbc extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'admin') {
            redirect('auth');
        }
    }

    public function training() {
        $data['total_data'] = $this->db->count_all('nbc_dataset');
        // Hitung berapa data baru di pengajuan_topik yang belum masuk dataset
        $data['data_baru'] = $this->db->query("SELECT COUNT(*) as jml FROM pengajuan_topik 
                                             WHERE status_validasi = 'diterima' 
                                             AND judul_topik NOT IN (SELECT judul_skripsi FROM nbc_dataset)")->row()->jml;
        
        $data['konten'] = 'admin/nbc_training_v'; 
        $this->load->view('layout/templates_admin', $data);
    }

    public function proses_hitung() {
        // ==========================================================
        // LANGKAH 0: SINKRONISASI DATA (Menarik Judul Mahasiswa Baru)
        // ==========================================================
        $topik_baru = $this->db->query("SELECT judul_topik, deskripsi FROM pengajuan_topik 
                                       WHERE status_validasi = 'diterima' 
                                       AND judul_topik NOT IN (SELECT judul_skripsi FROM nbc_dataset)")->result_array();

        $count_sync = 0;
        foreach ($topik_baru as $tb) {
            $this->db->insert('nbc_dataset', [
                'judul_skripsi' => $tb['judul_topik'],
                'abstrak' => $tb['deskripsi'],
                'status_kelulusan' => 'tepat_waktu' // Judul yang diterima diasumsikan pola positif
            ]);
            $count_sync++;
        }

        // 1. Ambil semua dataset (termasuk yang baru saja disinkronkan)
        $dataset = $this->db->get('nbc_dataset')->result_array();
        
        if (empty($dataset)) {
            $this->session->set_flashdata('error', 'Gagal: Dataset kosong.');
            redirect('nbc/training');
        }

        // 2. Hitung Total Prior Probability
        $count_lancar = $this->db->where('status_kelulusan', 'tepat_waktu')->from('nbc_dataset')->count_all_results();
        $count_terlambat = $this->db->where('status_kelulusan', 'terlambat')->from('nbc_dataset')->count_all_results();

        // 3. Tokenisasi & Hitung Frekuensi Kata
        $vocab = [];
        foreach ($dataset as $row) {
            $clean_text = preg_replace("/[^a-zA-Z0-9\s]/", "", strtolower($row['judul_skripsi']));
            $words = explode(" ", $clean_text);
            
            foreach ($words as $w) {
                $w = trim($w);
                if (strlen($w) < 3) continue; 
                
                if (!isset($vocab[$w])) {
                    $vocab[$w] = ['lancar' => 0, 'terlambat' => 0];
                }
                
                if ($row['status_kelulusan'] == 'tepat_waktu') {
                    $vocab[$w]['lancar']++;
                } else {
                    $vocab[$w]['terlambat']++;
                }
            }
        }

        // 4. Update nbc_model
        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');
        $this->db->truncate('nbc_model');
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');

        foreach ($vocab as $kata => $frek) {
            // Menggunakan Laplace Smoothing sederhana (+1) agar tidak 0
            $p_lancar = ($frek['lancar'] + 1) / ($count_lancar + count($vocab));
            $p_terlambat = ($frek['terlambat'] + 1) / ($count_terlambat + count($vocab));

            $this->db->insert('nbc_model', [
                'kata'             => $kata,
                'prob_lancar'      => $p_lancar,
                'prob_terlambat'   => $p_terlambat,
                'jumlah_lancar'    => $frek['lancar'],
                'jumlah_terlambat' => $frek['terlambat']
            ]);
        }

        $msg = "Training Berhasil! " . ($count_sync > 0 ? "$count_sync judul baru berhasil dipelajari." : "Model diperbarui.");
        $this->session->set_flashdata('msg', $msg);
        redirect('nbc/hasil');
    }

    public function hasil() {
        $data['model_nbc'] = $this->db->get('nbc_model')->result_array();
        $data['konten'] = 'admin/nbc_hasil_v'; 
        $this->load->view('layout/templates_admin', $data);
    }
}