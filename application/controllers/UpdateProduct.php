<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UpdateProduct extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_updateproduct');
        $this->load->library('session'); // ✅ load session
        $this->load->helper(['url', 'form']);

        // Optional: redirect if user not logged in
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }

    // Show product list
    public function index() {
        // ✅ get session data
        $data['firstname'] = $this->session->userdata('firstname');
        $data['lastname']  = $this->session->userdata('lastname');

        $data['products'] = $this->M_updateproduct->get_products();

        $this->load->view('header', $data);
        $this->load->view('admin_dashboard');
        $this->load->view('updateproduct/list', $data);
        $this->load->view('footer');
    }

    // Edit form
    public function edit($id) {
        // ✅ get session data
        $data['firstname'] = $this->session->userdata('firstname');
        $data['lastname']  = $this->session->userdata('lastname');

        $data['product'] = $this->M_updateproduct->get_product($id);
        if (!$data['product']) {
            show_404();
        }

        $this->load->view('header', $data);
        $this->load->view('admin_dashboard');
        $this->load->view('updateproduct/edit', $data);
        $this->load->view('footer');
    }

    // Update action
    public function update() {
        $id   = $this->input->post('id');
        $code = $this->input->post('code');
        $name = $this->input->post('name');

        $this->M_updateproduct->update_product($id, $code, $name);
        $this->session->set_flashdata('success', 'Product details updated successfully!');

        redirect('updateproduct');
    }
}
