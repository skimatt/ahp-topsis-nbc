<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kriteria extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'admin') {
            redirect('auth');
        }
    }

    public function index() {
    $data['kriteria'] = $this->db->get('kriteria')->result_array();
    $data['konten'] = 'admin/kriteria_list_v'; 
    $this->load->view('layout/templates_admin', $data);
}

    public function simpan() {
        $id = $this->input->post('id_kriteria');
        $data = [
            'kode_kriteria' => $this->input->post('kode_kriteria'),
            'nama_kriteria' => $this->input->post('nama_kriteria'),
            'atribut'       => $this->input->post('atribut'),
            'sumber_nilai'  => $this->input->post('sumber_nilai')
        ];

        if ($id) {
            $this->db->where('id_kriteria', $id);
            $this->db->update('kriteria', $data);
            $this->session->set_flashdata('msg', 'Data kriteria berhasil diperbarui!');
        } else {
            $this->db->insert('kriteria', $data);
            $this->session->set_flashdata('msg', 'Kriteria baru berhasil ditambahkan!');
        }
        redirect('kriteria');
    }

    public function hapus($id) {
        $this->db->delete('kriteria', ['id_kriteria' => $id]);
        $this->session->set_flashdata('msg', 'Kriteria berhasil dihapus!');
        redirect('kriteria');
    }
}