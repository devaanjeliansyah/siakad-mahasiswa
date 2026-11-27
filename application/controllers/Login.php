<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Mahasiswa_model');
        $this->load->library('session');
    }

    public function index()
    {
        if ($this->session->userdata('logged_in')) {
            redirect('mahasiswa');
        }

        $this->load->view('login/index');
    }

    public function proses()
    {
        $nim = $this->input->post('nim');
        $password = $this->input->post('password');

        $mahasiswa = $this->Mahasiswa_model->get_by_nim($nim);

        if (
            $mahasiswa &&
            !empty($mahasiswa['password_hash']) &&
            password_verify($password, $mahasiswa['password_hash'])
        ) {

            // Menghapus sesi administrator sebelumnya
            $this->session->unset_userdata('admin_logged_in');

            // Membuat sesi mahasiswa
            $this->session->set_userdata([
                'logged_in' => TRUE,
                'mahasiswa_id' => $mahasiswa['id'],
                'nim' => $mahasiswa['nim'],
                'nama' => $mahasiswa['nama'],
                'status' => $mahasiswa['status']
            ]);

            redirect('mahasiswa');

        } else {

            $data['error'] = 'NIM atau password salah.';
            $this->load->view('login/index', $data);

        }
    }

    public function logout()
    {
        $this->session->sess_destroy();

        redirect('login');
    }
}