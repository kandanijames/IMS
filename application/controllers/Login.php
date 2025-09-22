<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct()
    {
        parent::__construct();      
        $this->load->model('User_login');
        $this->load->database('posdatabase');
        $this->load->library('session'); // ✅ load session
    }

    public function index()
    {
        // ✅ get user details from session
        $data['firstname'] = $this->session->userdata('firstname');
        $data['lastname']  = $this->session->userdata('lastname');

        // ✅ pass data to views
        $this->load->view('header', $data);
        $this->load->view('admin_dashboard');
        $this->load->view('dashboard');
        $this->load->view('footer');
    }

    // ✅ Logout function
    public function logout()
    {
        $this->session->unset_userdata('userid');
        $this->session->unset_userdata('username');
        $this->session->unset_userdata('firstname');
        $this->session->unset_userdata('lastname');
        $this->session->unset_userdata('role');
        $this->session->sess_destroy();

        // Redirect to login page (auth controller)
        redirect('auth/login');
    }
}
