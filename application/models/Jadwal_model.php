<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal_model extends CI_Model
{
    // Mengambil semua jadwal kuliah
    public function get_all()
    {
        return $this->db
            ->select('
                jadwal_kuliah.*,
                mata_kuliah.kode_mk,
                mata_kuliah.nama_mk,
                mata_kuliah.sks,
                mata_kuliah.semester,
                mata_kuliah.dosen
            ')
            ->from('jadwal_kuliah')
            ->join(
                'mata_kuliah',
                'mata_kuliah.id = jadwal_kuliah.mata_kuliah_id'
            )
            ->order_by('FIELD(jadwal_kuliah.hari,
                "Senin", "Selasa", "Rabu",
                "Kamis", "Jumat", "Sabtu")', '', false)
            ->order_by('jadwal_kuliah.jam_mulai', 'ASC')
            ->get()
            ->result_array();
    }

    // Menambahkan jadwal
    public function insert($data)
    {
        return $this->db->insert('jadwal_kuliah', $data);
    }

    // Mengambil jadwal berdasarkan ID
    public function get_by_id($id)
    {
        return $this->db
            ->where('id', $id)
            ->get('jadwal_kuliah')
            ->row_array();
    }

    // Memperbarui jadwal
    public function update($id, $data)
    {
        return $this->db
            ->where('id', $id)
            ->update('jadwal_kuliah', $data);
    }

    // Menghapus jadwal
    public function delete($id)
    {
        return $this->db
            ->where('id', $id)
            ->delete('jadwal_kuliah');
    }
}