<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Delete_product extends CI_Controller {

    public function __construct()
    {
        parent::__construct();		
        $this->load->model('M_deleteproduct');
        $this->load->library('session'); // ✅ load session
        $this->load->helper(['url']);

        // Optional: redirect if user not logged in
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }

    public function index()
    {
        // ✅ get session data
        $data['firstname'] = $this->session->userdata('firstname');
        $data['lastname']  = $this->session->userdata('lastname');

        $data['products'] = $this->M_deleteproduct->get_products();

        $this->load->view('header', $data);
        $this->load->view('admin_dashboard');
        $this->load->view('delete_product', $data);
        $this->load->view('footer');
    }

    public function delete($id)
    {
        $this->M_deleteproduct->delete($id);

        $data['products']  = $this->M_deleteproduct->get_products();
        $data['firstname'] = $this->session->userdata('firstname');
        $data['lastname']  = $this->session->userdata('lastname');

        $this->session->set_flashdata('success', 'Product removed successfully');

        $this->load->view('header', $data);
        $this->load->view('admin_dashboard');
        $this->load->view('delete_product', $data);
        $this->load->view('footer');
    }
}
