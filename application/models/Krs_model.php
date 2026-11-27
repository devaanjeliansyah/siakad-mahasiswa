<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Krs_model extends CI_Model
{
    public function get_by_mahasiswa($mahasiswa_id, $semester, $tahun_ajaran)
    {
        return $this->db
                    ->where('mahasiswa_id', $mahasiswa_id)
                    ->where('semester', $semester)
                    ->where('tahun_ajaran', $tahun_ajaran)
                    ->get('krs')
                    ->row_array();
    }

    public function insert($data)
    {
        $this->db->insert('krs', $data);

        return $this->db->insert_id();
    }

    public function insert_detail($data)
    {
        return $this->db->insert_batch('krs_detail', $data);
    }

    public function delete_details($krs_id)
    {
        return $this->db
                    ->where('krs_id', $krs_id)
                    ->delete('krs_detail');
    }

    public function get_details($krs_id)
    {
        return $this->db
                    ->select('krs_detail.*, mata_kuliah.kode_mk, mata_kuliah.nama_mk, mata_kuliah.sks, mata_kuliah.semester, mata_kuliah.dosen')
                    ->from('krs_detail')
                    ->join('mata_kuliah', 'mata_kuliah.id = krs_detail.mata_kuliah_id')
                    ->where('krs_id', $krs_id)
                    ->get()
                    ->result_array();
    }
    public function get_riwayat($mahasiswa_id)
{
    return $this->db
                ->where('mahasiswa_id', $mahasiswa_id)
                ->order_by('created_at', 'DESC')
                ->get('krs')
                ->result_array();
}
// Mengambil semua pengajuan KRS mahasiswa
public function get_all_krs()
{
    return $this->db
        ->select('krs.*, mahasiswa.nama, mahasiswa.nim')
        ->from('krs')
        ->join('mahasiswa', 'mahasiswa.id = krs.mahasiswa_id')
        ->order_by('krs.created_at', 'DESC')
        ->get()
        ->result_array();
}

// Mengubah status KRS
public function update_status($id, $status)
{
    return $this->db
        ->where('id', $id)
        ->update('krs', ['status' => $status]);
}
}