<?php


class Soal extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');
    }

    public function daftarSoal($id_mata_kuliah, $id_ujian)
    {
        $this->load->model('UjianModel');
        $this->load->model('SoalV2Model');
        $data = [
            'title' => 'Bank Soal',
            'id_mata_kuliah' => $id_mata_kuliah,
            'bab' => $this->UjianModel->getUjian($id_ujian),
            'soal' => $this->SoalV2Model->getSoal()
        ];

        $this->load->view('bankSoal/dosen/soal/daftarSoal', $data);
    }

    public function tambahSoal($id_mata_kuliah, $id)
    {
        $data = [
            'title' => 'Bank Soal',
            'id_mata_kuliah' => $id_mata_kuliah,
            'id' => $id
        ];
        $this->load->helper('form');
        $this->load->view('bankSoal/dosen/soal/tambahSoal', $data);
    }

    public function simpanSoal($id_mata_kuliah, $id)
    {

        try {
            $this->load->model('SoalModel');
            $this->SoalModel->insert([
                'soal' => $this->input->post('soal'),
                'jawaban_a' => $this->input->post('jawaban_a'),
                'jawaban_b' => $this->input->post('jawaban_b'),
                'jawaban_c' => $this->input->post('jawaban_c'),
                'jawaban_d' => $this->input->post('jawaban_d'),
                'jawaban_benar' => $this->input->post('jawaban_benar'),
                'id_bab' => $id
            ]);
        } catch (Exception $e) {
            var_dump($e);
            exit();
        }


        $this->session->set_flashdata('pesan', 'Soal berhasil ditambahkan');
        redirect('/bankSoal/' . $id_mata_kuliah . '/bab/' . $id);
    }

    public function hapusSoal($id_mata_kuliah, $id_Ujian, $id, $id_kelas)
    {

        $this->load->model('SoalV2Model');
        $this->SoalV2Model->delete($id);
        $this->session->set_flashdata('pesan', 'Soal berhasil dihapus');
        redirect('/bankSoal/' . $id_mata_kuliah . '/detail_ujian/' . $id_Ujian . '/' . $id_kelas);
    }

    public function ubahSoal($id_mata_kuliah, $id_ujian, $id, $id_kelas)
    {

        $this->load->model('SoalV2Model');
        $data = [
            'title' => 'Bank Soal',
            'soal' => $this->SoalV2Model->getSoal($id)[0],
            'id_mata_kuliah' => $id_mata_kuliah,
            'id_ujian' => $id_ujian,
            'id_kelas' => $id_kelas
        ];

        $this->load->view('bankSoal/dosen/soal/ubahSoal', $data);
    }

    public function updateSoal($id_mata_kuliah, $id_ujian, $id)
    {
        $this->load->model('SoalV2Model');
        $soalLama = $this->SoalV2Model->getSoal($id)[0];
        if (
            $soalLama['soal'] == $this->input->post('soal')
            && $soalLama['jawaban_a'] == $this->input->post('jawaban_a')
            && $soalLama['jawaban_b'] == $this->input->post('jawaban_b')
            && $soalLama['jawaban_c'] == $this->input->post('jawaban_c')
            && $soalLama['jawaban_d'] == $this->input->post('jawaban_d')
            && $soalLama['jawaban_benar'] == $this->input->post('jawaban_benar')
        ) {
            return redirect()->to('/banksoal/' . $id_mata_kuliah . '/ujian/' . $id_ujian . '/ubah_soal/' . $id)->withInput();
        }

        $this->SoalV2Model->save([
            'id' => $id,
            'soal' => $this->input->post('soal'),
            'jawaban_a' => $this->input->post('jawaban_a'),
            'jawaban_b' => $this->input->post('jawaban_b'),
            'jawaban_c' => $this->input->post('jawaban_c'),
            'jawaban_d' => $this->input->post('jawaban_d'),
            'jawaban_benar' => $this->input->post('jawaban_benar'),
            'id_ujian' => $id_ujian,
        ]);
        $this->session->set_flashdata('pesan', 'Soal berhasil diubah');
        redirect('/dosen');
    }

    public function detailSoal($id_mata_kuliah, $id_ujian, $id, $id_kelas)
    {
        $this->load->model('SoalV2Model');
        $this->load->model('UjianModel');
        $data = [
            'title' => 'Bank Soal',
            'soal' => $this->SoalV2Model->getSoal($id),
            'id_mata_kuliah' => $id_mata_kuliah,
            'id_ujian' => $id_ujian,
            'ujian' => $this->UjianModel->getUjian($id_ujian),
            'id_kelas' => $id_kelas
        ];

        $this->load->view('bankSoal/dosen/soal/detailSoal', $data);
    }

    function uploadGambar()
    {

        $this->load->library('upload');

        $config['upload_path'] = './uploads/berkas/';
        $config['allowed_types'] = 'gif|jpg|png';
        $config['max_size'] = 2048;
        $config['encrypt_name'] = TRUE;

        $this->upload->initialize($config);

        if ($this->upload->do_upload('file')) {
            $data = $this->upload->data();
            $file_url = base_url('uploads/berkas/' . $data['file_name']);
            echo $file_url;
        } else {
            $error = $this->upload->display_errors();
            echo $error;
        }
    }

    function deleteGambar()
    {
        $src = $this->request->getVar('src');
        if ($src) {
            $file_name = str_replace(base_url() . "/", "", $src);
            if (unlink($file_name)) {
                echo "Delete file berhasil";
            }
        }
    }
}
