<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Add_product extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('M_addproduct');
        $this->load->library(['form_validation','session']); // ✅ session loaded
        $this->load->helper(['url', 'form']);

        // Optional: redirect if user not logged in
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }

    public function index(){
        // ✅ get session data
        $data['firstname'] = $this->session->userdata('firstname');
        $data['lastname']  = $this->session->userdata('lastname');

        $this->load->view('header', $data);
        $this->load->view('admin_dashboard');
        $this->load->view('add_product');
        $this->load->view('footer');
    }

    public function add(){
        // ✅ get session data
        $data['firstname'] = $this->session->userdata('firstname');
        $data['lastname']  = $this->session->userdata('lastname');

        if($this->input->post()){
            $this->form_validation->set_rules('code', 'Barcode', 'required|is_unique[products.code]');
            $this->form_validation->set_rules('name', 'Product Name', 'required');
            $this->form_validation->set_rules('price', 'Price', 'required|numeric');
            $this->form_validation->set_rules('stock', 'Stock', 'required|integer');

            if($this->form_validation->run() == TRUE){
                $data_insert = [
                    'code'  => $this->input->post('code'),
                    'name'  => $this->input->post('name'),
                    'price' => $this->input->post('price'),
                    'stock' => $this->input->post('stock')
                ];
                $this->M_addproduct->add_product($data_insert);
                $this->session->set_flashdata('success','Product added successfully');
                
                redirect('add_product/add');
            }
        }
        
        $this->load->view('header', $data);
        $this->load->view('admin_dashboard');
        $this->load->view('add_product');
        $this->load->view('footer');
    }
}
