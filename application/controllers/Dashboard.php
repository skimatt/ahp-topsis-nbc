<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    public function index() {
        $role = $this->session->userdata('role');
        $id_user = $this->session->userdata('id_user');
        $data['role'] = $role;
        $data['konten'] = $role . '/dashboard_v'; 

        // --- DATA KHUSUS ADMIN ---
        if ($role == 'admin') {
            $data['count_mhs'] = $this->db->where('role', 'mahasiswa')->from('users')->count_all_results();
            $data['count_dsn'] = $this->db->where('role', 'dosen')->from('users')->count_all_results();
            $data['count_topik'] = $this->db->count_all('pengajuan_topik');
            $data['count_dataset'] = $this->db->count_all('nbc_dataset');
            
            $data['nbc_ready'] = $this->db->count_all('nbc_model') > 0;
            $data['ahp_ready'] = $this->db->where('bobot_global >', 0)->from('kriteria')->count_all_results() > 0;
            
            $this->load->view('layout/templates_admin', $data);

        // --- DATA KHUSUS DOSEN ---
        } elseif ($role == 'dosen') {
            // Judul yang belum dinilai oleh dosen yang sedang login
            $query_pending = "SELECT id_topik FROM pengajuan_topik 
                              WHERE id_topik NOT IN (SELECT id_topik FROM penilaian_topik WHERE id_dosen = $id_user)";
            $data['pending_penilaian'] = $this->db->query($query_pending)->num_rows();
            
            $data['total_pengajuan'] = $this->db->count_all('pengajuan_topik');
            
            // Cek apakah dosen sudah melakukan perbandingan kriteria AHP
            $this->db->where('id_dosen', $id_user); 
            $data['ahp_filled'] = $this->db->from('ahp_nilai_dosen')->count_all_results() > 0;

            $this->load->view('layout/templates_dosen', $data);

        // --- DATA KHUSUS MAHASISWA ---
        } else {
            // 1. Ambil data pengajuan topik terakhir milik mahasiswa
            $this->db->where('id_mahasiswa', $id_user);
            $this->db->order_by('id_topik', 'DESC');
            $data['my_topik'] = $this->db->get('pengajuan_topik', 1)->row_array();
            
            // 2. Hitung total judul yang sudah berstatus 'diterima' secara global
            $data['total_approved'] = $this->db->where('status_validasi', 'diterima')->from('pengajuan_topik')->count_all_results();

            // 3. Logika DYNAMIC PROGRESS: Cek apakah hasil ranking (V) sudah ada
            // Kita panggil fungsi hitung ranking untuk mendapatkan variabel $my_rank
            $data['my_rank'] = $this->_cek_hasil_topsis($id_user);

            $this->load->view('layout/templates_mhs', $data);
        }
    }

    /**
     * Fungsi Helper untuk mengecek apakah nilai TOPSIS mahasiswa sudah keluar
     * Digunakan untuk menggerakkan Progress Bar di Dashboard ke tahap 100%
     */
    private function _cek_hasil_topsis($id_mhs) {
        // Ambil data topik yang sudah dinilai dosen (diterima)
        $this->db->where(['id_mahasiswa' => $id_mhs, 'status_validasi' => 'diterima']);
        $topik = $this->db->get('pengajuan_topik')->row_array();

        if (!$topik) return null;

        // Cek apakah sudah ada input nilai kriteria di penilaian_topik (C1 & C2)
        // Jika ada minimal 1 nilai dari dosen, kita anggap proses TOPSIS bisa diakses
        $cek_nilai = $this->db->get_where('penilaian_topik', ['id_topik' => $topik['id_topik']])->num_rows();
        
        return ($cek_nilai > 0) ? $topik : null;
    }
}