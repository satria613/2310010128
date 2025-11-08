<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model
{
   public function lihatData()
{
    $this->db->select('mahasiswa.*, prodi.nama_prodi');
    $this->db->from('mahasiswa');
    $this->db->join('prodi', 'mahasiswa.id_prodi = prodi.id_prodi', 'left');
    $query = $this->db->get();
    return $query->result();
}

    public function metodeResult()
    {
        return $this->db->get('mahasiswa')->result();
    }

    public function metodeRow()
    {
        return $this->db->get_where('mahasiswa', ['id_mahasiswa' => 1])->row();
    }

    public function metodeResultArray()
    {
        return $this->db->get('mahasiswa')->result_array();
    }

    public function metodeRowArray()
    {
        return $this->db->get_where('mahasiswa', ['id_mahasiswa' => 1])->row_array();
    }

    public function simpan($data)
    {
        return $this->db->insert('mahasiswa', $data);
    }

    public function getById($id)
    {
        return $this->db->get_where('mahasiswa', ['id_mahasiswa' => $id])->row();
    }

    public function perbaharui($id, $data)
    {
        $this->db->where('id_mahasiswa', $id);
        return $this->db->update('mahasiswa', $data);
    }

    public function hapus($id)
    {
        $this->db->where('id_mahasiswa', $id);
        return $this->db->delete('mahasiswa');
    }
}
