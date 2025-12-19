<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Alternatif extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'admin') {
            redirect('auth');
        }
    }

    public function index() {
        // Mengambil semua judul (alternatif) yang masuk dari mahasiswa
        $this->db->select('p.*, u.nama_lengkap as mahasiswa');
        $this->db->from('pengajuan_topik p');
        $this->db->join('users u', 'u.id_user = p.id_mahasiswa');
        $data['alternatif'] = $this->db->get()->result_array();

        $data['konten'] = 'admin/alternatif_v'; 
        $this->load->view('layout/templates_admin', $data);
    }

    public function hapus($id) {
        $this->db->delete('pengajuan_topik', ['id_topik' => $id]);
        $this->session->set_flashdata('msg', 'Alternatif (Judul) berhasil dihapus dari sistem.');
        redirect('alternatif');
    }
}