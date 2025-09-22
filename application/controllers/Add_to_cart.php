<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Modify_product extends CI_Controller {
        function __construct()
        {
            parent::__construct();      
            $this->load->model('M_modifyproduct');
            $this->load->library('session');
            $this->load->helper('url');
            $this->load->helper('form');

        }

        public function add_to_cart() {
            $product_id = $this->input->post('product_id');
            $quantity = $this->input->post('quantity');

            $product = $this->Product_model->get_product($product_id);

            $data = array(
                'id'      => $product->id,
                'qty'     => $quantity,
                'price'   => $product->price,
                'name'    => $product->name
            );

            $this->cart->insert($data);
            redirect('pos');
        }
}
