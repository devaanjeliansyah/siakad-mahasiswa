<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Mahasiswa_model');
        $this->load->model('Nilai_model');
        $this->load->model('Jadwal_model');
        $this->load->library('form_validation');
        $this->load->library('session');

        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin_login');
        }
    }

    // Dashboard
    public function index()
    {
        $data['title'] = 'Dashboard';
        $data['active_menu'] = 'dashboard';

        $data['mahasiswa'] = $this->Mahasiswa_model->get_all();

        $data['total'] = $this->Mahasiswa_model->count_all();
        $data['aktif'] = $this->Mahasiswa_model->count_status('Aktif');
        $data['cuti'] = $this->Mahasiswa_model->count_status('Cuti');

        $this->load->view('dashboard/index', $data);
    }

    // Rekap mahasiswa
    public function rekap()
    {
        $data['title'] = 'Rekap Mahasiswa';
        $data['active_menu'] = 'rekap';

        $data['mahasiswa'] = $this->Mahasiswa_model->get_all();

        $data['total'] = $this->Mahasiswa_model->count_all();
        $data['aktif'] = $this->Mahasiswa_model->count_status('Aktif');
        $data['cuti'] = $this->Mahasiswa_model->count_status('Cuti');
        $data['rekap_jurusan'] = $this->Mahasiswa_model->get_rekap_jurusan();

        $this->load->view('dashboard/rekap', $data);
    }

    // Tambah mahasiswa
    public function tambah()
    {
        $data['title'] = 'Tambah Mahasiswa';
        $data['active_menu'] = 'tambah';

        $this->form_validation->set_rules('nim', 'NIM', 'required|numeric|trim');
        $this->form_validation->set_rules('password', 'Password', 'required');
        $this->form_validation->set_rules('nama', 'Nama Mahasiswa', 'required|trim');
        $this->form_validation->set_rules('jurusan', 'Jurusan', 'required|trim');
        $this->form_validation->set_rules('status', 'Status', 'required');

        if ($this->form_validation->run() == FALSE) {

            $this->load->view('dashboard/form', $data);

        } else {

            $password = $this->input->post('password');

            $mahasiswa = array(
                'nim' => $this->input->post('nim', TRUE),
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                'nama' => $this->input->post('nama', TRUE),
                'jurusan' => $this->input->post('jurusan', TRUE),
                'status' => $this->input->post('status', TRUE)
            );

            $this->Mahasiswa_model->insert($mahasiswa);

            $this->session->set_flashdata('success', 'Data mahasiswa berhasil ditambahkan!');

            redirect('dashboard');
        }
    }

    // Edit mahasiswa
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
        $this->form_validation->set_rules(
            'semester',
            'Semester',
            'required|integer|greater_than_equal_to[1]|less_than_equal_to[14]'
        );
        $this->form_validation->set_rules('status', 'Status', 'required');

        if ($this->form_validation->run() == FALSE) {

            $this->load->view('dashboard/edit', $data);

        } else {

            $update = array(
                'nim' => $this->input->post('nim', TRUE),
                'nama' => $this->input->post('nama', TRUE),
                'jurusan' => $this->input->post('jurusan', TRUE),
                'semester' => (int) $this->input->post('semester'),
                'status' => $this->input->post('status', TRUE)
            );

            $this->Mahasiswa_model->update($id, $update);

            $this->session->set_flashdata('success', 'Data mahasiswa berhasil diperbarui!');

            redirect('dashboard');
        }
    }

    // Hapus mahasiswa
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

    // Halaman pengelolaan nilai
   // Halaman pengelolaan nilai
    public function nilai()
    {
        $semester = $this->input->get('semester');
        $mahasiswa_id = $this->input->get('mahasiswa_id');

        $data['title'] = 'Pengelolaan Nilai';
        $data['active_menu'] = 'nilai';

        $data['semester_list'] = $this->Nilai_model->get_semester_list();
        $data['semester'] = $semester;
        $data['mahasiswa_id'] = $mahasiswa_id;
        $data['mahasiswa_list'] = [];
        $data['detail_nilai'] = [];

        if ($semester !== NULL && ctype_digit((string) $semester)) {
            $data['mahasiswa_list'] =
                $this->Nilai_model->get_mahasiswa_by_semester((int) $semester);
        }

        if (
            $semester !== NULL &&
            $mahasiswa_id !== NULL &&
            ctype_digit((string) $semester) &&
            ctype_digit((string) $mahasiswa_id)
        ) {
            $data['detail_nilai'] =
                $this->Nilai_model->get_details_by_mahasiswa(
                    (int) $mahasiswa_id,
                    (int) $semester
                );
        }

        $this->load->view('dashboard/nilai', $data);
    }

    // Simpan semua nilai mahasiswa
    public function simpan_nilai()
    {
        $semester = $this->input->post('semester');
        $mahasiswa_id = $this->input->post('mahasiswa_id');

        if (
            !ctype_digit((string) $semester) ||
            !ctype_digit((string) $mahasiswa_id)
        ) {
            show_error('Data mahasiswa atau semester tidak valid.');
        }

        $semester = (int) $semester;
        $mahasiswa_id = (int) $mahasiswa_id;

        // Ambil daftar mata kuliah mahasiswa
        $details = $this->Nilai_model->get_details_by_mahasiswa(
            $mahasiswa_id,
            $semester
        );

        $nilai_angka = $this->input->post('nilai_angka');
        $nilai_huruf = $this->input->post('nilai_huruf');

        if (
            !is_array($nilai_angka) ||
            !is_array($nilai_huruf) ||
            empty($details)
        ) {
            $this->session->set_flashdata('error', 'Data nilai tidak lengkap.');
            redirect('dashboard/nilai?semester=' . $semester . '&mahasiswa_id=' . $mahasiswa_id);
        }

        // Pastikan semua nilai sesuai dengan KRS mahasiswa
        foreach ($details as $item) {
            $id = $item['krs_detail_id'];

            if (
                !isset($nilai_angka[$id]) ||
                !isset($nilai_huruf[$id]) ||
                !is_numeric($nilai_angka[$id]) ||
                $nilai_angka[$id] < 0 ||
                $nilai_angka[$id] > 100 ||
                !in_array($nilai_huruf[$id], ['A', 'B', 'C', 'D', 'E'])
            ) {
                $this->session->set_flashdata(
                    'error',
                    'Periksa kembali nilai semua mata kuliah.'
                );

                redirect('dashboard/nilai?semester=' . $semester . '&mahasiswa_id=' . $mahasiswa_id);
            }
        }

        // Simpan semua nilai dalam satu transaksi
        $this->db->trans_start();

        foreach ($details as $item) {
            $id = $item['krs_detail_id'];

            $this->Nilai_model->simpan(
                $id,
                $nilai_angka[$id],
                $nilai_huruf[$id]
            );
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Nilai gagal disimpan.');
        } else {
            $this->session->set_flashdata('success', 'Semua nilai berhasil disimpan!');
        }

        redirect('dashboard/nilai?semester=' . $semester . '&mahasiswa_id=' . $mahasiswa_id);
    }
    // Menampilkan halaman manajemen jadwal
