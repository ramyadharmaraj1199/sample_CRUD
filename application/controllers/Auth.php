<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library(array('form_validation', 'session', 'email'));
        $this->load->helper(array('url', 'form', 'security'));
        $this->load->model('User_model');
    }

    // signup
    public function signup() {
        if ($this->input->method() === 'post') {

            $this->form_validation->set_rules('name', 'Name', 'trim|required');
            $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|callback_email_check');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
            $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[password]');

            if ($this->form_validation->run() == FALSE) {
                $this->session->set_flashdata('error', validation_errors());
                redirect('auth/signup');
            }

            $data = [
                'name' => $this->input->post('name', true),
                'email' => $this->input->post('email', true),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
            ];

            if ($this->User_model->create($data)) {
                $this->session->set_flashdata('success', 'Registration successful. Please login.');
                redirect('auth/signin');
            } else {
                $this->session->set_flashdata('error', 'Could not register user.');
                redirect('auth/signup');
            }

        } else {
            $this->load->view('templates/header');
            $this->load->view('auth/signup');
            $this->load->view('templates/footer');
        }
    }

    // email check
    public function email_check($email) {
        if ($this->User_model->get_by_email($email)) {
            $this->form_validation->set_message('email_check', 'The {field} is already taken.');
            return FALSE;
        }
        return TRUE;
    }

    // signin
    public function signin() {
        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
            $this->form_validation->set_rules('password', 'Password', 'required');

            if ($this->form_validation->run() == FALSE) {
                $this->session->set_flashdata('error', validation_errors());
                redirect('auth/signin');
            }

            $email = $this->input->post('email', true);
            $password = $this->input->post('password', true);
            $user = $this->User_model->get_by_email($email);

            if ($user && password_verify($password, $user->password)) {
                $sess = [
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'user_email' => $user->email,
                    'logged_in' => TRUE
                ];
                $this->session->set_userdata($sess);
                redirect('dashboard');
            } else {
                $this->session->set_flashdata('error', 'Invalid credentials.');
                redirect('auth/signin');
            }

        } else {
            $this->load->view('templates/header');
            $this->load->view('auth/signin');
            $this->load->view('templates/footer');
        }
    }

    // logout
    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/signin');
    }
}
