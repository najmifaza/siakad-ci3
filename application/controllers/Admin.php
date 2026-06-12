<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mahasiswa_model');
        $this->load->model('User_model');
        $this->load->model('Dosen_model');
        $this->load->model('MataKuliah_model');
    }

    private function check_auth()
    {
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'admin') {
            return FALSE;
        }
        return TRUE;
    }

    public function index()
    {
        if (!$this->check_auth()) redirect('auth');
        $this->load->view('admin/dashboard');
    }

    // ================= CRUD MAHASISWA =================

    public function mahasiswa()
    {
        if (!$this->check_auth()) redirect('auth');
        $data['mahasiswa'] = $this->Mahasiswa_model->get_all_with_user();
        $this->load->view('admin/mahasiswa/index', $data);
    }

    public function simpanMahasiswa()
    {
        if (!$this->check_auth()) redirect('auth');

        $nim = $this->input->post('nim');
        $nama = $this->input->post('nama_mahasiswa');
        $jurusan = $this->input->post('jurusan');
        $angkatan = $this->input->post('angkatan');

        // Akun login otomatis menggunakan NIM sebagai username & password
        $username = $nim;
        $password = password_hash($nim, PASSWORD_BCRYPT);

        // Transaksi Database
        $this->db->trans_start();

        // Input ke tabel users terlebih dahulu
        $this->User_model->insert(array(
            'username' => $username,
            'password' => $password,
            'role'     => 'mahasiswa'
        ));

        // Ambil ID user yang baru saja terbuat
        $userId = $this->User_model->insert_id();

        // Input ke tabel mahasiswa
        $this->Mahasiswa_model->insert(array(
            'nim'            => $nim,
            'nama_mahasiswa' => $nama,
            'jurusan'        => $jurusan,
            'angkatan'       => $angkatan,
            'user_id'        => $userId
        ));

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Gagal menambahkan data mahasiswa.');
        } else {
            $this->session->set_flashdata('success', 'Data mahasiswa dan akun login berhasil dibuat!');
        }

        redirect('admin/mahasiswa');
    }

    public function hapusMahasiswa($nim)
    {
        if (!$this->check_auth()) redirect('auth');

        $mhs = $this->Mahasiswa_model->get_by_nim($nim);

        if ($mhs) {
            $this->User_model->delete($mhs['user_id']);
            $this->session->set_flashdata('success', 'Data mahasiswa berhasil dihapus.');
        }

        redirect('admin/mahasiswa');
    }

    // ================= CRUD DOSEN =================

    public function dosen()
    {
        if (!$this->check_auth()) redirect('auth');
        $data['dosen'] = $this->Dosen_model->get_all_with_user();
        $this->load->view('admin/dosen/index', $data);
    }

    public function simpanDosen()
    {
        if (!$this->check_auth()) redirect('auth');

        $nidn = $this->input->post('nidn');
        $nama = $this->input->post('nama_dosen');
        $email = $this->input->post('email');

        $this->db->trans_start();

        // Buat akun login pakai NIDN
        $this->User_model->insert(array(
            'username' => $nidn,
            'password' => password_hash($nidn, PASSWORD_BCRYPT),
            'role'     => 'dosen'
        ));

        $userId = $this->User_model->insert_id();

        // Simpan data dosen
        $this->Dosen_model->insert(array(
            'nidn'       => $nidn,
            'nama_dosen' => $nama,
            'email'      => $email,
            'user_id'    => $userId
        ));

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Gagal menambahkan data dosen.');
        } else {
            $this->session->set_flashdata('success', 'Data dosen dan akun login berhasil dibuat!');
        }

        redirect('admin/dosen');
    }

    public function hapusDosen($nidn)
    {
        if (!$this->check_auth()) redirect('auth');
        $dsn = $this->Dosen_model->get_by_nidn($nidn);
        if ($dsn) {
            $this->User_model->delete($dsn['user_id']);
            $this->session->set_flashdata('success', 'Data dosen berhasil dihapus.');
        }
        redirect('admin/dosen');
    }

    // ================= CRUD MATA KULIAH =================

    public function mataKuliah()
    {
        if (!$this->check_auth()) redirect('auth');
        $data['mata_kuliah'] = $this->MataKuliah_model->get_all();
        $this->load->view('admin/mata_kuliah/index', $data);
    }

    public function simpanMataKuliah()
    {
        if (!$this->check_auth()) redirect('auth');

        $this->MataKuliah_model->insert(array(
            'kode_mk'  => $this->input->post('kode_mk'),
            'nama_mk'  => $this->input->post('nama_mk'),
            'sks'      => $this->input->post('sks'),
            'semester' => $this->input->post('semester'),
        ));

        $this->session->set_flashdata('success', 'Mata Kuliah berhasil ditambahkan!');
        redirect('admin/mataKuliah');
    }

    public function hapusMataKuliah($kode_mk)
    {
        if (!$this->check_auth()) redirect('auth');
        $this->MataKuliah_model->delete($kode_mk);
        $this->session->set_flashdata('success', 'Mata Kuliah berhasil dihapus.');
        redirect('admin/mataKuliah');
    }
}