public function jadwal()
{
    $data['title'] = 'Manajemen Jadwal Kuliah';
    $data['active_menu'] = 'jadwal';
    $data['jadwal'] = $this->Jadwal_model->get_all();

    $this->load->view('dashboard/jadwal', $data);
}

// Menampilkan form tambah jadwal
public function tambah_jadwal()
{
    $data['title'] = 'Tambah Jadwal Kuliah';
    $data['active_menu'] = 'jadwal';

    $data['mata_kuliah'] = $this->db
        ->order_by('semester', 'ASC')
        ->get('mata_kuliah')
        ->result_array();

    $this->load->view('dashboard/tambah_jadwal', $data);
}

// Menyimpan jadwal baru
public function simpan_jadwal()
{
    $data = [
        'mata_kuliah_id' => $this->input->post('mata_kuliah_id'),
        'hari' => $this->input->post('hari'),
        'jam_mulai' => $this->input->post('jam_mulai'),
        'jam_selesai' => $this->input->post('jam_selesai'),
        'ruangan' => $this->input->post('ruangan')
    ];

    if (
        empty($data['mata_kuliah_id']) ||
        empty($data['hari']) ||
        empty($data['jam_mulai']) ||
        empty($data['jam_selesai']) ||
        empty($data['ruangan']) ||
        $data['jam_mulai'] >= $data['jam_selesai']
    ) {
        $this->session->set_flashdata(
            'error',
            'Lengkapi data jadwal dan pastikan jam selesai lebih besar.'
        );
        redirect('dashboard/tambah_jadwal');
    }

    $this->Jadwal_model->insert($data);

    $this->session->set_flashdata(
        'success',
        'Jadwal kuliah berhasil ditambahkan!'
    );

    redirect('dashboard/jadwal');
}

