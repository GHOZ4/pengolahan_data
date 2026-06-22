<?php
class Auth_model extends CI_Model {

    public function cek_login($username,$password) {
        return $this->db->get_where('user', [
            'username' => $username,
            'password' => $password
        ])->row();
    }

}