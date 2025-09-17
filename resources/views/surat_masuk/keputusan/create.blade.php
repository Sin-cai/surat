<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Melon - Manage Electronic Letter Organization Network</title>
    <link rel="stylesheet" href="../css/navbar.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
            padding-bottom: 5vh;
            font-family: Arial, sans-serif;
        }
        .form-center {
            padding-top: 8vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .form-container {
            width: 100%;
            max-width: 700px;
            padding: 25px;
            background: linear-gradient(145deg, #ffffff, #e0e0e0);
            border-radius: 15px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }
        .form-container h4 {
            text-align: center;
            font-weight: bold;
            color: #386641;
        }
        .form-group label {
            font-weight: 600;
            color: #555555;
        }
        .form-control {
            border-radius: 8px;
            border: 1px solid #ced4da;
        }
        .btn-primary {
            background-color: #4e9b5e;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #386643;
        }
        .kembali {
            background-color: #dc3545;
            border: none;
            color: white;
            border-radius: 8px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }
        .kembali:hover {
            background-color: #b02a37;
            color: white;
        }
        /* Custom file input */
        .custom-file-input {
            position: relative;
            overflow: hidden;
            width: 100%;
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 8px;
            background-color: #ffffff;
            color: #495057;
            cursor: pointer;
        }
        .custom-file-input::before {
            content: "Pilih File";
            display: inline-block;
            padding: 5px 12px;
            background: #386641;
            color: white;
            border-radius: 4px;
            cursor: pointer;
            margin-right: 10px;
        }
        .custom-file-input:hover::before {
            background: #27452e;
        }
        .btn-block {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <!-- Navbar Top (Desktop Links) -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-top">
        <div class="container-fluid">
            <!-- Icon -->
            <a class="navbar-brand" href="index.html">
                <img src="../img/logo putih unuy-wide.png" alt="Icon">
            </a>
            <!-- Links -->
             <div class="link">
                <ul>
                    <li>
                        <a class="nav-link" href="../index.html">
                            Home
                        </a>
                    </li>
                    <li>
                        <a class="nav-link" href="../keluar.html">
                            Surat Keluar
                        </a>
                    </li>
                    <li>
                        <a class="nav-link active" href="../masukv2/">
                            Surat Masuk
                        </a>
                    </li>
                </ul>
             </div>
        </div>
    </nav>
    <div class="container-fluid form-center">
        <div class="form-container">
            <h4>Form Surat Keputusan Dekan</h4>
            <form id="surat-form" action="{{ route('masuk_keputusan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="nomor_surat">Nomor Surat Tahun:</label>
                    <input type="text" class="form-control" id="nomor_surat" name="nomor_surat">
                </div>
                <div class="form-group">
                    <label for="judul">Tema/Judul:</label>
                    <input type="text" class="form-control" id="judul" name="judul" required>
                </div>
                <div class="form-group">
                    <label>Menetapkan:</label>
                    <div id="menetapkan-container">
                        <input type="text" class="form-control menetapkan-input" name="menetapkan[]" placeholder="Masukkan Keputusan" required>
                    </div>
                    <button type="button" class="btn btn-secondary mt-2" onclick="tambahMenetapkan()">Tambah Keputusan</button>
                </div>
                <div class="form-group">
                    <label for="tempat">Di Tetapkan di:</label>
                    <input type="text" class="form-control" id="tempat" name="tempat" required>
                </div>
                <div class="form-group">
                    <label for="tanggal_acara">Hari/Tanggal:</label>
                    <input type="date" class="form-control" id="tanggal_acara" name="tanggal_acara" required>
                </div>
                <div class="form-group">
                    <label for="pengesah">Pengesah:</label>
                    <input type="text" class="form-control" id="pengesah" name="pengesah" required>
                </div>
                <div class="form-group">
                    <label for="jabatan_pengesah">Jabatan Pengesah:</label>
                    <input type="text" class="form-control" id="jabatan_pengesah" name="jabatan_pengesah" required>
                </div>
                <div class="form-group">
                    <label for="NRP">NRP:</label>
                    <input type="number" class="form-control" id="NRP" name="NRP" required>
                </div>
                <div class="form-group">
                    <label for="file_surat">Tambahkan File:</label>
                    <input type="file" class="custom-file-input" id="file_surat" name="file_surat" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Kirim Surat</button>
                <a href="index.html" class="kembali btn btn-block mt-3">Kembali</a>
            </form>
        </div>
    </div>

    <script>
        function tambahMenetapkan() {
            // Buat elemen input baru untuk Menetapkan
            const newInput = document.createElement("input");
            newInput.type = "text";
            newInput.className = "form-control Menetapkan-input mt-2";
            newInput.placeholder = "Masukkan Keputusan";

            // Tambahkan input baru ke dalam container Menetapkan
            document.getElementById("menetapkan-container").appendChild(newInput);
        }
    </script>
</body>
</html>
