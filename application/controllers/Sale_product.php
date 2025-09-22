
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sale_product extends CI_Controller {
	function __construct()
	{
		parent::__construct();		
	}

	function index(){
		$this->load->helper('url');
		$this->load->view('header');
		$this->load->view('admin_dashboard');
		$this->load->view('pos/index');
		$this->load->view('footer');
	}
 

	function logout(){
		$this->session->sess_destroy();
		redirect(base_url('Login'));
	}
}
