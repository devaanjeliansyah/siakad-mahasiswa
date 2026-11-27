<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mata_kuliah_model extends CI_Model
{
    // Mengambil semua mata kuliah
    public function get_all()
    {
        return $this->db
                    ->order_by('semester', 'ASC')
                    ->get('mata_kuliah')
                    ->result_array();
    }

    // Mengambil mata kuliah berdasarkan ID
    public function get_by_id($id)
    {
        return $this->db
                    ->where('id', $id)
                    ->get('mata_kuliah')
                    ->row_array();
    }

    // Menambahkan mata kuliah
    public function insert($data)
    {
        return $this->db->insert('mata_kuliah', $data);
    }

    // Mengubah mata kuliah
    public function update($id, $data)
    {
        return $this->db
                    ->where('id', $id)
                    ->update('mata_kuliah', $data);
    }

    // Menghapus mata kuliah
    public function delete($id)
    {
        return $this->db
                    ->where('id', $id)
                    ->delete('mata_kuliah');
    }
    public function get_by_prodi($prodi)
{
    return $this->db
                ->where('prodi', $prodi)
                ->order_by('semester', 'ASC')
                ->get('mata_kuliah')
                ->result_array();
}
}