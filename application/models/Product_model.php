<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends CI_Model {

    public function add_product($data){
        return $this->db->insert('products', $data);
    }

    public function get_all(){
        return $this->db->get('products')->result_array();
    }

    public function find_by_code($code){
        return $this->db->get_where('products', ['code' => $code])->row_array();
    }
}
