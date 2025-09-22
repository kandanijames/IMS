<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model {

    // 1. Total sales (sum of all invoices)
    public function get_total_sales() {
        $this->db->select_sum('total');
        $query = $this->db->get('sales');
        return ($query->num_rows() > 0 && $query->row()->total !== null) 
               ? round((float)$query->row()->total, 2) 
               : 0.00;
    }

    // 2. Total stock available
    public function get_stock_count() {
        $this->db->select_sum('stock');
        $query = $this->db->get('products');
        return ($query->num_rows() > 0 && $query->row()->stock !== null) 
               ? (int)$query->row()->stock 
               : 0;
    }

    // 3. Low stock count (default: less than 10 in stock)
    public function get_low_stock_count($limit = 10) {
        $this->db->where('stock <', $limit);
        $count = $this->db->count_all_results('products');
        return ($count !== null) ? (int)$count : 0;
    }

    // 4. Sales per product
    public function get_sales_per_product() {
        $this->db->select('p.name as product, 
                           SUM(si.qty) as quantity, 
                           ROUND(AVG(si.price), 2) as price, 
                           ROUND(SUM(si.line_total), 2) as total');
        $this->db->from('sale_items si');
        $this->db->join('products p', 'p.id = si.product_id');
        $this->db->group_by(['p.id', 'p.name']);
        $query = $this->db->get();
        return $query->result();
    }

    // 5. Sales per day (last N days)
    public function get_sales_per_day($limit = 7) {
        $this->db->select("DATE(s.created_at) as sale_date, 
                           ROUND(SUM(si.qty * si.price), 2) as daily_total");
        $this->db->from('sale_items si');
        $this->db->join('sales s', 's.id = si.sale_id');
        $this->db->group_by("DATE(s.created_at)");
        $this->db->order_by("sale_date", "DESC");
        $this->db->limit($limit);
        $query = $this->db->get();
        return array_reverse($query->result());
    }
}
