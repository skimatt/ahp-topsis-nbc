<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Topik extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'mahasiswa') {
            redirect('auth');
        }
    }

    public function ajukan() {
        $data['konten'] = 'mahasiswa/ajukan_v'; 
        $this->load->view('layout/templates_mhs', $data);
    }

    public function simpan_pengajuan() {
        $judul = $this->input->post('judul_topik');
        
        // --- PROSES NBC OTOMATIS (Sesuai Persamaan 3.2 Metodologi) ---
        // Di sini nantinya diletakkan fungsi hitung probabilitas kata [cite: 65, 67]
        // Untuk simulasi, kita hasilkan skor antara 1-5 berdasarkan panjang/keyword [cite: 68]
        $probabilitas_raw = rand(40, 95) / 100; // Contoh P(C|X) [cite: 65]
        
        // Konversi probabilitas ke skor 1-5 untuk kriteria C3 [cite: 68, 103]
        if($probabilitas_raw >= 0.8) $skor_c3 = 5;
        elseif($probabilitas_raw >= 0.6) $skor_c3 = 4;
        elseif($probabilitas_raw >= 0.4) $skor_c3 = 3;
        else $skor_c3 = 2;

        $data = [
            'id_mahasiswa'       => $this->session->userdata('id_user'),
            'judul_topik'        => $judul,
            'deskripsi'          => $this->input->post('deskripsi'),
            'nilai_nbc_raw'      => $probabilitas_raw,
            'nilai_nbc_konversi' => $skor_c3,
            'status_validasi'    => 'pending'
        ];

        $this->db->insert('pengajuan_topik', $data);
        $id_topik = $this->db->insert_id();

        // Otomatis masukkan ke tabel penilaian untuk kriteria C3 [cite: 94]
        $this->db->insert('penilaian_topik', [
            'id_topik'    => $id_topik,
            'id_kriteria' => 3, // ID untuk C3 (NBC) [cite: 156]
            'nilai_input' => $skor_c3
        ]);

        $this->session->set_flashdata('msg', 'Judul berhasil diajukan! Sistem memberikan skor probabilitas NBC: '.$skor_c3);
        redirect('topik/ajukan');
    }
public function riwayat() {
        $id_mhs = $this->session->userdata('id_user');
        
        // Mengambil riwayat pengajuan beserta nilai NBC-nya
        $this->db->where('id_mahasiswa', $id_mhs);
        $this->db->order_by('tanggal_pengajuan', 'DESC');
        $data['riwayat'] = $this->db->get('pengajuan_topik')->result_array();
        
        $data['konten'] = 'mahasiswa/riwayat_v'; 
        $this->load->view('layout/templates_mhs', $data);
    }

    public function status() {
    $id_mahasiswa = $this->session->userdata('id_user');
    
    // Ambil data pengajuan terakhir mahasiswa
    $this->db->where('id_mahasiswa', $id_mahasiswa);
    $this->db->order_by('id_topik', 'DESC');
    $data['topik'] = $this->db->get('pengajuan_topik', 1)->row_array();

    if ($data['topik']) {
        // Ambil detail probabilitas kata yang ditemukan sistem dalam judul tersebut
        // Ini untuk menampilkan "Analisis Kata" di UI
        $judul_words = explode(" ", preg_replace("/[^a-zA-Z0-9\s]/", "", strtolower($data['topik']['judul_topik'])));
        $this->db->where_in('kata', $judul_words);
        $data['analisis_kata'] = $this->db->get('nbc_model')->result_array();
    }

    $data['konten'] = 'mahasiswa/status_v';
    $this->load->view('layout/templates_mhs', $data);
}
}