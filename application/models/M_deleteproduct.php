<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_deleteproduct extends CI_Model {
    public function __construct() {
        parent::__construct();
    }

    public function get_products(){
        $query = $this->db->get('products');
        return $query->result();
    }

    public function delete($id){

        $this->db->where('code',$id);
        return $this->db->delete('products');
    }

    
}
