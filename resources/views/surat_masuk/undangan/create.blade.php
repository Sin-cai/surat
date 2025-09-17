<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form to PDF</title>
    <link rel="stylesheet" href="{{ asset('css/undangan.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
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
        .form-container h3 {
            text-align: center;
            font-weight: bold;
            color: #386641;
        }
        .form-label {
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
        .btn-secondary {
            background-color: #dc3545;
            border: none;
            color: white;
            border-radius: 8px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }
        .btn-secondary:hover {
            background-color: #b02a37;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container form-center">
        <div class="form-container">
            <h3>Surat Undangan</h3>
            <form action="{{ route('masuk_undangan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="nomorSuratUndangan" class="form-label">Nomor Surat:</label>
                    <input type="number" id="nomorSuratUndangan" name="nomor_surat" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="jenisUndangan" class="form-label">Jenis Undangan:</label>
                    <input type="text" id="jenisUndangan" name="jenis_undangan" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="lampiranUndangan" class="form-label">Lampiran:</label>
                    <input type="text" id="lampiranUndangan" name="lampiran" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="ditujukanUndangan" class="form-label">Ditujukan Untuk:</label>
                    <input type="text" id="ditujukanUndangan" name="ditujukan_untuk" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="tanggalAcara" class="form-label">Hari/Tanggal Acara:</label>
                    <input type="date" id="tanggalAcara" name="tanggal_acara" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="waktuAcara" class="form-label">Waktu Acara:</label>
                    <input type="time" id="waktuAcara" name="waktu_acara" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="agendaAcara" class="form-label">Agenda:</label>
                    <input type="text" id="agendaAcara" name="agenda" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="tempatAcara" class="form-label">Tempat:</label>
                    <input type="text" id="tempatAcara" name="tempat" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="pengesahUndangan" class="form-label">Pengesah:</label>
                    <input type="text" id="pengesahUndangan" name="pengesah" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="fileUndangan" class="form-label">Upload File Surat:</label>
                    <input type="file" name="file_surat" id="fileUndangan" class="form-control">
                </div>
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary" onclick="goBack()">Kembali</button>
                    <button type="submit" class="btn btn-primary">Submit Surat</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function goBack() {
            window.history.back();
        }
    </script>
</body>
</html>
