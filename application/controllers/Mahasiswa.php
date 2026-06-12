<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Krs_model');
        $this->load->model('MataKuliah_model');
    }

    private function check_auth()
    {
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'mahasiswa') {
            return FALSE;
        }
        return TRUE;
    }

    public function index()
    {
        if (!$this->check_auth()) redirect('auth');
        $this->load->view('mahasiswa/dashboard');
    }

    public function krs()
    {
        if (!$this->check_auth()) redirect('auth');
        $nim = $this->session->userdata('username'); // User ID for mahasiswa is NIM

        $data['mata_kuliah'] = $this->MataKuliah_model->get_all();
        $data['krs'] = $this->Krs_model->get_krs_mahasiswa($nim);

        $this->load->view('mahasiswa/krs', $data);
    }

    public function tambahKrs()
    {
        if (!$this->check_auth()) redirect('auth');

        $nim = $this->session->userdata('username');
        $kode_mk = $this->input->post('kode_mk');
        $tahun_akademik = '2025/2026';

        // Cek jika sudah ada di KRS
        $exists = $this->Krs_model->find_existing($nim, $kode_mk);
        if (!$exists) {
            $this->Krs_model->insert(array(
                'nim' => $nim,
                'kode_mk' => $kode_mk,
                'tahun_akademik' => $tahun_akademik
            ));
        }

        redirect('mahasiswa/krs');
    }

    public function hapusKrs($id_krs)
    {
        if (!$this->check_auth()) redirect('auth');

        $krs = $this->Krs_model->get_by_id($id_krs);
        if ($krs && $krs['nim'] == $this->session->userdata('username')) {
            $this->Krs_model->delete($id_krs);
        }

        redirect('mahasiswa/krs');
    }

    public function khs()
    {
        if (!$this->check_auth()) redirect('auth');
        $nim = $this->session->userdata('username');

        $data['krs'] = $this->Krs_model->get_krs_mahasiswa($nim);

        $this->load->view('mahasiswa/khs', $data);
    }
}
