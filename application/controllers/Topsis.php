<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Topsis extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Proteksi akses: Hanya untuk role Dosen
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'dosen') {
            redirect('auth');
        }
    }

    public function penilaian() {
    $id_dosen = $this->session->userdata('id_user');

    $this->db->select('p.*, u.nama_lengkap as mahasiswa, MIN(pt.id_penilaian) as sudah_dinilai');
    $this->db->from('pengajuan_topik p');
    $this->db->join('users u', 'u.id_user = p.id_mahasiswa');
    // Join khusus untuk dosen yang login
    $this->db->join('penilaian_topik pt', 'pt.id_topik = p.id_topik AND pt.id_dosen = ' . $id_dosen, 'left');
    
    // KUNCI PERBAIKAN: Tambahkan Group By ID Topik agar tidak double
    $this->db->group_by('p.id_topik'); 
    
    $this->db->order_by('p.tanggal_pengajuan', 'DESC');
    
    $data['topik'] = $this->db->get()->result_array();
    $data['kriteria_subjektif'] = $this->db->get_where('kriteria', ['sumber_nilai' => 'input_dosen'])->result_array();
    
    $data['konten'] = 'dosen/topsis_penilaian_v'; 
    $this->load->view('layout/templates_dosen', $data);
}
    public function simpan_penilaian() {
        $id_topik = $this->input->post('id_topik');
        $id_dosen = $this->session->userdata('id_user');
        $nilai    = $this->input->post('nilai'); 

        if (empty($nilai) || !$id_topik) {
            $this->session->set_flashdata('err', 'Data penilaian tidak lengkap!');
            redirect('topsis/penilaian');
        }

        $this->db->trans_start(); 

        foreach ($nilai as $id_kriteria => $skor) {
            $where = [
                'id_topik'    => $id_topik, 
                'id_kriteria' => $id_kriteria, 
                'id_dosen'    => $id_dosen
            ];
            
            $existing = $this->db->get_where('penilaian_topik', $where)->row();

            if ($existing) {
                $this->db->where($where)->update('penilaian_topik', ['nilai_input' => $skor]);
            } else {
                $this->db->insert('penilaian_topik', [
                    'id_topik'    => $id_topik,
                    'id_kriteria' => $id_kriteria,
                    'id_dosen'    => $id_dosen,
                    'nilai_input' => $skor
                ]);
            }
        }

        // UPDATE STATUS: Sesuai ENUM database Anda ('diterima')
        $this->db->where('id_topik', $id_topik);
        $this->db->update('pengajuan_topik', ['status_validasi' => 'diterima']);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('err', 'Gagal menyimpan penilaian.');
        } else {
            $this->session->set_flashdata('msg', 'Penilaian disimpan & status diperbarui menjadi Diterima!');
        }

        redirect('topsis/penilaian');
    }
}