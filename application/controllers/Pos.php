<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pos extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('Sale_model');
        $this->load->library('session'); // ✅ load session
        $this->load->helper(['url', 'form']);

        // Optional: redirect if user not logged in
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }

    // POS main UI
    public function index(){
        // ✅ get session data
        $data['firstname'] = $this->session->userdata('firstname');
        $data['lastname']  = $this->session->userdata('lastname');

        $this->load->view('header', $data);
        $this->load->view('admin_dashboard');
        $this->load->view('pos_view', $data);
        $this->load->view('footer');
    }

    // AJAX: find product by barcode
    public function find_product(){
        $code = $this->input->post('code');

        if(!$code) {
            return $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status'  => false,
                    'message' => 'No code provided'
                ]));
        }

        $p = $this->Sale_model->find_product_by_code($code);

        if(!$p) {
            return $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status'  => false,
                    'message' => 'Product not found'
                ]));
        }

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status'  => true,
                'product' => $p
            ]));
    }

    // AJAX: process sale
    public function process_sale(){
        $payload = json_decode($this->input->raw_input_stream, true);

        if(!$payload || !is_array($payload)) {
            return $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status'  => false,
                    'message' => 'Invalid JSON payload'
                ]));
        }

        $items = isset($payload['items']) ? $payload['items'] : [];
        $paid  = isset($payload['paid']) ? floatval($payload['paid']) : 0.0;

        // normalize items
        foreach($items as &$it){
            $it['product_id'] = isset($it['product_id']) ? intval($it['product_id']) : 0;
            $it['qty']        = isset($it['qty']) ? intval($it['qty']) : 0;
            $it['price']      = isset($it['price']) ? floatval($it['price']) : 0.0;
        }

        $res = $this->Sale_model->process_sale($items, $paid);

        if(!$res['status']){
            return $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status'  => false,
                    'message' => $res['message']
                ]));
        }

        // success — return sale_id & invoice_no for printing
        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status'     => true,
                'sale_id'    => $res['sale_id'],
                'invoice_no' => $res['invoice_no'],
                'total'      => $res['total'],
                'paid'       => $res['paid'],
                'change'     => $res['change']
            ]));
    }

    // Receipt page (printable)
    public function receipt($sale_id){
        $sale = $this->Sale_model->get_sale($sale_id);

        if(!$sale) {
            show_error('Sale not found', 404);
        }

        $data['sale']      = $sale;
        $data['firstname'] = $this->session->userdata('firstname');
        $data['lastname']  = $this->session->userdata('lastname');

        $this->load->view('header', $data);
        $this->load->view('receipt_view', $data);
    }

    // Optional logout
    public function logout() {
        $this->session->unset_userdata(['userid','username','firstname','lastname','role']);
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
