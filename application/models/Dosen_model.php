<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dosen_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }

    public function get_all_with_user()
    {
        $this->db->select('dosen.*, users.username');
        $this->db->from('dosen');
        $this->db->join('users', 'users.id = dosen.user_id');
        return $this->db->get()->result_array();
    }

    public function get_by_nidn($nidn)
    {
        return $this->db->get_where('dosen', array('nidn' => $nidn))->row_array();
    }

    public function insert($data)
    {
        return $this->db->insert('dosen', $data);
    }

    public function delete($nidn)
    {
        return $this->db->delete('dosen', array('nidn' => $nidn));
    }
}
