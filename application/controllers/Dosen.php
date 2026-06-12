<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dosen extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Krs_model');
        $this->load->model('Nilai_model');
        $this->load->model('MataKuliah_model');
    }

    private function check_auth()
    {
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'dosen') {
            return FALSE;
        }
        return TRUE;
    }

    public function index()
    {
        if (!$this->check_auth()) redirect('auth');
        $this->load->view('dosen/dashboard');
    }

    public function mataKuliah()
    {
        if (!$this->check_auth()) redirect('auth');
        $data['mata_kuliah'] = $this->MataKuliah_model->get_all();
        $this->load->view('dosen/mata_kuliah', $data);
    }

    public function inputNilai($kode_mk)
    {
        if (!$this->check_auth()) redirect('auth');

        $data['mk'] = $this->MataKuliah_model->get_by_kode($kode_mk);
        $data['krs'] = $this->Krs_model->get_krs_by_mata_kuliah($kode_mk);

        $this->load->view('dosen/input_nilai', $data);
    }

    public function simpanNilai()
    {
        if (!$this->check_auth()) redirect('auth');

        $id_krs = $this->input->post('id_krs');
        $kode_mk = $this->input->post('kode_mk');
        $nilai_angka = $this->input->post('nilai_angka');

        // Konversi nilai angka ke huruf
        $nilai_huruf = 'E';
        if ($nilai_angka >= 85) $nilai_huruf = 'A';
        elseif ($nilai_angka >= 70) $nilai_huruf = 'B';
        elseif ($nilai_angka >= 55) $nilai_huruf = 'C';
        elseif ($nilai_angka >= 40) $nilai_huruf = 'D';

        $id_nilai = $this->input->post('id_nilai');

        if ($id_nilai) {
            $this->Nilai_model->update($id_nilai, array(
                'nilai_angka' => $nilai_angka,
                'nilai_huruf' => $nilai_huruf
            ));
        } else {
            $this->Nilai_model->insert(array(
                'id_krs' => $id_krs,
                'nilai_angka' => $nilai_angka,
                'nilai_huruf' => $nilai_huruf
            ));
        }

        redirect('dosen/inputNilai/' . $kode_mk);
    }
}
