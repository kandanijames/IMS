<?php
class User_model extends CI_Model {

    protected $table = 'users';

    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }

    public function user_exists($username) {
        return $this->db->where('username', $username)
                        ->get($this->table)
                        ->num_rows() > 0;
    }

    public function get_by_username($username) {
        return $this->db->select('userid, username, firstname, lastname, password, role, first_login')
                        ->from($this->table)
                        ->where('username', $username)
                        ->get()
                        ->row();
    }

    public function get_by_id($userid) {
        return $this->db->select('userid, username, firstname, lastname, password, role, first_login')
                        ->from($this->table)
                        ->where('userid', $userid)
                        ->get()
                        ->row();
    }

    public function update_password($userid, $new_pass) {
        return $this->db->where('userid', $userid)
                        ->update($this->table, [
                            'password'    => $new_pass,
                            'first_login' => 0
                        ]);
    }
}
