<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'auth/login';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Auth
$route['auth'] = 'auth/login';
$route['auth/attemptLogin'] = 'auth/attemptLogin';
$route['auth/logout'] = 'auth/logout';

// Admin
$route['admin'] = 'admin/index';
$route['admin/mahasiswa'] = 'admin/mahasiswa';
$route['admin/simpanMahasiswa'] = 'admin/simpanMahasiswa';
$route['admin/hapusMahasiswa/(:any)'] = 'admin/hapusMahasiswa/$1';
$route['admin/dosen'] = 'admin/dosen';
$route['admin/simpanDosen'] = 'admin/simpanDosen';
$route['admin/hapusDosen/(:any)'] = 'admin/hapusDosen/$1';
$route['admin/mataKuliah'] = 'admin/mataKuliah';
$route['admin/simpanMataKuliah'] = 'admin/simpanMataKuliah';
$route['admin/hapusMataKuliah/(:any)'] = 'admin/hapusMataKuliah/$1';

// Mahasiswa
$route['mahasiswa'] = 'mahasiswa/index';
$route['mahasiswa/krs'] = 'mahasiswa/krs';
$route['mahasiswa/tambahKrs'] = 'mahasiswa/tambahKrs';
$route['mahasiswa/hapusKrs/(:any)'] = 'mahasiswa/hapusKrs/$1';
$route['mahasiswa/khs'] = 'mahasiswa/khs';

// Dosen
$route['dosen'] = 'dosen/index';
$route['dosen/mataKuliah'] = 'dosen/mataKuliah';
$route['dosen/inputNilai/(:any)'] = 'dosen/inputNilai/$1';
$route['dosen/simpanNilai'] = 'dosen/simpanNilai';
