<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dataset extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'admin') {
            redirect('auth');
        }
    }

    public function index() {
        $data['dataset'] = $this->db->get('nbc_dataset')->result_array();
        $data['konten'] = 'admin/dataset_v'; 
        $this->load->view('layout/templates_admin', $data);
    }

    public function simpan() {
        $id = $this->input->post('id_data');
        $data = [
            'judul_skripsi'   => $this->input->post('judul_skripsi'),
            'abstrak'         => $this->input->post('abstrak'),
            'kategori_topik'  => $this->input->post('kategori_topik'),
            'status_kelulusan'=> $this->input->post('status_kelulusan')
        ];

        if ($id) {
            $this->db->where('id_data', $id);
            $this->db->update('nbc_dataset', $data);
            $this->session->set_flashdata('msg', 'Dataset berhasil diperbarui!');
        } else {
            $this->db->insert('nbc_dataset', $data);
            $this->session->set_flashdata('msg', 'Data latih baru berhasil ditambahkan!');
        }
        redirect('dataset');
    }

    public function hapus($id) {
        $this->db->delete('nbc_dataset', ['id_data' => $id]);
        $this->session->set_flashdata('msg', 'Data berhasil dihapus dari dataset!');
        redirect('dataset');
    }
}