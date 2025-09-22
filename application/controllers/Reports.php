<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Report_model');
        $this->load->library('session');

        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }

    public function index() {
        $data['firstname'] = $this->session->userdata('firstname');
        $data['lastname']  = $this->session->userdata('lastname');

        $this->load->view('header', $data);
        $this->load->view('admin_dashboard');
        $this->load->view('reports_products');
        $this->load->view('footer');
    }

    public function get_report_data() {
        $product_id  = $this->input->get('product_id');
        $product_id  = !empty($product_id) ? (int)$product_id : null;

        $filter_type = $this->input->get('filter') ?? '7days';

        $sales_data  = $this->Report_model->get_sales_per_product($product_id, $filter_type);
        $top_product = count($sales_data) ? $sales_data[0]->product : 'N/A';

        // ✅ format product-level sales data
        foreach ($sales_data as &$row) {
            if (isset($row->price)) {
                $row->price = number_format((float)$row->price, 2, '.', ',');
            }
            if (isset($row->total)) {
                $row->total = number_format((float)$row->total, 2, '.', ',');
            }
        }

        $data = [
            // money → 2 decimals, thousand separator
            'total_sales'       => number_format((float)$this->Report_model->get_total_sales($product_id, $filter_type), 2, '.', ','),

            // counts → integers, thousand separator
            'transaction_count' => number_format((int)$this->Report_model->get_transaction_count($product_id, $filter_type), 0, '.', ','),
            'stock'             => number_format((int)$this->Report_model->get_stock_count(), 0, '.', ','),
            'low_stock'         => number_format((int)$this->Report_model->get_low_stock_count(), 0, '.', ','),

            'top_product'       => $top_product,
            'sales'             => $sales_data,
            'sales_trend'       => $this->Report_model->get_sales_per_day($product_id, $filter_type)
        ];

        echo json_encode($data);
    }
}
