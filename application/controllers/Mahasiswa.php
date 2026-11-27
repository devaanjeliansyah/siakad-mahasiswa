<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Mahasiswa_model');
        $this->load->model('Mata_kuliah_model');
        $this->load->model('Krs_model');
        $this->load->model('Nilai_model');
         $this->load->model('Jadwal_model');
        $this->load->library('session');

        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
    }

    public function index()
    {
        $id = $this->session->userdata('mahasiswa_id');

        $data['title'] = 'Dashboard Mahasiswa';
        $data['mahasiswa'] = $this->Mahasiswa_model->get_by_id($id);

        if (!$data['mahasiswa']) {
            show_404();
        }

        $this->load->view('mahasiswa/index', $data);
    }

public function krs()
{
    $id = $this->session->userdata('mahasiswa_id');

    $mahasiswa = $this->Mahasiswa_model->get_by_id($id);

    if (!$mahasiswa) {
        show_404();
    }

    // Mengambil tahun ajaran aktif
    $akademik = $this->db
                     ->where('status', 'Aktif')
                     ->get('pengaturan_akademik')
                     ->row_array();

    $data['title'] = 'Kartu Rencana Studi';
    $data['mahasiswa'] = $mahasiswa;
    $data['mata_kuliah'] = $this->Mata_kuliah_model
                                ->get_by_prodi($mahasiswa['jurusan']);

    $data['krs'] = null;
    $data['detail_krs'] = [];

    if ($akademik) {
        $krs = $this->Krs_model->get_by_mahasiswa(
            $id,
            $mahasiswa['semester'],
            $akademik['tahun_ajaran']
        );

        if ($krs) {
            $data['krs'] = $krs;
            $data['detail_krs'] = $this->Krs_model
                                       ->get_details($krs['id']);
        }
    }

    $this->load->view('mahasiswa/krs', $data);
}
    public function simpan_krs()
{
    $id = $this->session->userdata('mahasiswa_id');

    $mahasiswa = $this->Mahasiswa_model->get_by_id($id);

    if (!$mahasiswa) {
        show_404();
    }

    // Mengambil tahun ajaran yang sedang aktif
    $akademik = $this->db
                     ->where('status', 'Aktif')
                     ->get('pengaturan_akademik')
                     ->row_array();

    if (!$akademik) {
        $this->session->set_flashdata(
            'error',
            'Belum ada tahun ajaran yang aktif.'
        );
        redirect('mahasiswa/krs');
    }

    // Mengambil pilihan mata kuliah
    $pilihan = $this->input->post('mata_kuliah');

    if (empty($pilihan) || !is_array($pilihan)) {
        $this->session->set_flashdata(
            'error',
            'Pilih minimal satu mata kuliah terlebih dahulu.'
        );
        redirect('mahasiswa/krs');
    }

    $pilihan = array_unique(array_map('intval', $pilihan));

    // Memastikan mata kuliah sesuai program studi mahasiswa
    $valid = $this->db
                  ->where_in('id', $pilihan)
                  ->where('prodi', $mahasiswa['jurusan'])
                  ->get('mata_kuliah')
                  ->result_array();

    if (count($valid) !== count($pilihan)) {
        $this->session->set_flashdata(
            'error',
            'Terdapat mata kuliah yang tidak valid.'
        );
        redirect('mahasiswa/krs');
    }

    $semester = $mahasiswa['semester'];
    $tahun_ajaran = $akademik['tahun_ajaran'];

    // Mengecek apakah KRS periode ini sudah tersedia
    $krs = $this->Krs_model->get_by_mahasiswa(
        $id,
        $semester,
        $tahun_ajaran
    );

    if ($krs && $krs['status'] == 'Disetujui') {
        $this->session->set_flashdata(
            'error',
            'KRS sudah disetujui dan tidak bisa diubah.'
        );
        redirect('mahasiswa/krs');
    }

    $this->db->trans_start();

    // Membuat KRS jika belum tersedia
    if (!$krs) {
        $krs_id = $this->Krs_model->insert([
            'mahasiswa_id' => $id,
            'semester' => $semester,
            'tahun_ajaran' => $tahun_ajaran,
            'status' => 'Draft'
        ]);
    } else {
        $krs_id = $krs['id'];

        // Mengganti pilihan sebelumnya
        $this->Krs_model->delete_details($krs_id);
    }

    // Menyimpan mata kuliah yang dipilih
    $detail = [];

    foreach ($pilihan as $mata_kuliah_id) {
        $detail[] = [
            'krs_id' => $krs_id,
            'mata_kuliah_id' => $mata_kuliah_id
        ];
    }

    $this->Krs_model->insert_detail($detail);

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
        $this->session->set_flashdata(
            'error',
            'KRS gagal disimpan.'
        );
    } else {
        $this->session->set_flashdata(
            'success',
            'KRS berhasil disimpan!'
        );
    }

    redirect('mahasiswa/krs');
}
public function riwayat_krs()
{
    $id = $this->session->userdata('mahasiswa_id');

    $mahasiswa = $this->Mahasiswa_model->get_by_id($id);

    if (!$mahasiswa) {
        show_404();
    }

    $riwayat = $this->Krs_model->get_riwayat($id);

    // Mengambil detail mata kuliah dari setiap riwayat KRS
    foreach ($riwayat as $key => $item) {
        $riwayat[$key]['detail'] = $this->Krs_model
                                        ->get_details($item['id']);
    }

    $data['title'] = 'Riwayat KRS';
    $data['mahasiswa'] = $mahasiswa;
    $data['riwayat'] = $riwayat;

    $this->load->view('mahasiswa/riwayat_krs', $data);
}
public function nilai()
{
    $id = $this->session->userdata('mahasiswa_id');

    $mahasiswa = $this->Mahasiswa_model->get_by_id($id);

    if (!$mahasiswa) {
        show_404();
    }

    $data['title'] = 'Nilai Akademik';
    $data['mahasiswa'] = $mahasiswa;
    $data['nilai'] = $this->Nilai_model->get_by_mahasiswa($id);

    $this->load->view('mahasiswa/nilai', $data);
}
// Menampilkan jadwal kuliah mahasiswa
public function jadwal()
{
    $id = $this->session->userdata('mahasiswa_id');

    $mahasiswa = $this->Mahasiswa_model->get_by_id($id);

    if (!$mahasiswa) {
        show_404();
    }

    $data['title'] = 'Jadwal Kuliah';
    $data['mahasiswa'] = $mahasiswa;

    $data['jadwal'] = $this->db
        ->select('
            jadwal_kuliah.*,
            mata_kuliah.kode_mk,
            mata_kuliah.nama_mk,
            mata_kuliah.sks,
            mata_kuliah.dosen,
            krs.semester,
            krs.tahun_ajaran
        ')
        ->from('jadwal_kuliah')
        ->join(
            'mata_kuliah',
            'mata_kuliah.id = jadwal_kuliah.mata_kuliah_id'
        )
        ->join(
            'krs_detail',
            'krs_detail.mata_kuliah_id = mata_kuliah.id'
        )
        ->join(
            'krs',
            'krs.id = krs_detail.krs_id'
        )
        ->where('krs.mahasiswa_id', $id)
        ->where('krs.semester', $mahasiswa['semester'])
        ->where('krs.status', 'Disetujui')
        ->order_by('FIELD(jadwal_kuliah.hari, "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu")', '', false)
        ->order_by('jadwal_kuliah.jam_mulai', 'ASC')
        ->get()
        ->result_array();

    $this->load->view('mahasiswa/jadwal', $data);
}
}