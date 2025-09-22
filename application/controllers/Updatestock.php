<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Updatestock extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('m_updatestock');
        $this->load->helper(['form', 'url']);
        $this->load->library('session'); // ✅ load session

        // Optional: redirect if user not logged in
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }

    // Show product list
    public function index() {
        $data['products']  = $this->m_updatestock->get_all_products();
        $data['firstname'] = $this->session->userdata('firstname');
        $data['lastname']  = $this->session->userdata('lastname');

        $this->load->view('header', $data);
        $this->load->view('admin_dashboard');
        $this->load->view('stock_list', $data);
        $this->load->view('footer');
    }

    // Show update form
    public function edit($id) {
        $data['product']   = $this->m_updatestock->get_product($id);
        $data['firstname'] = $this->session->userdata('firstname');
        $data['lastname']  = $this->session->userdata('lastname');

        $this->load->view('header', $data);
        $this->load->view('admin_dashboard');
        $this->load->view('stock_edit', $data);
        $this->load->view('footer');
    }

    // Handle update
    public function update() {
        $id        = $this->input->post('id');
        $new_stock = $this->input->post('stock');

        if ($this->m_updatestock->update_stock($id, $new_stock)) {
            $this->session->set_flashdata('success', 'Stock updated successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to update stock.');
        }

        redirect('updatestock');
    }

    // Optional logout
    public function logout() {
        $this->session->unset_userdata(['userid','username','firstname','lastname','role']);
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
