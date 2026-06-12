<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }

    public function get_by_username($username)
    {
        return $this->db->get_where('users', array('username' => $username))->row_array();
    }

    public function insert($data)
    {
        return $this->db->insert('users', $data);
    }

    public function insert_id()
    {
        return $this->db->insert_id();
    }

    public function delete($id)
    {
        return $this->db->delete('users', array('id' => $id));
    }
}
