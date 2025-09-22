<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Invoice_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Fetch pending invoices with optional search and pagination
    public function get_pending_invoices($limit = 10, $offset = 0, $search = '') {
        $this->db->select('s.*, c.name as customer_name');
        $this->db->from('sales s');
        $this->db->join('customers c', 'c.id = s.customer_id', 'left');
        $this->db->where_in('s.status', ['unpaid', 'partially_paid']);

        if(!empty($search)) {
            $this->db->group_start();
            $this->db->like('s.invoice_no', $search);
            $this->db->or_like('c.name', $search);
            $this->db->group_end();
        }

        $this->db->order_by('s.id', 'DESC');
        $this->db->limit($limit, $offset);
        $invoices = $this->db->get()->result_array();

        foreach($invoices as &$inv) {
            $inv['days_left'] = null;
            if(!empty($inv['due_date'])) {
                $due = new DateTime($inv['due_date']);
                $today = new DateTime();
                $diff = $today->diff($due);
                $inv['days_left'] = (int)$diff->format('%r%a');
            }
            $inv['total']  = $inv['total'] ?? 0;
            $inv['paid']   = $inv['paid'] ?? 0;
            $inv['change'] = $inv['change'] ?? 0;
        }

        return $invoices;
    }

    // Count pending invoices
    public function count_pending_invoices($search = '') {
        $this->db->from('sales s');
        $this->db->join('customers c', 'c.id = s.customer_id', 'left');
        $this->db->where_in('s.status', ['unpaid', 'partially_paid']);
        if(!empty($search)) {
            $this->db->group_start();
            $this->db->like('s.invoice_no', $search);
            $this->db->or_like('c.name', $search);
            $this->db->group_end();
        }
        return $this->db->count_all_results();
    }

    // Get single invoice with items and payments
    public function get_invoice($sale_id) {
        $sale = $this->db->get_where('sales', ['id' => $sale_id])->row_array();
        if(!$sale) return false;

        $sale['total']  = $sale['total'] ?? 0;
        $sale['paid']   = $sale['paid'] ?? 0;
        $sale['change'] = $sale['change'] ?? 0;

        // Items
        $this->db->select('si.*, p.name as product_name, p.price as price, si.qty as quantity, si.line_total');
        $this->db->from('sale_items si');
        $this->db->join('products p', 'p.id = si.product_id', 'left');
        $this->db->where('si.sale_id', $sale_id);
        $sale['items'] = $this->db->get()->result_array();

        // Payments
        $sale['payments'] = $this->db->get_where('payments', ['sale_id' => $sale_id])->result_array();

        $customer = $this->db->get_where('customers', ['id' => $sale['customer_id']])->row_array();
        $sale['customer_name'] = $customer['name'] ?? null;

        return $sale;
    }

    // Create sale
    public function create_sale($customer_id, $items, $initial_payment = 0, $due_date = null) {
    if(empty($customer_id) || empty($items)) 
        return ['status'=>false,'message'=>'Customer and items required'];

    $this->db->trans_start();

    $total = 0;
    $valid_items = [];

    foreach($items as $item){
        $product_id = isset($item['product_id']) ? intval($item['product_id']) : 0;
        $qty = isset($item['qty']) ? intval($item['qty']) : 1; // default 1 if missing

        if($product_id <= 0 || $qty <= 0) continue; // skip invalid

        $product = $this->db->get_where('products', ['id'=>$product_id])->row_array();
        if(!$product) {
            $this->db->trans_rollback();
            return ['status'=>false,'message'=>"Product not found (ID: $product_id)"];
        }

        $price = floatval($product['price']);
        $line_total = $qty * $price;
        $total += $line_total;

        $valid_items[] = [
            'product_id'=>$product_id,
            'qty'=>$qty,
            'price'=>$price,
            'line_total'=>$line_total
        ];
    }

    if(empty($valid_items)){
        $this->db->trans_rollback();
        return ['status'=>false,'message'=>'No valid items to create sale'];
    }

    $invoice_no = 'INV'.date('YmdHis').substr(uniqid(), -4);
    $status = ($initial_payment >= $total) ? 'paid' : (($initial_payment > 0) ? 'partially_paid' : 'unpaid');

    $sale_data = [
        'invoice_no' => $invoice_no,
        'customer_id' => $customer_id,
        'total' => $total,
        'paid' => $initial_payment,
        'change' => max($initial_payment - $total,0),
        'created_at' => date('Y-m-d H:i:s'),
        'due_date' => $due_date,
        'status' => $status
    ];

    $this->db->insert('sales', $sale_data);
    $sale_id = $this->db->insert_id();

    foreach($valid_items as $item){
        $this->db->insert('sale_items', [
            'sale_id'=>$sale_id,
            'product_id'=>$item['product_id'],
            'qty'=>$item['qty'],
            'price'=>$item['price'],
            'line_total'=>$item['line_total']
        ]);

        // Update stock
        $this->db->set('stock','stock-'.$item['qty'],false);
        $this->db->where('id',$item['product_id']);
        $this->db->update('products');
    }

    // Record initial payment if >0
    if($initial_payment > 0){
        $this->db->insert('payments', [
            'sale_id'=>$sale_id,
            'amount'=>$initial_payment,
            'paid_at'=>date('Y-m-d H:i:s'),
            'method'=>'cash'
        ]);
    }

    $this->db->trans_complete();

    if($this->db->trans_status() === false){
        return ['status'=>false,'message'=>'Failed to create sale'];
    }

    return ['status'=>true,'message'=>'Sale created','sale_id'=>$sale_id];
}


    // Add payment to invoice
    public function add_payment($sale_id, $amount, $method = 'cash') {
        $invoice = $this->get_invoice($sale_id);
        if(!$invoice) return ['status'=>false,'message'=>'Invoice not found'];

        $this->db->trans_start();

        // Record payment
        $this->db->insert('payments', [
            'sale_id'=>$sale_id,
            'amount'=>$amount,
            'paid_at'=>date('Y-m-d H:i:s'),
            'method'=>$method
        ]);

        // Update invoice paid & status
        $paid = $invoice['paid'] + $amount;
        $status = ($paid >= $invoice['total']) ? 'paid' : 'partially_paid';

        $this->db->where('id',$sale_id);
        $this->db->update('sales', [
            'paid'=>$paid,
            'change'=>max($paid - $invoice['total'],0),
            'status'=>$status
        ]);

        $this->db->trans_complete();

        if($this->db->trans_status() === false){
            return ['status'=>false,'message'=>'Failed to record payment'];
        }

        return ['status'=>true,'message'=>'Payment added successfully'];
    }

    // Delete expired invoices (unpaid > 1 month)
    public function delete_expired_invoices() {
        $date = date('Y-m-d H:i:s', strtotime('-30 days'));
        $this->db->where_in('status',['unpaid','partially_paid']);
        $this->db->where('created_at <',$date);
        return $this->db->delete('sales');
    }
}
