<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Krs_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }

    public function get_krs_mahasiswa($nim)
    {
        $this->db->select('krs.*, mata_kuliah.nama_mk, mata_kuliah.sks, mata_kuliah.semester, nilai.nilai_angka, nilai.nilai_huruf');
        $this->db->from('krs');
        $this->db->join('mata_kuliah', 'mata_kuliah.kode_mk = krs.kode_mk');
        $this->db->join('nilai', 'nilai.id_krs = krs.id_krs', 'left');
        $this->db->where('krs.nim', $nim);
        return $this->db->get()->result_array();
    }

    public function get_krs_by_mata_kuliah($kode_mk)
    {
        $this->db->select('krs.*, mahasiswa.nama_mahasiswa, nilai.nilai_angka, nilai.nilai_huruf, nilai.id_nilai');
        $this->db->from('krs');
        $this->db->join('mahasiswa', 'mahasiswa.nim = krs.nim');
        $this->db->join('nilai', 'nilai.id_krs = krs.id_krs', 'left');
        $this->db->where('krs.kode_mk', $kode_mk);
        return $this->db->get()->result_array();
    }

    public function get_by_id($id_krs)
    {
        return $this->db->get_where('krs', array('id_krs' => $id_krs))->row_array();
    }

    public function find_existing($nim, $kode_mk)
    {
        return $this->db->get_where('krs', array('nim' => $nim, 'kode_mk' => $kode_mk))->row_array();
    }

    public function insert($data)
    {
        return $this->db->insert('krs', $data);
    }

    public function insert_id()
    {
        return $this->db->insert_id();
    }

    public function delete($id_krs)
    {
        return $this->db->delete('krs', array('id_krs' => $id_krs));
    }
}
