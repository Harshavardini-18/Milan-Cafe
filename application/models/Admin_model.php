<?php
class Admin_model extends CI_Model {

    public function create_admin($username, $hashed_password) {
        // Prevent duplicate usernames
        $existing = $this->db->get_where('admin_login', ['username' => $username])->row();
        if ($existing) return false;

        $data = [
            'username' => $username,
            'password' => $hashed_password
        ];

        return $this->db->insert('admin_login', $data);
    }

    public function get_admin($username) {
        return $this->db->get_where('admin_login', ['username' => $username])->row();
    }
}
