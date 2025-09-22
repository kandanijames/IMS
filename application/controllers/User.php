<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('session'); // ✅ load session
        $this->load->helper(['form','url']);

        // Optional: redirect if user not logged in
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }

    // Show the create form
    public function create() {
        // ✅ get user session data
        $data['firstname'] = $this->session->userdata('firstname');
        $data['lastname']  = $this->session->userdata('lastname');

        // ✅ pass session data to header
        $this->load->view('header', $data);
        $this->load->view('admin_dashboard');
        $this->load->view('users/create');
        $this->load->view('footer');
    }

    // Save user into database
    public function store() {
        $data = [
            'firstname' => $this->input->post('firstname', true),
            'lastname'  => $this->input->post('lastname', true),
            'role'      => $this->input->post('role', true),
            'username'  => $this->input->post('username', true),
            'password'  => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
            'userid'    => 'user' . time()
        ];

        // ✅ Check if user already exists
        if ($this->User_model->user_exists($data['username'])) {
            $this->session->set_flashdata('error', 'Username already exists!');
            redirect('user/create');
            return;
        }

        $insert = $this->User_model->insert($data);

        if ($insert) {
            $this->session->set_flashdata('success', 'User added successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to add user.');
        }

        redirect('user/create');
    }
}
