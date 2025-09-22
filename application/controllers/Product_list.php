<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_list extends CI_Controller {

    public function __construct()
    {
        parent::__construct();		
        $this->load->model('M_products');
        $this->load->library('session'); // ✅ load session
        $this->load->helper(['url', 'form']);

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

        $data['products'] = $this->M_products->get_products();

        $this->load->view('header', $data);
        $this->load->view('admin_dashboard');
        $this->load->view('product_list', $data);
        $this->load->view('footer');
    }

    public function logout()
    {
        $this->session->unset_userdata('userid');
        $this->session->unset_userdata('username');
        $this->session->unset_userdata('firstname');
        $this->session->unset_userdata('lastname');
        $this->session->unset_userdata('role');
        $this->session->sess_destroy();

        redirect('auth/login');
    }
}
