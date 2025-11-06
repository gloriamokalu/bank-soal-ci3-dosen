<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['mahasiswa/(:num)'] = 'Mahasiswa/masukUjian/$1';
$route['logout'] = 'Mahasiswa/masukUjian';
$route['register'] = 'AuthController/register';
$route['banksoal'] = 'BankSoal/index';
$route['dosen'] = 'BankSoal/index';
$route['bankSoal/dosen'] = 'BankSoal/index';
$route['banksoal/dosen'] = 'BankSoal/index';
$route['bankSoal/(:num)/(:num)'] = 'BankSoal/daftarBab/$1/$2';
$route['bankSoal/(:num)/tambah_ujian/(:num)'] = 'Ujian/tambahUjian/$1/$2';
$route['bankSoal/(:num)/tambah_bab'] = 'BankSoal/tambahBab/$1';
$route['bankSoal/(:num)/ujian/(:num)'] = 'Soal/daftarSoal/$1/$2';
$route['bankSoal/(:num)/detail_ujian/(:any)/(:num)'] = 'Ujian/detailUjian/$1/$2/$3';
$route['bankSoal/(:num)/update_ujian/(:any)/(:num)'] = 'Ujian/updateUjian/$1/$2/$3';
$route['bankSoal/(:num)/ubah_ujian/(:any)/(:num)'] = 'Ujian/ubahUjian/$1/$2/$3';
$route['bankSoal/(:num)/ubah_bab/(:num)'] = 'BankSoal/ubahBab/$1/$2';
$route['bankSoal/(:num)/hapus_ujian/(:any)/(:num)'] = 'Ujian/hapusUjian/$1/$2/$3';
$route['bankSoal/(:num)/hapus_bab/(:num)'] = 'BankSoal/hapusBab/$1/$2';
$route['bankSoal/simpan_ujian/(:num)/(:num)'] = 'Ujian/simpanUjian/$1/$2';
$route['bankSoal/(:num)/simpan_bab'] = 'BankSoal/simpanBab/$1';
$route['bankSoal/(:num)/bab/(:num)/tambah_soal'] = 'Soal/tambahSoal/$1/$2';
$route['bankSoal/(:num)/ujian/(:any)/detail_soal/(:num)/(:num)'] = 'Soal/detailSoal/$1/$2/$3/$4';
$route['bankSoal/(:num)/bab/(:num)/simpan_soal'] = 'Soal/simpanSoal/$1/$2';
$route['bankSoal/(:num)/ujian/(:any)/ubah_soal/(:num)/(:num)'] = 'Soal/ubahSoal/$1/$2/$3/$4';
$route['bankSoal/(:num)/bab/(:num)/hapus_soal/(:num)'] = 'Soal/hapusSoal/$1/$2/$3';
$route['bankSoal/(:num)/update_bab/(:num)'] = 'BankSoal/updateBab/$1/$2';
$route['banksoal/mahasiswa/(:num)']='Mahasiswa/masukUjian/$1';
$route['banksoal/ujian/mendaftar_ujian/(:num)']='Mahasiswa/mendaftarUjian/$1';
$route['banksoal/mata_kuliah/tambah_mata_kuliah']='BankSoal/tambahMataKuliah';
$route['banksoal/mata_kuliah/simpan_mata_kuliah']='MataKuliah/simpanMataKuliah';
$route['banksoal/hasil_ujian']='Ujian/hasilUjian';
$route['banksoal/upload_gambar']='Soal/uploadGambar';
$route['banksoal/form_hasil_ujian']='Ujian/formHasilUjian';
$route['banksoal/mata_kuliah/(:num)/hapus_mata_kuliah']='MataKuliah/deleteMataKuliah/$1';
$route['ujian/detail_ujian/(:num)']='Mahasiswa/detailUjian/$1';
$route['ujian/mulai_ujian/(:num)']='Mahasiswa/mulaiUjian/$1';
$route['ujian/masuk_ujian/(:num)']='Mahasiswa/masukUjian/$1';
$route['bankSoal/save-code']='Ujian/saveCode';
$route['ujian/simpan_jawaban_dipilih']='Mahasiswa/simpanJawabanDipilih';
$route['ujian/hasil_ujian/(:num)']='Mahasiswa/hasilUjian/$1';
$route['bankSoal/(:num)/ujian/(:any)/update_soal/(:num)'] = 'Soal/updateSoal/$1/$2/$3';
$route['bankSoal/(:num)/ujian/(:any)/hapus_soal/(:num)/(:num)'] = 'Soal/hapusSoal/$1/$2/$3/$4';


