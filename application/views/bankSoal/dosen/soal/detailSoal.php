<!doctype html>
<html lang="en">

<head>
  <?php $this->load->helper('url'); ?>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
    integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
  <script src="https://code.jquery.com/jquery-3.7.0.js" integrity="sha256-JlqSTELeR4TLqP0OG9dxM7yDPqX1ox/HfgiSLBj8+kM="
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct"
    crossorigin="anonymous"></script>
  <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Philosopher:regular">
  <link rel="stylesheet" href="<?= base_url("/public/styles.css") ?>">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <title><?= $title; ?></title>
</head>

<body>
  <style>
    table {
      background-color: #fff;
    }
  </style>
  <div class="d-flex" id="wrapper">
    <div class="border-end" id="sidebar-wrapper">
      <div class="sidebar-heading border-bottom"
        style="font-family: 'Philosopher', sans-serif; background-color: #dc3545; color: #fff">
        <img src="https://inspire.unsrat.ac.id/resources/img/logo-unsrat-mosaic.png" class="ms-2" alt="Logo"
          style="width: 35px;">
        <span class="ms-2 fs-5">I N S P I R E </span>
      </div>
      <div class="list-group list-group-flush">
        <a class="list-group-item list-group-item-action list-group-item-light p-3" href="#!"><img
            src="https://cdn-icons-png.flaticon.com/512/5/5178.png" class="ms-2" alt="Logo" style="width: 30px;"><span
            class="ms-2 fs-8">Kuis</span></a>  
      </div>
    </div>
    <div id="page-content-wrapper" style="background-color: #f4f6f9;">
      <nav class="navbar navbar-expand-lg navbar-dark border-bottom" style="background-color: #dc3545;">
        <div class="container-fluid">
          <button id="sidebarToggle" style="background-color: #dc3545; color: #fff; border: none; height: 47px">☰</button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mt-2 mt-lg-0 ml-auto">
              <li class="nav-item dropdown">
                <!-- <a class="nav-link" data-toggle="dropdown" href="#" style="line-height: 0.8em;">
                  <small><span class="text-uppercase"><?= $this->session->userdata("fullname") ?></span></small><br> -->
                </a>
                <div class="dropdown-menu dropdown-menu-right" id="absolute">
                  <a href="<?= site_url("logout") ?>" class="dropdown-item">
                    KELUAR
                  </a>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </nav>
      <div class="container-fluid">
<div class="container">
    <div class="row">
        <div class="col">
            <h2 class="mt-2">Ujian <?= $ujian[0]['nama_ujian'] ?></h2><br>
            <a class="btn btn-primary mb-3 btn-sm mt-3" href="/bank-soal-ci3-dosen/index.php/bankSoal/<?= $id_mata_kuliah ?>/detail_ujian/<?= $id_ujian ?>/<?= $id_kelas ?>"><i class="bi bi-arrow-left"> </i>Kembali ke Daftar Soal</a>
            <br><br>
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Soal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="max-width: 800px;overflow:auto; word-wrap: break-word; white-space: pre-wrap;"><?= $soal[0]['soal'] ?></td>
                    </tr>
                </tbody>
            </table>
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col" style="width: 5%">Opsi</th>
                        <th scope="col" style="width: 95%">Jawaban</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="<?= ($soal[0]['jawaban_benar'] == 'A') ? 'table-success' : '' ?>">
                        <td>A.</td>
                        <td><?= $soal[0]['jawaban_a'] ?></td>
                    </tr>
                    <tr class="<?= ($soal[0]['jawaban_benar'] == 'B') ? 'table-success' : '' ?>">
                        <td>B.</td>
                        <td><?= $soal[0]['jawaban_b'] ?></td>
                    </tr>
                    <tr class="<?= ($soal[0]['jawaban_benar'] == 'C') ? 'table-success' : '' ?>">
                        <td>C.</td>
                        <td><?= $soal[0]['jawaban_c'] ?></td>
                    </tr>
                    <tr class="<?= ($soal[0]['jawaban_benar'] == 'D') ? 'table-success' : '' ?>">
                        <td>D.</td>
                        <td><?= $soal[0]['jawaban_d'] ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
    </div>
  </div>
  <script>
    window.addEventListener('DOMContentLoaded', event => {
      const sidebarToggle = document.body.querySelector('#sidebarToggle');
      if (sidebarToggle) {
        sidebarToggle.addEventListener('click', event => {
          event.preventDefault();
          document.body.classList.toggle('sb-sidenav-toggled');
          localStorage.setItem('sb|sidebar-toggle', document.body.classList.contains('sb-sidenav-toggled'));
        });
      }
    });
  </script>
</body>

</html>