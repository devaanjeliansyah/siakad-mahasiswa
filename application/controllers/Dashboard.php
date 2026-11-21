<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Mahasiswa_model');
        $this->load->library('form_validation');
    }

    // Halaman dashboard
    public function index()
    {
        $data['title'] = 'Dashboard';
        $data['active_menu'] = 'dashboard';

        // Mengambil data dari database
        $data['mahasiswa'] = $this->Mahasiswa_model->get_all();

        // Menghitung statistik
        $data['total'] = $this->Mahasiswa_model->count_all();
        $data['aktif'] = $this->Mahasiswa_model->count_status('Aktif');
        $data['cuti'] = $this->Mahasiswa_model->count_status('Cuti');

        $this->load->view('dashboard/index', $data);
    }
    // HALAMAN REKAP MAHASISWA
    public function rekap()
    {
        $data['title'] = 'Rekap Mahasiswa';
        $data['active_menu'] = 'rekap';

        $data['mahasiswa'] = $this->Mahasiswa_model->get_all();

        $data['total'] = $this->Mahasiswa_model->count_all();
        $data['aktif'] = $this->Mahasiswa_model->count_status('Aktif');
        $data['cuti'] = $this->Mahasiswa_model->count_status('Cuti');
        $data['rekap_jurusan'] = $this->Mahasiswa_model->get_rekap_jurusan ();
        $this->load->view('dashboard/rekap', $data);
    }
    
    // Halaman tambah mahasiswa
    public function tambah()
    {
        $data['title'] = 'Tambah Mahasiswa';
        $data['active_menu'] = 'tambah';

        $this->form_validation->set_rules(
            'nim', 'NIM', 'required|numeric|trim'
        );

        $this->form_validation->set_rules(
            'nama', 'Nama Mahasiswa', 'required|trim'
        );

        $this->form_validation->set_rules(
            'jurusan', 'Jurusan', 'required|trim'
        );

        $this->form_validation->set_rules(
            'status', 'Status', 'required'
        );

        if ($this->form_validation->run() == FALSE) {

            $this->load->view('dashboard/form', $data);

        } else {

            $mahasiswa = array(
                'nim' => $this->input->post('nim', TRUE),
                'nama' => $this->input->post('nama', TRUE),
                'jurusan' => $this->input->post('jurusan', TRUE),
                'status' => $this->input->post('status', TRUE)
            );

            $this->Mahasiswa_model->insert($mahasiswa);

            $this->session->set_flashdata(
                'success',
                'Data mahasiswa berhasil ditambahkan!'
            );

            redirect('dashboard');
        }
        
    }
    public function edit($id)
{
    $id = (int) $id;

    $mahasiswa = $this->Mahasiswa_model->get_by_id($id);

    if (!$mahasiswa) {
        show_404();
    }

    $data['title'] = 'Edit Mahasiswa';
    $data['active_menu'] = 'dashboard';
    $data['mahasiswa'] = $mahasiswa;

    $this->form_validation->set_rules('nim', 'NIM', 'required|numeric|trim');
    $this->form_validation->set_rules('nama', 'Nama Mahasiswa', 'required|trim');
    $this->form_validation->set_rules('jurusan', 'Jurusan', 'required|trim');
    $this->form_validation->set_rules('status', 'Status', 'required');

    if ($this->form_validation->run() == FALSE) {
        $this->load->view('dashboard/edit', $data);
    } else {
        $update = array(
            'nim' => $this->input->post('nim', TRUE),
            'nama' => $this->input->post('nama', TRUE),
            'jurusan' => $this->input->post('jurusan', TRUE),
            'status' => $this->input->post('status', TRUE)
        );

        $this->Mahasiswa_model->update($id, $update);

        $this->session->set_flashdata('success', 'Data mahasiswa berhasil diperbarui!');
        redirect('dashboard');
    }
}

public function hapus($id)
{
    $id = (int) $id;

    $mahasiswa = $this->Mahasiswa_model->get_by_id($id);

    if (!$mahasiswa) {
        show_404();
    }

    $this->Mahasiswa_model->delete($id);

    $this->session->set_flashdata('success', 'Data mahasiswa berhasil dihapus!');
    redirect('dashboard');
}
}