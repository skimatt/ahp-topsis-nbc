<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengguna extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Proteksi ketat: Hanya Admin yang bisa masuk
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'admin') {
            redirect('auth');
        }
    }

    public function index() {
        $data['users'] = $this->db->get('users')->result_array();
        $data['konten'] = 'admin/pengguna_v'; 
        $this->load->view('layout/templates_admin', $data);
    }

    public function simpan() {
        $id = $this->input->post('id_user');
        $username = $this->input->post('username');

        // --- VALIDASI USERNAME DUPLIKAT ---
        // Cek apakah username sudah dipakai oleh orang lain
        $this->db->where('username', $username);
        if ($id) {
            $this->db->where('id_user !=', $id); // Abaikan jika itu ID miliknya sendiri (saat edit)
        }
        $cek = $this->db->get('users')->row();

        if ($cek) {
            $this->session->set_flashdata('err', 'Gagal! Username <b>' . $username . '</b> sudah terdaftar di sistem.');
            redirect('pengguna');
            return; // Berhenti di sini
        }

        // --- PREPARASI DATA ---
        $data = [
            'username'     => $username,
            'nama_lengkap' => $this->input->post('nama_lengkap'),
            'role'         => $this->input->post('role'),
            'nidn_nim'     => $this->input->post('nidn_nim')
        ];

        // Update password hanya jika diisi (untuk edit) atau wajib diisi (untuk baru)
        $password = $this->input->post('password');
        if ($password) {
            $data['password'] = $password; // Jika ingin aman gunakan password_hash($password, PASSWORD_DEFAULT)
        }

        // --- EKSEKUSI ---
        if ($id) {
            $this->db->where('id_user', $id);
            $this->db->update('users', $data);
            $this->session->set_flashdata('msg', 'Data user ' . $username . ' berhasil diperbarui!');
        } else {
            // Jika user baru tapi password kosong, beri nilai default
            if (!$password) { $data['password'] = '12345'; } 
            
            $this->db->insert('users', $data);
            $this->session->set_flashdata('msg', 'User baru ' . $username . ' berhasil ditambahkan!');
        }
        
        redirect('pengguna');
    }

    public function hapus($id) {
        // Jangan biarkan admin menghapus dirinya sendiri
        if ($id == $this->session->userdata('id_user')) {
            $this->session->set_flashdata('err', 'Anda tidak dapat menghapus akun Anda sendiri!');
        } else {
            $this->db->delete('users', ['id_user' => $id]);
            $this->session->set_flashdata('msg', 'User berhasil dihapus!');
        }
        redirect('pengguna');
    }
}