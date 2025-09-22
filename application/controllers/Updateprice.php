<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Updateprice extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('m_updateprice');
        $this->load->helper(['form', 'url']);
        $this->load->library('session'); // ✅ load session

        // Optional: redirect if user not logged in
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }

    // Show product list
    public function index() {
        $data['products']  = $this->m_updateprice->get_all_products();
        $data['firstname'] = $this->session->userdata('firstname');
        $data['lastname']  = $this->session->userdata('lastname');

        $this->load->view('header', $data);
        $this->load->view('admin_dashboard');
        $this->load->view('price_list', $data);
        $this->load->view('footer');
    }

    // Show update form
    public function edit($id) {
        $data['product']   = $this->m_updateprice->get_product($id);
        $data['firstname'] = $this->session->userdata('firstname');
        $data['lastname']  = $this->session->userdata('lastname');

        $this->load->view('header', $data);
        $this->load->view('admin_dashboard');
        $this->load->view('price_edit', $data);
        $this->load->view('footer');
    }

    // Handle update
    public function update() {
        $id        = $this->input->post('id');
        $new_price = $this->input->post('price');

        if ($this->m_updateprice->update_price($id, $new_price)) {
            $this->session->set_flashdata('success', 'Price updated successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to update price.');
        }

        redirect('updateprice');
    }

    // Optional logout
    public function logout() {
        $this->session->unset_userdata(['userid','username','firstname','lastname','role']);
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
