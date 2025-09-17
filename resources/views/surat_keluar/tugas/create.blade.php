<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Tugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="shortcut icon" href="../../img/Logo UNUYO.png">
</head>

<body>

    <!-- Navbar Top (Desktop Links) -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-top">
        <div class="container-fluid">
            <!-- Icon -->
            <a class="navbar-brand" href="../../index.html">
                <img src="../../img/logo putih unuy-wide.png" alt="Icon">
            </a>
            <!-- Links -->
            <div class="link">
                <ul>
                    <li>
                        <a class="nav-link" href="../../index.html">
                            Home
                        </a>
                    </li>
                    <li>
                        <a class="nav-link active" href="../../keluar.html">
                            Surat Keluar
                        </a>
                    </li>
                    <li>
                        <a class="nav-link" href="../../masuk.html">
                            Surat Masuk
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <form action="{{ route('tugas.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
    
        <div class="container">
            <center>
                <header>
                    <center>
                        <img src="../../img/lppm-header.png" width="90%">
                    </center>
                </header>
    
                <div class="judul">
                    <h3><u>SURAT TUGAS</u></h3>
                    <p>Nomor: <input type="text" name="nomor_surat" placeholder="Nomor Surat"></p>
                </div>
    
                <p class="deskripsi-template">
                    Berdasarkan Surat Nomor <input type="text" name="surat_nomor" placeholder=""> tentang Pengumuman Penerima
                    Pendanaan Program Penelitian dan Pengabdian kepada Masyarakat Tahun Anggaran <input class="tahun" type="text" name="tahun">
                    ...
                </p>
    
                <div class="form">
                    <div class="form-surat">
                        <p>Tema/Judul : </p>
                        <textarea name="judul" rows="1" placeholder="Masukkan judul acara..."></textarea>
                    </div>
                    <div class="form-surat">
                        <p>Ketua Peneliti : </p>
                        <textarea name="ketua_peneliti" rows="1" placeholder="Masukkan ketua peneliti..."></textarea>
                    </div>
                    <div class="form-surat">
                        <p>Tempat : </p>
                        <textarea name="tempat" rows="1" placeholder="Masukkan tempat acara..."></textarea>
                    </div>
                    <div class="form-surat">
                        <p>Hari/Tanggal : </p>
                        <div class="date">
                            <input type="date" name="tgl_awal" placeholder="Pilih tanggal awal">
                            <span>s.d</span>
                            <input type="date" name="tgl_akhir" placeholder="Pilih tanggal akhir">
                        </div>
                    </div>
                </div>
    
                <div class="pengesah">
                    <textarea name="pengesah" placeholder="masukan nama pengesah"></textarea>
                    <textarea class="jabatan" name="jabatan" placeholder="masukan jabatan"></textarea>
                    <p>Universitas Nahdlatul Ulama Yogyakarta</p>
                </div>
    
                <!-- Submit button -->
                <div class="downlaod">
                    <center>
                        <button type="submit">Simpan Data</button>
                    </center>
                </div>
            </center>
        </div>
    </form>
    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="tugas.js"></script>
    <script src="tembusan.js"></script>
    <script src="tanggal-terkini.js"></script>
</body>

</html>