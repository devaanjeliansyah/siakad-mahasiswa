<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Nilai_model extends CI_Model
{
    // Mengambil daftar semester yang memiliki KRS
    public function get_semester_list()
    {
        return $this->db
            ->distinct()
            ->select('semester')
            ->from('krs')
            ->order_by('semester', 'ASC')
            ->get()
            ->result_array();
    }

    // Mengambil mahasiswa berdasarkan semester KRS
    public function get_mahasiswa_by_semester($semester)
    {
        return $this->db
            ->distinct()
            ->select('mahasiswa.id, mahasiswa.nim, mahasiswa.nama')
            ->from('krs')
            ->join('mahasiswa', 'mahasiswa.id = krs.mahasiswa_id')
            ->where('krs.semester', $semester)
            ->order_by('mahasiswa.nama', 'ASC')
            ->get()
            ->result_array();
    }

    // Mengambil mata kuliah yang diambil mahasiswa
    public function get_details_by_mahasiswa($mahasiswa_id, $semester)
    {
        return $this->db
            ->select('
                krs_detail.id AS krs_detail_id,
                mata_kuliah.kode_mk,
                mata_kuliah.nama_mk,
                mata_kuliah.sks,
                nilai.nilai_angka,
                nilai.nilai_huruf
            ')
            ->from('krs_detail')
            ->join('krs', 'krs.id = krs_detail.krs_id')
            ->join('mata_kuliah', 'mata_kuliah.id = krs_detail.mata_kuliah_id')
            ->join('nilai', 'nilai.krs_detail_id = krs_detail.id', 'left')
            ->where('krs.mahasiswa_id', $mahasiswa_id)
            ->where('krs.semester', $semester)
            ->get()
            ->result_array();
    }

    // Menyimpan atau memperbarui nilai
    public function simpan($krs_detail_id, $nilai_angka, $nilai_huruf)
    {
        $data = [
            'nilai_angka' => $nilai_angka,
            'nilai_huruf' => $nilai_huruf
        ];

        $nilai = $this->db
            ->where('krs_detail_id', $krs_detail_id)
            ->get('nilai')
            ->row_array();

        if ($nilai) {
            return $this->db
                ->where('krs_detail_id', $krs_detail_id)
                ->update('nilai', $data);
        }

        $data['krs_detail_id'] = $krs_detail_id;

        return $this->db->insert('nilai', $data);
    }
    // Mengambil nilai milik mahasiswa yang sedang login
public function get_by_mahasiswa($mahasiswa_id)
{
    return $this->db
        ->select('
            krs.semester,
            krs.tahun_ajaran,
            mata_kuliah.kode_mk,
            mata_kuliah.nama_mk,
            mata_kuliah.sks,
            nilai.nilai_angka,
            nilai.nilai_huruf
        ')
        ->from('krs_detail')
        ->join('krs', 'krs.id = krs_detail.krs_id')
        ->join('mata_kuliah', 'mata_kuliah.id = krs_detail.mata_kuliah_id')
        ->join('nilai', 'nilai.krs_detail_id = krs_detail.id', 'left')
        ->where('krs.mahasiswa_id', $mahasiswa_id)
        ->order_by('krs.semester', 'ASC')
        ->order_by('mata_kuliah.nama_mk', 'ASC')
        ->get()
        ->result_array();
}
}