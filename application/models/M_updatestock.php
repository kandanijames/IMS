<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_updatestock extends CI_Model {

    // Get all products
    public function get_all_products() {
        return $this->db->get('products')->result();
    }

    // Get single product by ID
    public function get_product($id) {
        return $this->db->get_where('products', ['id' => $id])->row();
    }

    // Update stock
    public function update_stock($id, $new_stock) {
        $this->db->where('id', $id);
        return $this->db->update('products', ['stock' => $new_stock]);
    }
}
