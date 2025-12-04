<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('url','form'));
        $this->load->library(array('session','upload'));
        $this->load->model('User_model');
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/signin');
        }
    }

    public function index() {
        $this->load->view('templates/header');
        $this->load->view('auth/dashboard');
        $this->load->view('templates/footer');
    }

    public function users_list() {
        // return JSON for DataTables
        $users = $this->User_model->get_all();
        $data = [];
        foreach ($users as $u) {

             $photo = '';
            if (!empty($u->profile_photo)) {
                $photo_url = base_url('uploads/' . $u->profile_photo);
                $photo = '<img src="' . $photo_url . '" width="50" />';
            }

            $data[] = [
                $u->id,
                htmlspecialchars($u->name),
                htmlspecialchars($u->email),
                $photo,
                $u->created_at
            ];
        }
        echo json_encode(['data'=>$data]);
    }

    public function upload_photo() {
        // path for uploads
        $upload_path = FCPATH . 'uploads/';

        // If folder doesn't exist, create it
        if (!is_dir($upload_path)) {
            if (!mkdir($upload_path, 0755, true)) {
                $this->session->set_flashdata('error', 'Failed to create uploads directory.');
                redirect('dashboard');
                return;
            }
        }

        // Upload config
        $config['upload_path'] = $upload_path;
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size'] = 2048; // 2MB
        $config['encrypt_name'] = TRUE;

        $this->upload->initialize($config);

        // upload
        if (!$this->upload->do_upload('profile_photo')) {
            $error = strip_tags($this->upload->display_errors());
            $this->session->set_flashdata('error', $error);
        } else {
            $file = $this->upload->data();

            // Update user record with new photo filename
            $this->User_model->update(
                $this->session->userdata('user_id'),
                ['profile_photo' => $file['file_name']]
            );

            $this->session->set_flashdata('success', 'Profile photo updated successfully.');
        }

        redirect('dashboard');
    }
}
