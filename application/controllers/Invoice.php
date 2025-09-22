<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once FCPATH . 'vendor/autoload.php';

use Dompdf\Dompdf;

class Invoice extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Invoice_model','Customer_model']);
        $this->load->library(['session','email','pagination']);
        $this->load->helper(['url','form']);

        if(!$this->session->userdata('logged_in')){
            redirect('auth/login');
        }
    }

    // List unpaid / partially paid invoices with search & pagination
    public function index() {
        $limit = 10;

        // Ensure 'per_page' exists and is a string
        $per_page = $this->input->get('per_page');
        if ($per_page === null) {
            $_GET['per_page'] = '0';
            $offset = 0;
        } else {
            $offset = (int)$per_page;
            $_GET['per_page'] = (string)$per_page; // cast to string for pagination
        }

        $search = $this->input->get('search');

        // Delete expired invoices first
        $this->Invoice_model->delete_expired_invoices();

        $data['invoices'] = $this->Invoice_model->get_pending_invoices($limit, $offset, $search);
        $data['total']    = (int)$this->Invoice_model->count_pending_invoices($search);
        $data['limit']    = $limit;
        $data['offset']   = $offset;
        $data['search']   = $search;

        $config['base_url'] = site_url('invoice/index');
        $config['total_rows'] = $data['total'];
        $config['per_page'] = $limit;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'per_page';
        $config['reuse_query_string'] = TRUE;

        $this->pagination->initialize($config);

        $data['pagination'] = $data['total'] > 0 ? $this->pagination->create_links() : '';

        // Pass firstname from session to header
        $data['firstname'] = $this->session->userdata('firstname');

        $this->load->view('header', $data);
        $this->load->view('admin_dashboard');
        $this->load->view('invoice/list', $data);
        $this->load->view('footer');
    }

    // Show invoice creation form
    public function create(){
        $data['customers'] = $this->Customer_model->get_all();
        $data['products'] = $this->db->get('products')->result_array();
        $data['error'] = '';
        $data['success'] = '';

        // Pass firstname from session
        $data['firstname'] = $this->session->userdata('firstname');

        $this->load->view('header', $data);
        $this->load->view('invoice/create', $data);
        $this->load->view('footer');
    }

    // Process invoice creation
    public function store(){
        if($this->input->method()!=='post') show_404();

        $customer_id = $this->input->post('customer_id');
        $items = $this->input->post('items'); // expected as array of ['product_id'=>X,'qty'=>Y]
        $initial_payment = floatval($this->input->post('initial_payment') ?? 0);
        $due_date = $this->input->post('due_date');

        $res = $this->Invoice_model->create_sale($customer_id,$items,$initial_payment,$due_date);

        if($res['status']){
            redirect('invoice/view/'.$res['sale_id']);
        } else {
            $data['error'] = $res['message'];
            $this->create();
        }
    }

    // View single invoice with items and payments
    public function view($sale_id){
        $data['invoice'] = $this->Invoice_model->get_invoice($sale_id);
        if(!$data['invoice']) show_404();

        // Pass firstname from session
        $data['firstname'] = $this->session->userdata('firstname');

        $this->load->view('header', $data);
        $this->load->view('invoice/view', $data);
        $this->load->view('footer');
    }

    // Record payment (partial or full)
    public function clear($sale_id){
        if($this->input->method() === 'post'){
            $amount = floatval($this->input->post('amount'));
            $method = $this->input->post('method') ?? 'cash';
            $res = $this->Invoice_model->add_payment($sale_id,$amount,$method);

            if($res['status']){
                $this->session->set_flashdata('success','Payment recorded successfully');
            } else {
                $this->session->set_flashdata('error',$res['message']);
            }
            redirect('invoice/view/'.$sale_id);
        } else {
            $data['invoice'] = $this->Invoice_model->get_invoice($sale_id);
            if(!$data['invoice']) show_404();

            // Pass firstname from session
            $data['firstname'] = $this->session->userdata('firstname');

            $this->load->view('header',$data);
            $this->load->view('invoice/clear',$data);
            $this->load->view('footer');
        }
    }

    // Print invoice
    public function print($sale_id){
        $data['invoice'] = $this->Invoice_model->get_invoice($sale_id);
        if(!$data['invoice']) show_404();
        $data['company_logo'] = base_url('uploads/logo.png'); 
        $data['company_name'] = 'My Company Ltd';
        $data['company_address'] = 'Area 24, City, Country';
        $data['company_email'] = 'info@mycompany.com';
        $data['company_phone'] = '+265 888 123 456';

        $this->load->view('invoice/print',$data);
    }

    // Send invoice by email as PDF
    public function send_email($sale_id){
    $invoice = $this->Invoice_model->get_invoice($sale_id);
    if(!$invoice) return show_error('Invoice not found');

    // Get customer email
    $customer = $this->db->get_where('customers',['id'=>$invoice['customer_id']])->row();
    if(!$customer || empty($customer->email)) return show_error('Customer email not found');
    $customer_email = $customer->email;

    // Ensure uploads folder exists
    $upload_path = FCPATH.'uploads/';
    if(!is_dir($upload_path)) mkdir($upload_path, 0777, true);

    // Include Composer autoload safely
    if(file_exists(FCPATH.'vendor/autoload.php')){
        require_once FCPATH.'vendor/autoload.php';
    } else {
        return show_error('Composer autoload not found. Install Dompdf via Composer.');
    }


    // Prepare data for invoice view
    $data = [
        'invoice' => $invoice,
        'company_logo' => base_url('uploads/logo.png'),
        'company_name' => 'My Company Ltd',
        'company_address' => 'Area 24, City, Country',
        'company_email' => 'info@mycompany.com',
        'company_phone' => '+265 888 123 456'
    ];

    // Generate PDF from view
    $html = $this->load->view('invoice/print', $data, true);
    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4','portrait');
    $dompdf->render();

    $pdf_path = $upload_path.'invoice_'.$invoice['id'].'.pdf';
    file_put_contents($pdf_path, $dompdf->output());

    // Configure email
    $config = [
        'protocol'=>'smtp',
        'smtp_host'=>'smtp.gmail.com',
        'smtp_port'=>587,
        'smtp_user'=>'youremail@gmail.com',
        'smtp_pass'=>'yourapppassword',
        'mailtype'=>'html',
        'charset'=>'utf-8',
        'newline'=>"\r\n",
        'smtp_crypto'=>'tls'
    ];

    $this->email->initialize($config);
    $this->email->from('youremail@gmail.com','Invoice System');
    $this->email->to($customer_email);
    $this->email->subject('Invoice '.$invoice['invoice_no']);
    $this->email->message('Dear '.$invoice['customer_name'].'<br>Your invoice is attached.<br>Thank you for doing business with us!');
    $this->email->attach($pdf_path);

    // Send email and handle response
    if($this->email->send()){
        unlink($pdf_path); // delete PDF after sending
        $this->session->set_flashdata('success','Email sent successfully');
    } else {
        unlink($pdf_path);
        $this->session->set_flashdata('error',$this->email->print_debugger());
    }

    redirect('invoice/view/'.$sale_id);
}

}
