<?php
class M_Auth extends CI_Model {
    public function cek_login($username) {
        return $this->db->get_where('users', ['username' => $username])->row_array();
    }
}