// Menghapus jadwal
public function hapus_jadwal($id)
{
    $jadwal = $this->Jadwal_model->get_by_id($id);

    if (!$jadwal) {
        show_404();
    }

    $this->Jadwal_model->delete($id);

    $this->session->set_flashdata(
        'success',
        'Jadwal kuliah berhasil dihapus!'
    );

    redirect('dashboard/jadwal');
}
public function edit_jadwal($id)
{
    $jadwal = $this->Jadwal_model->get_by_id($id);

    if (!$jadwal) {
        show_404();
    }

    $data['title'] = 'Edit Jadwal Kuliah';
    $data['active_menu'] = 'jadwal';
    $data['jadwal'] = $jadwal;

    $data['mata_kuliah'] = $this->db
        ->order_by('semester', 'ASC')
        ->get('mata_kuliah')
        ->result_array();

    $this->load->view('dashboard/edit_jadwal', $data);
}

public function update_jadwal($id)
{
    $jadwal = $this->Jadwal_model->get_by_id($id);

    if (!$jadwal) {
        show_404();
    }

    $data = [
        'mata_kuliah_id' => $this->input->post('mata_kuliah_id'),
        'hari' => $this->input->post('hari'),
        'jam_mulai' => $this->input->post('jam_mulai'),
        'jam_selesai' => $this->input->post('jam_selesai'),
        'ruangan' => $this->input->post('ruangan')
    ];

    if (
        empty($data['mata_kuliah_id']) ||
        empty($data['hari']) ||
        empty($data['jam_mulai']) ||
        empty($data['jam_selesai']) ||
        empty($data['ruangan']) ||
        $data['jam_mulai'] >= $data['jam_selesai']
    ) {
        $this->session->set_flashdata(
            'error',
            'Lengkapi data jadwal dan pastikan jam selesai lebih besar.'
        );

        redirect('dashboard/edit_jadwal/' . $id);
    }

    $this->Jadwal_model->update($id, $data);

    $this->session->set_flashdata(
        'success',
        'Jadwal kuliah berhasil diperbarui!'
    );

    redirect('dashboard/jadwal');
}
// Menampilkan daftar pengajuan KRS
public function pengajuan_krs()
{
    $data['title'] = 'Pengajuan KRS Mahasiswa';
    $data['active_menu'] = 'pengajuan_krs';

    $this->load->model('Krs_model');

    $data['pengajuan'] = $this->Krs_model->get_all_krs();

    foreach ($data['pengajuan'] as $key => $item) {
        $data['pengajuan'][$key]['detail'] =
            $this->Krs_model->get_details($item['id']);
    }

    $this->load->view('dashboard/pengajuan_krs', $data);
}

// Menyetujui pengajuan KRS
public function setujui_krs($id)
{
    $id = (int) $id;

    $this->load->model('Krs_model');

    $krs = $this->db
        ->where('id', $id)
        ->get('krs')
        ->row_array();

    if (!$krs) {
        show_404();
    }

    if ($krs['status'] !== 'Draft') {
        $this->session->set_flashdata(
            'error',
            'KRS ini tidak berstatus Draft.'
        );
        redirect('dashboard/pengajuan_krs');
    }

    $this->Krs_model->update_status($id, 'Disetujui');

    $this->session->set_flashdata(
        'success',
        'KRS mahasiswa berhasil disetujui!'
    );

    redirect('dashboard/pengajuan_krs');
}
}