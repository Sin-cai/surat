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
            <h4>Form Pemberitahuan Ujian</h4>
            <form>
                <div class="form-group">
                    <label for="Semester">Semester:</label>
                    <select class="form-control" id="Semester" required>
                        <option value="">Pilih Semester</option>
                        <option>Ganjil</option>
                        <option>Genap</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="tahun-awal" class="mt-3">Tahun:</label>
                    <div class="d-flex align-items-center mt-2">
                        <input list="tahun-list" class="form-control me-2" id="tahun-awal" placeholder="Pilih Tahun">
                        <span>/</span>
                        <input list="tahun-list" class="form-control ms-2" id="tahun-akhir" placeholder="Pilih Tahun">
                    </div>
                    <datalist id="tahun-list">
                        <option value="2022"></option>
                        <option value="2023"></option>
                        <option value="2024"></option>
                        <option value="2025"></option>
                        <option value="2026"></option>
                        <option value="2027"></option>
                        <option value="2028"></option>
                        <option value="2029"></option>
                        <option value="2030"></option>
                        <option value="2031"></option>
                        <option value="2032"></option>
                        <option value="2033"></option>
                        <option value="2034"></option>
                        <option value="2035"></option>
                        <!-- Add more years as needed -->
                    </datalist>
                </div>
                <div class="form-group mt-3">
                    <label for="tanggal-awal">Minggu Tenng (opsionla):</label>
                    <div class="d-flex align-items-center">
                        <input type="date" class="form-control me-2" id="tanggal-awal">
                        <span>-</span>
                        <input type="date" class="form-control ms-2" id="tanggal-akhir">
                    </div>
                </div>
                <div class="form-group mt-3">
                    <label for="tanggal-awal">Pelaksanaan:</label>
                    <div class="d-flex align-items-center">
                        <input type="date" class="form-control me-2" id="tanggal-awal">
                        <span>-</span>
                        <input type="date" class="form-control ms-2" id="tanggal-akhir">
                    </div>
                </div>
                <div class="form-group">
                    <label for="tanggal-pengumpulan" class="mt-3">Pengumpulan Soal Ujian:</label>
                    <div class="d-flex align-items-center mt-2">
                        <input type="date" class="form-control me-2" id="tanggal-pengumpulan">
                        <span class="me-2">pukul</span>
                        <input type="time" class="form-control" id="waktu-pengumpulan">
                    </div>
                </div>
                <div class="form-group">
                    <label for="batas-pengumpulan" class="mt-3">Batas Pengumpulan Soal Ujian:</label>
                    <div class="d-flex align-items-center mt-2">
                        <input type="date" class="form-control me-2" id="batas-pengumpulan">
                    </div>
                </div>
                <div class="form-group">
                    <label for="tanggal-disahkan" class="mt-3">Tanggal diSahkan:</label>
                    <div class="d-flex align-items-center mt-2">
                        <input type="date" class="form-control me-2" id="tanggal-disahkan">
                    </div>
                </div>
                <div class="form-group">
                    <label for="pengesah">Pengesah:</label>
                    <input type="text" class="form-control" id="pengesah" required>
                </div>
                <div class="form-group" id="nrp-input" style="display: none;">
                    <label for="nrp">NRP:</label>
                    <input type="text" class="form-control" id="nrp">
                </div>
                <div class="form-group">
                    <label for="file-upload">Tambahkan File:</label>
                    <input type="file" class="custom-file-input" id="file-upload" required>
                </div>
                <a href="#">
                    <button type="button" class="btn btn-primary btn-block">Kirim Surat</button>
                </a>
                <a href="index.html">
                    <button type="button" class="kembali btn btn-block mt-3">Kembali</button>
                </a>
            </form>
        </div>
    </div>
</body>
</html>
