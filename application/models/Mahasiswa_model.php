<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model
{
    // Mengambil semua data mahasiswa
    public function get_all()
    {
        return $this->db->get('mahasiswa')->result_array();
    }

    // Menghitung seluruh mahasiswa
    public function count_all()
    {
        return $this->db->count_all('mahasiswa');
    }

    // Menghitung mahasiswa berdasarkan status
    public function count_status($status)
    {
        return $this->db
                    ->where('status', $status)
                    ->count_all_results('mahasiswa');
    }

    // Menambahkan mahasiswa
    public function insert($data)
    {
        return $this->db->insert('mahasiswa', $data);
    }
    public function get_rekap_jurusan()
{
    return $this->db
                ->select('jurusan, COUNT(*) as jumlah')
                ->from('mahasiswa')
                ->group_by('jurusan')
                ->get()
                ->result_array();
}
public function get_by_id($id)
{
    return $this->db
                ->where('id', $id)
                ->get('mahasiswa')
                ->row_array();
}

public function update($id, $data)
{
    return $this->db
                ->where('id', $id)
                ->update('mahasiswa', $data);
}

public function delete($id)
{
    return $this->db
                ->where('id', $id)
                ->delete('mahasiswa');
}
public function get_by_nim($nim)
{
    return $this->db
                ->where('nim', $nim)
                ->get('mahasiswa')
                ->row_array();
}
}