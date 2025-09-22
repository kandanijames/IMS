<?php
class Cart extends CI_Controller
{
    
    function __construct()
    {
        parent::__construct();      
        $this->load->library('cart');

    }

    public function add()
    {
        $this->load->model('Product_model');

        if ($this->input->post('product_id')) {
            $product = $this->Product_model->find($this->input->post('product_id'));
        } elseif ($this->input->post('product_code')) {
            $product = $this->Product_model->findByCode($this->input->post('product_code'));
        }

        if ($product) {
            $this->cart->insert([
                'id'    => $product['id'],
                'qty'   => 1,
                'price' => $product['price'],
                'name'  => $product['name']
            ]);
        }

        redirect('/');
    }

    public function update()
    {
        foreach ($this->input->post('cart') as $rowid => $item) {
            $this->cart->update([
                'rowid' => $rowid,
                'qty'   => $item['qty']
            ]);
        }
        redirect('/');
    }

    public function remove()
    {
        $rowid = $this->input->post('rowid');
        $this->cart->remove($rowid);
        redirect('/');
    }

    public function clear()
    {
        $this->cart->destroy();
        redirect('/');
    }
}
