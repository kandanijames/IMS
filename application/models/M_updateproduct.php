<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_updateproduct extends CI_Model {

    public function get_products() {
        return $this->db->get('products')->result();
    }

    public function get_product($id) {
        return $this->db->where('id', $id)->get('products')->row();
    }

    public function update_product($id, $code, $name) {
        $data = [
            'code' => $code,
            'name' => $name
        ];
        return $this->db->where('id', $id)->update('products', $data);
    }
}
