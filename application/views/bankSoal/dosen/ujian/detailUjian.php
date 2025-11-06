<!doctype html>
<html lang="en">

<head>
    <?php $this->load->helper('url'); ?>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.0.js"
        integrity="sha256-JlqSTELeR4TLqP0OG9dxM7yDPqX1ox/HfgiSLBj8+kM=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct"
        crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Philosopher:regular">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url("/public/styles.css") ?>">
    <title><?= $title; ?></title>
</head>

<body>
    <script id="MathJax-script" async
  src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-chtml.js">
</script>
    <style>
        table {
            background-color: #fff;
        }

        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background: white;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
            transform: scale(0.7);
            opacity: 0;
            transition: all 0.3s ease;
            animation: modalSlideIn 0.3s ease forwards;
        }

        @keyframes modalSlideIn {
            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .warning-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #ffa726, #ff7043);
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: white;
            font-weight: bold;
            box-shadow: 0 8px 25px rgba(255, 112, 67, 0.3);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        .modal-title {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
        }

        .modal-message {
            font-size: 16px;
            color: #666;
            margin-bottom: 30px;
            line-height: 1.5;
        }

        .modal-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .modal-btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            min-width: 100px;
        }

        .btn-yes {
            background: linear-gradient(135deg, #4ecdc4, #44a08d);
            color: white;
            box-shadow: 0 4px 15px rgba(78, 205, 196, 0.3);
        }

        .btn-yes:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(78, 205, 196, 0.4);
        }

        .btn-no {
            background: linear-gradient(135deg, #ff6b6b, #ee5a52);
            color: white;
            box-shadow: 0 4px 15px rgba(238, 90, 82, 0.3);
        }

        .btn-no:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(238, 90, 82, 0.4);
        }

        .result-message {
            margin-top: 20px;
            padding: 15px;
            border-radius: 8px;
            display: none;
        }

        .success-message {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .info-message {
            background: linear-gradient(135deg, #d1ecf1, #bee5eb);
            color: #0c5460;
            border: 1px solid #bee5eb;
        }

        h1 {
            color: #333;
            margin-bottom: 30px;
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
                <a class="list-group-item list-group-item-action list-group-item-light p-3" href="/bank-soal-ci3-dosen/index.php/banksoal"><img
                        src="https://cdn-icons-png.flaticon.com/512/5/5178.png" class="ms-2" alt="Logo"
                        style="width: 30px;"><span class="ms-2 fs-8">Kuis</span></a>
            </div>
        </div>
        <div id="page-content-wrapper" style="background-color: #f4f6f9;">
            <nav class="navbar navbar-expand-lg navbar-dark border-bottom" style="background-color: #dc3545;">
                <div class="container-fluid">
                    <button id="sidebarToggle" style="background-color: #dc3545; color: #fff; border: none; height: 47px">☰</button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto mt-2 mt-lg-0 ml-auto">
                            <li class="nav-item dropdown">
                                <a class="nav-link" data-toggle="dropdown" href="#" style="line-height: 0.8em;">
                                    <!-- <small><span
                                            class="text-uppercase"><?= $this->session->userdata("fullname") ?></span></small><br> -->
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
                <div id="modalOverlay" class="modal-overlay" onclick="closeModal()">
                    <div class="modal-content" onclick="event.stopPropagation()">
                        <!-- Icon tanda seru besar -->
                        <div class="warning-icon">!</div>

                        <div class="modal-title">Konfirmasi</div>

                        <div id="modalMessage" class="modal-message">
                            Apakah Anda yakin ingin melanjutkan?
                        </div>

                        <div class="modal-buttons">
                            <button id="btnYes" class="modal-btn btn-yes" onclick="confirmAction()">Ya</button>
                            <button class="modal-btn btn-no" onclick="closeModal()">Tidak</button>
                        </div>
                    </div>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <h2 class="mt-2"><?= $ujian['nama_ujian'] ?></h2><br>
                            <a href="/bank-soal-ci3-dosen/index.php/bankSoal/<?= $id_mata_kuliah  ?>/<?= $id_kelas ?>" class="btn btn-primary mb-3 btn-sm mt-3"><i class="bi bi-arrow-left"> </i>Kembali ke Daftar Kuis</a><br><br>
                            <!-- <a id="exportExcel" class="btn btn-success" href="#" role="button">Export Nilai ke Excel</a> -->
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th scope="col" style="width: 20%">Tentang Kuis</th>
                                        <th scope="col" style="width: 80%"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Nama Kuis</td>
                                        <td><?= $ujian['nama_ujian'] ?></td>
                                    </tr>
                                    <tr>
                                        <td>Deskripsi Kuis</td>
                                        <td><?= $ujian['deskripsi_ujian'] ?></td>
                                    </tr>
                                    <tr>
                                        <td>Waktu Buka Kuis</td>
                                        <td><?= $ujian['waktu_buka_ujian'] ?></td>
                                    </tr>
                                    <tr>
                                        <td>Waktu Tutup Kuis</td>
                                        <td><?= $ujian['waktu_tutup_ujian'] ?></td>
                                    </tr>
                                    <tr>
                                        <td>Durasi Ujian</td>
                                        <td><?= $ujian['durasi_ujian'] ?> Menit</td>
                                    </tr>
                                    <tr>
                                        <td>Nilai Minimum Kelulusan</td>
                                        <td><?= $ujian['nilai_minimum_kelulusan'] ?> %</td>
                                    </tr>
                                    <tr>
                                        <td>Jumlah Soal</td>
                                        <td><?= $ujian['jumlah_soal'] ?></td>
                                    </tr>
                                    <!-- <tr>
                                        <td>Acak Soal</td>
                                        <td><?= ($ujian['random']) === 0 ? 'Tidak' : 'Ya'; ?></td>
                                    </tr> -->
                                    <?php if ($ujian['ruang_ujian']): ?>
                                        <tr>
                                            <td>Ruang Ujian</td>
                                            <td><?= $ujian['ruang_ujian'] ?></td>
                                        </tr>
                                    <?php endif; ?>
                                    <!-- <tr>
                                        <td>Tunjukkan Nilai</td>
                                        <td><?= ($ujian['tunjukkan_nilai']) === 0 ? 'Tidak' : 'Ya'; ?></td>
                                    </tr> -->
                                    <tr>
                                        <td>Acak Soal</td>
                                        <td><?= ($ujian['random']) === 0 ? 'Tidak' : 'Ya'; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Kode Kuis</td>
                                        <td>
                                            <p id="codeCell">
                                                <?php if ($kode_ujian): ?>
                                                    <?= $kode_ujian[0]; ?>
                                                <?php endif; ?>
                                            </p>
                                            <a id="generateButton" class="btn btn-primary pull-right" href="#"
                                                role="button">Generate
                                                Kode Baru</a>
                                        </td>

                                    </tr>
                                </tbody>
                            </table>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th scope="col" style="width: 75%">Soal</th>
                                        <th scope="col" style="width: 25%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($soal as $k): ?>

                                        <tr class="align-middle">
                                            <td class="align-middle"
                                                style="max-width: 800px;overflow:auto; word-wrap: break-word; white-space: pre-wrap;">
                                                <?= $k['soal'] ?>
                                            </td>
                                            <td class="align-middle">
                                                <a href="/bank-soal-ci3-dosen/index.php/bankSoal/<?= $id_mata_kuliah; ?>/ujian/<?= $ujian['id'] ?>/detail_soal/<?= $k['id'] ?>/<?= $id_kelas; ?>"
                                                    class="btn btn-primary">Detail</a>
                                                <a href="/bank-soal-ci3-dosen/index.php/bankSoal/<?= $id_mata_kuliah; ?>/ujian/<?= $ujian['id'] ?>/ubah_soal/<?= $k['id'] ?>/<?= $id_kelas; ?>"
                                                    class="btn btn-warning">Ubah</a>
                                                <form class="d-inline" id="formHapusSoal"
                                                    action="/bank-soal-ci3-dosen/index.php/bankSoal/<?= $id_mata_kuliah; ?>/ujian/<?= $ujian['id'] ?>/hapus_soal/<?= $k['id'] ?>/<?= $id_kelas ?>">
                                                    <!-- <input type="hidden" name="_method" value="DELETE"> -->
                                                    <button type="button" class="btn btn-danger" onclick="showConfirmModal('Apakah Anda yakin ingin menghapus soal ini?', 'formHapusSoal')">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>

                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <!-- <table class="table">
                                <thead>
                                    <tr>
                                        <th scope="col" style="width: 80%">Bab Untuk Ujian</th>
                                        <?php $count = array_count_values(array_column($soal_model, 'id_bab')); ?>
                                        <?php $countAll = 0; ?>
                                        <th scope="col" style="width: 20%">
                                            <?php foreach ($bab_data as $k): ?>
                                                <?php $countAll = $countAll + $count[$k['id']]; ?>
                                            <?php endforeach; ?>
                                            <?= $countAll; ?>
                                            Soal Tersedia
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($bab_data as $k): ?>
                                        <tr>
                                            <td><?= $k['nama_bab']; ?></td>
                                            <td>
                                                <?= $count[$k['id']]; ?> Soal
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table> -->
                        </div>
                    </div>
                </div>
                <script>
                    let currentFormId = null;

                    function showConfirmModal(message, formId) {
                        const modal = document.getElementById('modalOverlay');
                        const messageDiv = document.getElementById('modalMessage');

                        messageDiv.textContent = message;
                        currentFormId = formId;

                        modal.style.display = 'flex';

                        setTimeout(() => {
                            modal.style.opacity = '1';
                        }, 10);
                    }

                    function closeModal() {
                        const modal = document.getElementById('modalOverlay');
                        modal.style.display = 'none';
                        currentFormId = null;
                    }

                    function confirmAction() {
                        if (currentFormId) {
                            const targetForm = document.getElementById(currentFormId);
                            if (targetForm) {
                                targetForm.submit();
                            } else {
                                alert('Form tidak ditemukan!', 'error');
                            }
                        }
                        closeModal();
                    }

                    document.addEventListener('keydown', function(event) {
                        if (event.key === 'Escape') {
                            closeModal();
                        }
                    });

                    const modal = document.getElementById('modalOverlay');
                    const observer = new MutationObserver(function(mutations) {
                        mutations.forEach(function(mutation) {
                            if (mutation.type === 'attributes' && mutation.attributeName === 'style') {
                                if (modal.style.display === 'flex') {
                                    document.body.style.overflow = 'hidden';
                                } else {
                                    document.body.style.overflow = '';
                                }
                            }
                        });
                    });

                    observer.observe(modal, {
                        attributes: true,
                        attributeFilter: ['style']
                    });
                </script>
                <script>
                    function saveRemainingDuration(idKodeUsers, remainingDuration) {
                        var xhttp = new XMLHttpRequest();
                        xhttp.open('POST', '/bank-soal-ci3-dosen/index.php/bankSoal/save-remaining-duration', true);
                        xhttp.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
                        xhttp.send('idKodeUsers=' + encodeURIComponent(idKodeUsers) + '&remainingDuration=' + encodeURIComponent(remainingDuration));
                    }

                    var generateButton = document.getElementById('generateButton');

                    if (generateButton) {
                        generateButton.addEventListener('click', function() {
                            var randomCode = generateRandomCode();
                            document.getElementById('codeCell').textContent = randomCode;
                            // Send an AJAX request to save the code
                            var xhttp = new XMLHttpRequest();
                            xhttp.onreadystatechange = function() {
                                if (this.readyState == 4 && this.status == 200) {
                                    // Code successfully saved
                                    console.log('Code saved:', randomCode);
                                }
                            };
                            xhttp.open('POST', '/bank-soal-ci3-dosen/index.php/bankSoal/save-code', true);
                            xhttp.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
                            xhttp.send('kode_ujian=' + encodeURIComponent(randomCode) + '&id_ujian=' + encodeURIComponent("<?php echo $ujian['id']; ?>"));
                        });
                    }

                    function generateRandomCode() {
                        var charset = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
                        var code = '';
                        for (var i = 0; i < 8; i++) {
                            var randomIndex = Math.floor(Math.random() * charset.length);
                            code += charset[randomIndex];
                        }
                        return code;
                    }
                </script>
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