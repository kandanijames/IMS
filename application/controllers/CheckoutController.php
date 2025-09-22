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
public function process()
{
    $cart = new CartLib();
    $items = $cart->contents();
    if (empty($items)) {
        return redirect()->to('/')->with('error','Cart empty');
    }

    $subtotal = $cart->total();
    $tax      = round($subtotal * 0.16, 2); // optional VAT
    $total    = $subtotal + $tax;

    $received = (float) $this->request->getPost('amount_received');
    $change   = $received - $total;

    if ($change < 0) {
        return redirect()->back()->with('error','Insufficient payment!');
    }

    // Save order
    $orderModel = new OrderModel();
    $orderId = $orderModel->insert([
        'customer_name'  => 'Walk-in Customer',
        'customer_email' => '',
        'customer_phone' => '',
        'subtotal'       => $subtotal,
        'tax'            => $tax,
        'total'          => $total,
    ], true);

    // Save items
    $itemModel = new OrderItemModel();
    foreach ($items as $row) {
        $itemModel->insert([
            'order_id'   => $orderId,
            'product_id' => $row['id'],
            'name'       => $row['name'],
            'price'      => $row['price'],
            'qty'        => $row['qty'],
            'line_total' => $row['price'] * $row['qty'],
        ]);
    }

    $cart->clear();

    return redirect()->to('/checkout/success/'.$orderId)
                     ->with('success',"Sale complete. Change: $".$change);
}
