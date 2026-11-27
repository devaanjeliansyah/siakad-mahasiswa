<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_login extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
    }

    public function index()
    {
        if ($this->session->userdata('admin_logged_in')) {
            redirect('dashboard');
        }

        $this->load->view('admin/login');
    }

    public function proses()
    {
        $username = $this->input->post('username', TRUE);
        $password = $this->input->post('password');

        $admin = $this->db
                      ->where('username', $username)
                      ->get('admin')
                      ->row_array();

        if (
            $admin &&
            password_verify($password, $admin['password_hash'])
        ) {
            $this->session->set_userdata([
                'admin_logged_in' => TRUE,
                'admin_id' => $admin['id'],
                'admin_username' => $admin['username']
            ]);

            redirect('dashboard');
        } else {
            $data['error'] = 'Username atau password salah.';
            $this->load->view('admin/login', $data);
        }
    }

    public function logout()
    {
        $this->session->unset_userdata([
            'admin_logged_in',
            'admin_id',
            'admin_username'
        ]);

        redirect('admin_login');
    }
}