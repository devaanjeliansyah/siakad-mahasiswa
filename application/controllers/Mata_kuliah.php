<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mata_kuliah extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Mata_kuliah_model');
        $this->load->library(['session', 'form_validation']);

        // Memastikan hanya admin yang bisa mengakses
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin_login');
        }
    }

   public function index()
{
    $data['title'] = 'Manajemen Mata Kuliah';
    $data['active_menu'] = 'mata_kuliah';
    $data['mata_kuliah'] = $this->Mata_kuliah_model->get_all();

    $this->load->view('admin/mata_kuliah/index', $data);
}

    // Menampilkan form tambah
   public function tambah()
{
    $data['title'] = 'Tambah Mata Kuliah';
    $data['active_menu'] = 'mata_kuliah';

    $this->load->view('admin/mata_kuliah/tambah', $data);
}
    // Menyimpan mata kuliah
    public function simpan()
{
    $this->form_validation->set_rules(
        'kode_mk', 'Kode Mata Kuliah', 'required'
    );

    $this->form_validation->set_rules(
        'nama_mk', 'Nama Mata Kuliah', 'required'
    );

    $this->form_validation->set_rules(
        'prodi', 'Program Studi', 'required'
    );

    $this->form_validation->set_rules(
        'sks', 'SKS', 'required|integer|greater_than[0]'
    );

    $this->form_validation->set_rules(
        'semester', 'Semester', 'required|integer|greater_than[0]'
    );

    $this->form_validation->set_rules(
        'dosen', 'Nama Dosen', 'required'
    );

    if ($this->form_validation->run() == FALSE) {
        $this->tambah();
    } else {

        $data = [
            'kode_mk'  => $this->input->post('kode_mk', TRUE),
            'nama_mk'  => $this->input->post('nama_mk', TRUE),
            'prodi'    => $this->input->post('prodi', TRUE),
            'sks'      => $this->input->post('sks', TRUE),
            'semester' => $this->input->post('semester', TRUE),
            'dosen'    => $this->input->post('dosen', TRUE)
        ];

        $this->Mata_kuliah_model->insert($data);

        $this->session->set_flashdata(
            'success',
            'Mata kuliah berhasil ditambahkan!'
        );

        redirect('mata_kuliah');
    }
}

    // Menampilkan form edit
   public function edit($id)
{
    $data['title'] = 'Edit Mata Kuliah';
    $data['active_menu'] = 'mata_kuliah';
    $data['mata_kuliah'] = $this->Mata_kuliah_model->get_by_id($id);

    if (!$data['mata_kuliah']) {
        show_404();
    }

    $this->load->view('admin/mata_kuliah/edit', $data);
}

    // Memperbarui mata kuliah
    public function update($id)
    {
        $mata_kuliah = $this->Mata_kuliah_model->get_by_id($id);

        if (!$mata_kuliah) {
            show_404();
        }

        $this->form_validation->set_rules('kode_mk', 'Kode Mata Kuliah', 'required');
        $this->form_validation->set_rules('nama_mk', 'Nama Mata Kuliah', 'required');
        $this->form_validation->set_rules('prodi', 'Program Studi', 'required');
        $this->form_validation->set_rules('sks', 'SKS', 'required|integer|greater_than[0]');
        $this->form_validation->set_rules('semester', 'Semester', 'required|integer|greater_than[0]');
        $this->form_validation->set_rules('dosen', 'Dosen', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->edit($id);
            return;
        }

        $data = [
            'kode_mk' => $this->input->post('kode_mk', TRUE),
            'nama_mk' => $this->input->post('nama_mk', TRUE),
            'prodi' => $this->input-> post('prodi', TRUE),
            'sks' => $this->input->post('sks', TRUE),
            'semester' => $this->input->post('semester', TRUE),
            'dosen' => $this->input->post('dosen', TRUE)
        ];

        if ($this->Mata_kuliah_model->update($id, $data)) {
            $this->session->set_flashdata('success', 'Mata kuliah berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Mata kuliah gagal diperbarui.');
        }

        redirect('mata_kuliah');
    }

    // Menghapus mata kuliah
    public function hapus($id)
    {
        $mata_kuliah = $this->Mata_kuliah_model->get_by_id($id);

        if (!$mata_kuliah) {
            show_404();
        }

        $this->Mata_kuliah_model->delete($id);

        $this->session->set_flashdata('success', 'Mata kuliah berhasil dihapus.');
        redirect('mata_kuliah');
    }
}