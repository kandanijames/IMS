<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Checkout extends CI_Controller
{
    function __construct()
    {
        parent::__construct();      
        $this->load->library('cart');
        $this->load->library('session');
        $this->load->model('Product_model');

    }

    public function process()
    {
        
        if (empty($this->cart->contents())) {
            $this->session->set_flashdata('error', 'Cart is empty, please add items first');
            redirect('pos/index');
        }

        $cart = $this->cart->contents();
        $total = 0;
        
        //check stock availability
        foreach($cart as $item){
            $product = $this->Product_model->all($item['id']);
            if ($item['qty']>$product->stock) {
                $this->session->set_flashdata('error', $product->name .  'does not have enough stock! ');
                redirect('pos/index');
            }
            $total += $item['subtotal'];
        }

        //deduct stock for each product
        foreach($cart as $items){
            $this->Product_model->deduct_stock($item['id'],$item['qty']);
            redirect('pos/index');
        }



        $subtotal = $this->cart->total();
        $tax      = round($subtotal * 0.16, 2);
        $total    = $subtotal + $tax;

        $received = (float) $this->input->post('amount_received');
        $change   = $received - $total;

        if ($change < 0) {
            $this->session->set_flashdata('error','Insufficient Amount!');
            redirect('pos/index');
        }

        $this->load->model('Order_model');
        $this->load->model('Order_item_model');

        $orderId = $this->Order_model->create([
            'customer_name' => 'Walk-in Customer',
            'subtotal'      => $subtotal,
            'tax'           => $tax,
            'total'         => $total,
        ]);

        foreach ($this->cart->contents() as $row) {
            $this->Order_item_model->create([
                'order_id'   => $orderId,
                'product_id' => $row['id'],
                'name'       => $row['name'],
                'price'      => $row['price'],
                'qty'        => $row['qty'],
                'line_total' => $row['subtotal'],
            ]);
        }

        $this->cart->destroy();
        $this->session->set_flashdata('success','Payment successful! Change: '. number_format($change, 2));

        redirect('checkout/success/'.$orderId);
    }

    public function success($id)
    {
        
        $this->load->view('checkout/success', ['order_id' => $id]);
    }
}
