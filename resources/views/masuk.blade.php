<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Masuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light backgroundq">
        <div class="container-fluid">
            <a class="navbar-brand" href="/dashboard">
                <img src="img/unu.png"  alt="Logo" height="50" >
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <button class="nav-link btn btn-circle dropdown-toggle" id="navbarDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="iconnavbarq naviconq bi bi-bell"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li>
                                <div class="notif">
                                    <div class="text">
                                        <i class="naviconq bi bi-bell"></i>
                                        <p>anda belum menerima notifikasi</p>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <button class="nav-link btn btn-circle dropdown-toggle" id="navbarDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="img/pp.jpg" alt="">
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li>
                                <a class="dropdown-item" href="#">
                                    <i class="naviconq bi bi-sliders"></i>
                                    &nbsp; Seting
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#">
                                    <i class="naviconq bi bi-person-hearts"></i>
                                    &nbsp; Ganti Akun
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#">
                                    <i class="naviconq bi bi-box-arrow-right"></i>
                                    &nbsp; Log Out
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <h2>Form Pembuatan Surat</h2>
        <form>
            <!-- Tanggal Buat -->
            <div class="form-group">
                <label for="tanggalBuat">Tanggal Buat</label>
                <input type="text" class="form-control" id="tanggalBuat" readonly>
            </div>
            
            <!-- Nomor Surat -->
            <div class="form-group">
                <label for="nomorSurat">Nomor Surat</label>
                <div class="input-group">
                    <input type="text" class="form-control" id="kodeSurat" placeholder="Kode Surat">
                    <input type="text" class="form-control" id="nomorKeluar" placeholder="Nomor Keluar">
                    <input type="text" class="form-control" id="bulanTahun" readonly>
                </div>
            </div>
            
            <!-- Tujuan Surat -->
            <div class="form-group">
                <label for="tujuanSurat">Tujuan Surat</label>
                <input type="text" class="form-control" id="tujuanSurat" placeholder="Nama Tujuan Surat">
            </div>
            
            <!-- Form Acara -->
            <h3>Form Acara</h3>
            
            <div class="form-group">
                <label for="acara">Acara</label>
                <input type="text" class="form-control" id="acara" placeholder="Nama Acara">
            </div>
            
            <div class="form-group">
                <label for="hariTanggalAcara">Hari Tanggal Acara (Opsional)</label>
                <input type="date" class="form-control" id="hariTanggalAcara">
            </div>
            
            <div class="form-group">
                <label for="waktuAcara">Waktu Acara</label>
                <input type="time" class="form-control" id="waktuAcara">
            </div>
            
            <div class="form-group">
                <label for="tempatAcara">Tempat Acara</label>
                <input type="text" class="form-control" id="tempatAcara" placeholder="Tempat Acara">
            </div>
            
            <!-- Upload File -->
            <div class="form-group">
                <label for="uploadFile">Unggah File</label>
                <input type="file" class="form-control" id="uploadFile">
            </div>
            
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/masuk.js"></script>
</body>
</html>
