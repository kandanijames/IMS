<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_modifyproduct extends CI_Model {
    public function __construct() {
        parent::__construct();
    }

    public function invoice($sale_id) {
        $data['sale'] = $this->Sales_model->get_sale($sale_id);
        $data['items'] = $this->Sales_model->get_sale_items($sale_id);
        $this->load->view('invoice', $data);
    }
}