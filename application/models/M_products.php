<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_products extends CI_Model {
    public function __construct() {
        parent::__construct();
    }

    public function add_user($data){

        $thi->db->insert('users',$data);
    }


    public function get_products(){
        $query = $this->db->get('products');
        return $query->result();
    }
    
}
