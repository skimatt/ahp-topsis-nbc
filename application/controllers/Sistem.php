<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sistem extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Proteksi: Hanya Admin yang bisa mengakses menu Reset Sistem
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'admin') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki hak akses untuk menu ini.');
            redirect('dashboard');
        }
    }

    /**
     * Menampilkan halaman Reset Data
     */
    public function reset() {
        $data['title'] = 'Sistem Control - Reset Data';
        $data['konten'] = 'admin/reset_v'; 
        $this->load->view('layout/templates_admin', $data);
    }

    /**
     * Mengeksekusi penghapusan data secara masal
     */
    public function eksekusi_reset() {
        // Mengambil input konfirmasi dari user
        $konfirmasi = $this->input->post('konfirmasi');

        // Validasi: Harus mengetik "HAPUS SEMUA" dengan tepat
        if ($konfirmasi === 'HAPUS SEMUA') {
            
            // Matikan pengecekan relasi (Foreign Key) agar truncate berhasil
            $this->db->query('SET FOREIGN_KEY_CHECKS = 0');

            // 1. Hapus hasil akhir perangkingan
            $this->db->truncate('hasil_ranking');
            
            // 2. Hapus data penilaian kriteria (C1-C3)
            $this->db->truncate('penilaian_topik');
            
            // 3. Hapus data pengajuan judul mahasiswa
            $this->db->truncate('pengajuan_topik');
            
            // 4. Hapus data perbandingan AHP dosen (jika ingin reset bobot juga)
            $this->db->truncate('ahp_nilai_dosen');
            
            // 5. Reset bobot global kriteria ke 0
            $this->db->update('kriteria', ['bobot_global' => 0]);

            // Catatan: nbc_dataset (data historis) tidak di-truncate 
            // agar Admin tidak perlu upload ulang data latihan setiap tahun.

            $this->db->query('SET FOREIGN_KEY_CHECKS = 1');

            // Set notifikasi sukses
            $this->session->set_flashdata('msg', 'Sistem berhasil dibersihkan! Semua data pengajuan dan penilaian telah dihapus.');
            redirect('dashboard');

        } else {
            // Jika input salah, kembalikan ke halaman reset dengan pesan error
            $this->session->set_flashdata('error', 'Konfirmasi gagal! Silakan ketik kata kunci dengan benar.');
            redirect('sistem/reset');
        }
    }

    /**
     * Opsi Tambahan: Reset Model NBC saja
     */
    public function reset_model_nbc() {
        $this->db->truncate('nbc_model');
        $this->session->set_flashdata('msg', 'Model pengetahuan NBC telah dikosongkan.');
        redirect('sistem/reset');
    }
}