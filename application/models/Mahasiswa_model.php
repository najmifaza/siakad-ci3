<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }

    public function get_all_with_user()
    {
        $this->db->select('mahasiswa.*, users.username');
        $this->db->from('mahasiswa');
        $this->db->join('users', 'users.id = mahasiswa.user_id');
        return $this->db->get()->result_array();
    }

    public function get_by_nim($nim)
    {
        return $this->db->get_where('mahasiswa', array('nim' => $nim))->row_array();
    }

    public function insert($data)
    {
        return $this->db->insert('mahasiswa', $data);
    }

    public function delete($nim)
    {
        return $this->db->delete('mahasiswa', array('nim' => $nim));
    }
}
