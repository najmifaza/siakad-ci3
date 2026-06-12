<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MataKuliah_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }

    public function get_all()
    {
        return $this->db->get('mata_kuliah')->result_array();
    }

    public function get_by_kode($kode_mk)
    {
        return $this->db->get_where('mata_kuliah', array('kode_mk' => $kode_mk))->row_array();
    }

    public function insert($data)
    {
        return $this->db->insert('mata_kuliah', $data);
    }

    public function delete($kode_mk)
    {
        return $this->db->delete('mata_kuliah', array('kode_mk' => $kode_mk));
    }
}
