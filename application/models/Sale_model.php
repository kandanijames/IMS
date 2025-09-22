<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sale_model extends CI_Model {

    public function __construct(){
        parent::__construct();
    }

    /**
     * Find product by barcode or id
     */
    public function find_product_by_code($code){
        $row = $this->db->get_where('products', ['code' => $code])->row_array();

        if(!$row) {
            log_message('error', "DB query returned no rows for code: ".$code);
        }
        return $row;
    }

    /**
     * Get product by id
     */
    public function get_product($id){
        return $this->db->get_where('products', ['id' => $id])->row_array();
    }

    /**
     * Process sale: $items = [ ['product_id'=>int,'qty'=>int,'price'=>decimal], ... ]
     * returns ['status'=>true,'sale_id'=>..,'invoice_no'=>..] or ['status'=>false,'message'=>...]
     */
    public function process_sale($items, $paid){
        if(empty($items)) return ['status'=>false, 'message'=>'Cart is empty'];

        $total = 0;

        // start transaction
        $this->db->trans_start();

        // create invoice_no (simple)
        $invoice_no = 'INV'.date('YmdHis').mt_rand(100,999);

        // insert sales header with 0 total first (we’ll update later)
        $this->db->insert('sales', [
            'invoice_no' => $invoice_no,
            'total'      => 0,
            'paid'       => $paid,
            'change'     => 0,
            'created_at' => date('Y-m-d H:i:s'),
            'customer_id'  => NULL,        // always walk-in
            'status'       => 'paid',      // POS = always paid
            'due_date'     => NULL
        ]);
        $sale_id = $this->db->insert_id();

        // loop items: check stock, deduct, insert line
        foreach($items as $it){
            // always fetch product from DB (don’t trust frontend price)
            $product = $this->db->query(
                "SELECT * FROM products WHERE id = ? FOR UPDATE", 
                [$it['product_id']]
            )->row_array();

            if(!$product){
                $this->db->trans_rollback();
                return ['status'=>false, 'message'=>"Product ID {$it['product_id']} not found"];
            }
            if($product['stock'] < $it['qty']){
                $this->db->trans_rollback();
                return ['status'=>false, 'message'=>"Insufficient stock for {$product['name']}"];
            }

            // deduct stock
            $newstock = $product['stock'] - $it['qty'];
            $this->db->update('products', ['stock' => $newstock], ['id' => $it['product_id']]);

            // calculate line total with DB price
            $price = $product['price'];
            $line_total = $price * $it['qty'];
            $total += $line_total;

            // insert line
            $this->db->insert('sale_items', [
                'sale_id'    => $sale_id,
                'product_id' => $it['product_id'],
                'qty'        => $it['qty'],
                'price'      => $price,
                'line_total' => $line_total
            ]);
        }

        // update sales header with correct totals
        $this->db->update('sales', [
            'total'  => $total,
            'change' => max(0, $paid - $total)
        ], ['id' => $sale_id]);

        $this->db->trans_complete();

        if($this->db->trans_status() === FALSE){
            return ['status'=>false, 'message'=>'Failed to complete sale (DB error)'];
        }

        return [
            'status'     => true,
            'sale_id'    => $sale_id,
            'invoice_no' => $invoice_no,
            'total'      => $total,
            'paid'       => $paid,
            'change'     => max(0, $paid - $total)
        ];
    }

    /**
     * Get sale (header + items)
     */
    public function get_sale($sale_id){
        // Fetch sale header
        $sale = $this->db->get_where('sales', ['id' => $sale_id])->row_array();
        if(!$sale){
            return false;
        }

        // Fetch related items
        $items = $this->db->select('si.*, p.name, p.code')
                          ->from('sale_items si')
                          ->join('products p', 'si.product_id = p.id', 'left')
                          ->where('si.sale_id', $sale_id)
                          ->get()
                          ->result_array();

        $sale['items'] = $items;
        return $sale;
    }
}
