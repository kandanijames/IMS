<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library(['session','form_validation']);
        $this->load->helper(['url','form']);
    }

    public function index(){
        $this->load->view('auth/login');
    }

    public function login() {
        if ($this->session->userdata('logged_in')) {
            $this->_redirect_by_role($this->session->userdata('role'));
        }

        $this->load->view('auth/login');
    }

    public function do_login() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $user = $this->User_model->get_by_username($username);

        if ($user && password_verify($password, $user->password)) {
            // ✅ If first login, force password change
            if ($user->first_login == 1) {
                $this->session->set_userdata('temp_userid', $user->userid);
                redirect('auth/change_password');
                return;
            }

            // store user data in session (include firstname + lastname)
            $this->session->set_userdata([
                'userid'    => $user->userid,
                'username'  => $user->username,
                'firstname' => $user->firstname,
                'lastname'  => $user->lastname,
                'role'      => $user->role,
                'logged_in' => TRUE
            ]);

            $this->_redirect_by_role($user->role);
        } else {
            $this->session->set_flashdata('error','Invalid username or password');
            redirect('auth/login');
        }
    }

    public function change_password() {
        if ($this->input->post()) {
            $new_pass = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
            $userid   = $this->session->userdata('temp_userid');
            $this->User_model->update_password($userid, $new_pass);

            // remove temp and login properly
            $user = $this->User_model->get_by_id($userid);
            $this->session->set_userdata([
                'userid'    => $user->userid,
                'username'  => $user->username,
                'firstname' => $user->firstname,
                'lastname'  => $user->lastname,
                'role'      => $user->role,
                'logged_in' => TRUE
            ]);
            $this->session->unset_userdata('temp_userid');

            redirect('auth/login');
        } else {
            $this->load->view('auth/change_password');
        }
    }

    public function forgot_password() {
        if ($this->input->post()) {
            $username = $this->input->post('username');
            $user = $this->User_model->get_by_username($username);

            if ($user) {
                // simple reset (in production send email with token)
                $new_pass = substr(md5(time()), 0, 8);
                $this->User_model->update_password($user->userid, password_hash($new_pass, PASSWORD_BCRYPT));
                $this->session->set_flashdata('success',"Temporary password: $new_pass (please change after login)");
            } else {
                $this->session->set_flashdata('error',"User not found");
            }
            redirect('auth/forgot_password');
        } else {
            $this->load->view('auth/forgot_password');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/login');
    }

    private function _redirect_by_role($role) {
        if ($role == 'admin') {
            redirect('login');
        } elseif ($role == 'cashier') {
            redirect('cashier');
        } elseif ($role == 'manager') {
            redirect('login');
        } else {
            redirect('auth/login');
        }
    }
}
