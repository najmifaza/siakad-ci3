<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Nilai_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }

    public function insert($data)
    {
        return $this->db->insert('nilai', $data);
    }

    public function update($id_nilai, $data)
    {
        return $this->db->update('nilai', $data, array('id_nilai' => $id_nilai));
    }
}
