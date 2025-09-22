<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report_model extends CI_Model {

    // Apply date filter
    private function apply_date_filter($filter, $alias = 's.created_at') {
        switch($filter){
            case 'today':
                $this->db->where("DATE($alias) = CURDATE()");
                break;
            case '7days':
                $this->db->where("$alias >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)");
                break;
            case 'month':
                $this->db->where("MONTH($alias) = MONTH(CURDATE()) AND YEAR($alias) = YEAR(CURDATE())");
                break;
            case 'year':
                $this->db->where("YEAR($alias) = YEAR(CURDATE())");
                break;
        }
    }

    // Total sales
    public function get_total_sales($product_id = null, $filter = '7days') {

        $this->db->select('SUM(si.qty * si.price) AS total', FALSE);
        $this->db->from('sale_items si');
        $this->db->join('sales s', 's.id = si.sale_id');
        if($product_id) $this->db->where('si.product_id', $product_id);
        $this->apply_date_filter($filter, 's.created_at');

        $query = $this->db->get();
        return $query->row()->total ?? 0;
    }

    // Number of transactions
    public function get_transaction_count($product_id = null, $filter = '7days') {
        $this->db->select('s.id');
        $this->db->from('sales s');
        $this->db->join('sale_items si', 'si.sale_id = s.id');
        if($product_id) $this->db->where('si.product_id', $product_id);
        $this->apply_date_filter($filter, 's.created_at');
        $this->db->group_by('s.id'); // count unique transactions
        return $this->db->get()->num_rows();
    }

    // Total stock
    public function get_stock_count() {
        $this->db->select_sum('stock');
        $query = $this->db->get('products');
        return $query->row()->stock ?? 0;
    }

    // Low stock count
    public function get_low_stock_count() {
        $this->db->where('stock < low_stock_limit');
        return $this->db->count_all_results('products');
    }

    // Sales per product
    public function get_sales_per_product($product_id = null, $filter = '7days') {
        $this->db->select('p.name as product, SUM(si.qty) as quantity, AVG(si.price) as price, SUM(si.qty * si.price) as total');
        $this->db->from('sale_items si');
        $this->db->join('products p', 'p.id = si.product_id');
        $this->db->join('sales s', 's.id = si.sale_id');
        if($product_id) $this->db->where('si.product_id', $product_id);
        $this->apply_date_filter($filter, 's.created_at');
        $this->db->group_by('si.product_id');
        $this->db->order_by('total', 'DESC');

        return $this->db->get()->result();
    }

    // Daily sales trend
    public function get_sales_per_day($product_id = null, $filter = '7days') {
        $this->db->select('DATE(s.created_at) as sale_date, SUM(si.qty * si.price) as daily_total');
        $this->db->from('sale_items si');
        $this->db->join('sales s', 's.id = si.sale_id');
        if($product_id) $this->db->where('si.product_id', $product_id);
        $this->apply_date_filter($filter, 's.created_at');
        $this->db->group_by('DATE(s.created_at)');
        $this->db->order_by('sale_date', 'ASC');

        return $this->db->get()->result();
    }
}
