<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Unggah Surat</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .container {
            margin-top: 50px;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">

</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light backgroundq">
        <div class="container-fluid">
            <a class="navbar-brand" href="/dashboard">
                <img src="img/unu.png" alt="Logo" height="50">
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
        <h2>Form Unggah Surat</h2>
        <form>
            <!-- Jenis Surat -->
            <div class="form-group">
                <label for="jenisSurat">Jenis Surat</label>
                <select class="form-control" id="jenisSurat">
                    <option value="undangan">Undangan</option>
                    <option value="magang">Magang</option>
                    <option value="lainnya">Lainnya</option>
                </select>
            </div>
            
            <!-- Nomor Surat Datang -->
            <div class="form-group">
                <label for="nomorSuratDatang">Nomor Surat Datang</label>
                <input type="text" class="form-control" id="nomorSuratDatang" readonly>
            </div>
            
            <!-- Ditujukan Ke -->
            <div class="form-group">
                <label for="ditujukanKe">Ditujukan Ke</label>
                <input type="text" class="form-control" id="ditujukanKe" placeholder="Nama Tujuan">
            </div>
            
            <!-- Isi Surat -->
            <h3>Isi Surat</h3>
            
            <div class="form-group"> 
                <label for="acara">Acara</label>
                <input type="text" class="form-control" id="acara" placeholder="Nama Acara">
            </div>
            
            <div class="form-group">
                <label for="hariTanggal">Hari/Tanggal</label>
                <input type="date" class="form-control" id="hariTanggal">
            </div>
            
            <div class="form-group">
                <label for="waktuAcara">Waktu Acara (Opsional)</label>
                <input type="time" class="form-control" id="waktuAcara">
            </div>
            
            <div class="form-group">
                <label for="tempat">Tempat</label>
                <input type="text" class="form-control" id="tempat" placeholder="Tempat Acara">
            </div>
            
            <!-- Unggah Dokumen -->
            <div class="form-group">
                <label for="unggahDokumen">Unggah Dokumen</label>
                <input type="file" class="form-control-file" id="unggahDokumen">
            </div>
            
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>
</html>
