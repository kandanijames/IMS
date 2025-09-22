<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function get_dashboard_data() {
        $this->load->model('Dashboard_model');

        $data = [
            'total_sales' => $this->Dashboard_model->get_total_sales(),
            'stock'       => $this->Dashboard_model->get_stock_count(),
            'low_stock'   => $this->Dashboard_model->get_low_stock_count(),
            'sales'       => $this->Dashboard_model->get_sales_per_product(),
            'sales_trend' => $this->Dashboard_model->get_sales_per_day(7) // last 7 days
        ];

        echo json_encode($data);
    }
}
