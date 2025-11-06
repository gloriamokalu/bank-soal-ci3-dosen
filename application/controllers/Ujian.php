<?php



defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . '..\vendor\autoload.php';

class Ujian extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->database();
        $this->load->dbutil();
        $this->load->helper('file');
        $this->load->helper('download');
    }

    public function tambahUjian($id, $idKelas)
    {
        $this->load->model('BabModel');
        $this->load->model('KelasModel');
        $this->load->model('MataKuliahModel');
        $this->load->model('UjianModel');
        $data = [
            'title' => 'Bank Soal',
            'id' => $id,
            'idKelas' => $idKelas,
            'bab' => $this->BabModel->getBab(),
            'ujian' => $this->UjianModel->getUjian($id),
            'mata_kuliah' => $this->MataKuliahModel->getMataKuliah(),
            'kelas' => $this->KelasModel->getKelas(),
            'session' => ["fullname" => $this->session->userdata("fullname")],
        ];

        $this->load->view('bankSoal/dosen/ujian/tambahUjian', $data);
    }

    public function detailUjian($id_mata_kuliah, $id, $idKelas)
    {
        $this->load->model('UjianModel');
        $this->load->model('SoalModel');
        $this->load->model('SoalV2Model');
        $this->load->model('KodeUjianModel');
        $data = [
            'title' => 'Bank Soal',
            'id_mata_kuliah' => $id_mata_kuliah,
            'ujian' => $this->UjianModel->getUjian($id)[0],
            'soal_model' => $this->SoalModel->getSoal(),
            'soal' => $this->SoalV2Model->getSoalByIdUjian($id),
            'kode_ujian' => $this->KodeUjianModel->getKodeUjianByUjian($id),
            'id_kelas' => $idKelas
        ];
        if (empty($data['ujian'])) {
            throw new Exception('Id Soal Ujian ' . $id . ' tidak ditemukan.');
        }

        $this->load->view('bankSoal/dosen/ujian/detailUjian', $data);
    }

    public function ubahUjian($id_mata_kuliah, $id, $idKelas)
    {
        $this->load->model('UjianModel');
        $data = [
            'title' => 'Bank Soal',
            'ujian' => $this->UjianModel->getUjian($id)[0],
            'id' => $id_mata_kuliah,
            'id_kelas' => $idKelas
        ];

        $this->load->view('bankSoal/dosen/ujian/ubahUjian', $data);
    }

    public function hapusUjian($id_mata_kuliah, $id, $id_kelas)
    {
        $this->load->model('UjianModel');
        $this->UjianModel->delete($id);
        $this->session->set_flashdata('pesan', ' Kuis berhasil dihapus');
        redirect("/bankSoal/" .  $id_mata_kuliah . "/" . $id_kelas);
    }

    public function simpanUjian($id, $idKelas)
    {
        $results = json_decode($this->input->post('data_collection'), true)['data'];
        $this->load->database();
        $this->load->model('SoalV2Model');
        $this->load->model('UjianModel');
        $query = $this->db->select('nama_ujian')
            ->from('ujian')
            ->where('id_mata_kuliah', $this->input->post('mata_kuliah'))
            ->where('id_kelas', $this->input->post('kelas'))
            ->where('nama_ujian', $this->input->post('nama_ujian'));
        $result = $query->get()->result_array();
        if ($result) {
            $same_nama = array_filter($result, function ($row) {
                return $row['nama_ujian'] === $this->input->post('nama_ujian');
            });
            $rules_nama_ujian = $same_nama ? 'required|is_unique[ujian.nama_ujian]' : 'required';
        } else {
            $rules_nama_ujian = 'required';
        }
        $random = $this->input->post('randomizeQuestions') === "true" ? 1 : 0;
        $waktu_buka_ujian = $this->input->post('waktu_buka_ujian');
        $waktu_tutup_ujian = $this->input->post('waktu_tutup_ujian');
        $deskripsi = $this->input->post('deskripsi_ujian');
        // $random = isset($_POST['random']) ? 1 : 0;
        $id_ujian = uniqid();
        $this->UjianModel->insert([
            'id' => $id_ujian,
            'deskripsi_ujian'=> $deskripsi,
            'nama_ujian' => $this->input->post('nama_ujian'),
            'waktu_buka_ujian' => date('Y-m-d H:i:s', strtotime($waktu_buka_ujian)),
            'waktu_tutup_ujian' => date('Y-m-d H:i:s', strtotime($waktu_tutup_ujian)),
            'durasi_ujian' => $this->input->post('durasi'),
            'nilai_minimum_kelulusan' => $this->input->post('nilai_minimum'),
            'random' => $random,
            'ruang_ujian' => $this->input->post('ruang_ujian'),
            'id_kelas' => $id,
            'id_mata_kuliah' => $idKelas,
            'jumlah_soal' => $this->input->post('questionCount'),
        ]);
        foreach ($results as $result) {
            try {
                $this->SoalV2Model->insert([
                    'soal' => $result["question"],
                    'jawaban_a' => $result["options"]["A"],
                    'jawaban_b' => $result["options"]["B"],
                    'jawaban_c' => $result["options"]["C"],
                    'jawaban_d' => $result["options"]["D"],
                    'jawaban_benar' => $result["correctAnswer"],
                    'id_ujian' => $id_ujian
                ]);
            } catch (Exception $e) {
                var_dump($e);
                exit();
            }
        }



        $this->session->set_flashdata('pesan_ujian', 'Quiz dan soal berhasil ditambahkan');
        redirect('/banksoal/');
    }

    public function updateUjian($id_mata_kuliah, $id, $id_kelas)
    {
        $this->load->database();
        $this->load->model('UjianModel');
        $this->load->model('BabUntukUjianModel');
        $ruang_ujian = $this->input->post('ruang_ujian');
        if ((null == $ruang_ujian)) {
            $ruang_ujian = null;
        }
        $waktu_buka_ujian = $this->input->post('waktu_buka_ujian');
        $waktu_tutup_ujian = $this->input->post('waktu_tutup_ujian');
        $ujianLama = $this->UjianModel->getUjian($id);
        if (
            $ujianLama['nama_ujian'] == $this->input->post('nama_ujian')
            && $ujianLama['deskripsi_ujian'] == $this->input->post('deskripsi_ujian')
            && $ujianLama['waktu_buka_ujian'] == date('Y-m-d H:i:s', strtotime($waktu_buka_ujian))
            && $ujianLama['waktu_tutup_ujian'] == date('Y-m-d H:i:s', strtotime($waktu_tutup_ujian))
            && $ujianLama['durasi_ujian'] == $this->input->post('durasi_ujian')
            && $ujianLama['nilai_minimum_kelulusan'] == $this->request->getVar('nilai_minimum_kelulusan')
            && $ujianLama['ruang_ujian'] == $this->input->post('ruang_ujian')
            && $ujianLama['jumlah_soal'] == $this->input->post('jumlah_soal')
        ) {
            redirect('/banksoal/' . $id_mata_kuliah . '/ubah_ujian/' . $id)->withInput();
        }

        $this->UjianModel->save($id, [
            'nama_ujian' => $this->input->post('nama_ujian'),
            'deskripsi_ujian' => $this->input->post('deskripsi_ujian'),
            'waktu_buka_ujian' => date('Y-m-d H:i:s', strtotime($waktu_buka_ujian)),
            'waktu_tutup_ujian' => date('Y-m-d H:i:s', strtotime($waktu_tutup_ujian)),
            'durasi_ujian' => $this->input->post('durasi_ujian'),
            'nilai_minimum_kelulusan' => $this->input->post('nilai_minimum_kelulusan'),
            'ruang_ujian' => $ruang_ujian,
            'id_mata_kuliah' => $id_mata_kuliah,
            'id_kelas' => $id_kelas
        ]);

        $this->session->set_flashdata('pesan', 'Quiz berhasil diubah');
        redirect('bankSoal/' . $id_mata_kuliah . "/" . $id_kelas);
    }

    public function saveCode()
    {
        $this->load->model('KodeUjianModel');
        $kode_ujian = $this->input->post('kode_ujian');
        $id_ujian = $this->input->post('id_ujian');

        $this->KodeUjianModel->insert([
            'kode_ujian' => $kode_ujian,
            'id_ujian' => $id_ujian
        ]);

        return $this->response->setJSON(['success' => true]);
    }

    public function hasilUjian()
    {
        $this->load->model('UjianModel');
        $this->load->model('UsersModel');
        $user = $this->UsersModel->getUserByUsername($this->input->post('username'));

        $payload = [
            'mata_kuliah' => $this->input->post('mata_kuliah'),
            'id_user' => $user ? $user["id"] : "",
            'kode_ujian' => $this->input->post('kode_ujian'),
            'kelas' => $this->input->post('kelas')
        ];
        $data = [
            'hasil_ujian' => $this->UjianModel->hasilUjian($payload)
        ];
        $this->load->view('banksoal/dosen/ujian/HasilUjian', $data);
    }

    public function formHasilUjian()
    {
        $this->load->model('UjianModel');
        $payload = [
            'mata_kuliah' => '',
            'id_user' => '',
            'kode_ujian' => '',
            'kelas' => ''
        ];
        $data = [
            'hasil_ujian' => $this->UjianModel->hasilUjian($payload)
        ];
        $this->load->view('banksoal/dosen/ujian/formHasilUjian', $data);
    }
}
