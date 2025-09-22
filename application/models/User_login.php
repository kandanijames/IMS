<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_login extends CI_Model {
    public function __construct() {
        parent::__construct();
    }

    public function validate_user($username, $password) {
        
        $this->db->where('username', $username);
        $this->db->where('password', ($password));
        $query = $this->db->get('users');

        if ($query->num_rows() == 1) {
            return $query->row(); // Return user data
        } else {
            return false;
        }
    }
}
