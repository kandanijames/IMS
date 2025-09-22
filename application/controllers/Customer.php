<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Customer_model');
        $this->load->library('session');
        $this->load->helper(['url','form']);

        // Protect all routes: only logged-in users can access
        if(!$this->session->userdata('logged_in')){
            redirect('auth'); // go to login page
        }
    }

    // List all customers
    public function index() {
        $data['customers'] = $this->Customer_model->get_all();

        // Session values
        $data['firstname'] = $this->session->userdata('firstname');
        $data['lastname']  = $this->session->userdata('lastname');

        $this->load->view('header', $data);
        $this->load->view('admin_dashboard', $data);
        $this->load->view('customer/list', $data);
        $this->load->view('footer');
    }

    // Add new customer (normal form)
    public function create() {
        if($this->input->post()) {
            $insert = [
                'name'    => $this->input->post('name'),
                'phone'   => $this->input->post('phone'),
                'email'   => $this->input->post('email'),
                'address' => $this->input->post('address')
            ];

            $this->Customer_model->insert($insert);
            $this->session->set_flashdata('success', 'Customer added successfully');
            redirect('customer');
        }

        $data['firstname'] = $this->session->userdata('firstname');
        $data['lastname']  = $this->session->userdata('lastname');

        $this->load->view('header', $data);
        $this->load->view('admin_dashboard', $data);
        $this->load->view('customer/create', $data);
        $this->load->view('footer');
    }

    // Edit customer
    public function edit($id) {
        $data['customer'] = $this->Customer_model->get($id);
        if(!$data['customer']) show_404();

        if($this->input->post()) {
            $update = [
                'name'    => $this->input->post('name'),
                'phone'   => $this->input->post('phone'),
                'email'   => $this->input->post('email'),
                'address' => $this->input->post('address')
            ];
            $this->Customer_model->update($id, $update);
            $this->session->set_flashdata('success', 'Customer updated successfully');
            redirect('customer');
        }

        $data['firstname'] = $this->session->userdata('firstname');
        $data['lastname']  = $this->session->userdata('lastname');

        $this->load->view('header', $data);
        $this->load->view('admin_dashboard', $data);
        $this->load->view('customer/edit', $data);
        $this->load->view('footer');
    }

    // Delete customer
    public function delete($id) {
        $this->Customer_model->delete($id);
        $this->session->set_flashdata('success', 'Customer deleted successfully');
        redirect('customer');
    }

    // AJAX: Add customer from invoice modal
    public function ajax_create() {
        $data = [
            'name'    => $this->input->post('name'),
            'phone'   => $this->input->post('phone'),
            'email'   => $this->input->post('email'),
            'address' => $this->input->post('address')
        ];

        if(empty($data['name'])){
            echo json_encode(['status'=>false,'message'=>'Customer name is required']);
            return;
        }

        $id = $this->Customer_model->insert($data);

        if($id){
            echo json_encode([
                'status' => true,
                'id'     => $id,
                'name'   => $data['name'],
                'phone'  => $data['phone']
            ]);
        } else {
            echo json_encode(['status'=>false,'message'=>'Failed to add customer']);
        }
    }
}
