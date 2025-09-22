<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Adjust_price extends CI_Controller {
  function __construct()
  {
    parent::__construct();    
    $this->load->model('M_login');
  }

  function index(){
    $this->load->helper('url');
    $this->load->view('header');
    $this->load->view('admin_dashboard');
    $this->load->view('adjust_price');
    $this->load->view('footer');
  }
 

  function logout(){
    $this->session->sess_destroy();
    redirect(base_url('Login'));
  }
}
