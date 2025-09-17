<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.8.1/font/bootstrap-icons.min.css" rel="stylesheet">

    <title>MELON - Managed Electronic Letter Organization Network</title>

    <link rel="shortcut icon" href="../../img/Logo UNUYO.png">
    <title>MELON - Managed Electronic Letter Organization Netrowk</title>

    <link rel="stylesheet" href="../../css/navbar.css">
    <link rel="stylesheet" href="../../css/option-keluar.css">
    <link rel="stylesheet" href="../../css/opsi-keluar.css">
</head>

<body>

    <!-- Navbar Top (Desktop Links) -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-top">
        <div class="container-fluid">
            <!-- Icon -->
            <a class="navbar-brand" href="dashboard">
                <img src="../../img/logo putih unuy-wide.png" alt="Icon">
            </a>
            <!-- Links -->
             <div class="link">
                <ul>
                    <li>
                        <a class="nav-link" href="dashboard">
                            Home
                        </a>
                    </li>
                    <li>
                        <a class="nav-link active" href="pilih">
                            Surat Keluar
                        </a>
                    </li>
                    <li>
                        <a class="nav-link" href="milih">
                            Surat Masuk
                        </a>
                    </li>
                </ul>
             </div>
        </div>
    </nav>

    <!-- Navbar Bottom (Mobile Links) -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-bottom d-lg-none">
        <div class="container-fluid">
            <ul class="navbar-nav w-100 d-flex justify-content-center">
                <li class="nav-item">
                    <a class="nav-link" href="dashboard">
                        <i class="bi bi-house"></i><br>
                        Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="pilih">
                        <i class="bi bi-file-earmark-arrow-up-fill"></i><br>
                        Surat Keluar
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="milih">
                        <i class="bi bi-file-earmark-arrow-down"></i> <br>
                        Surat Masuk
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- History Section -->
    <div class="history-section">
        <h4>History:</h4>
        <a href="{{ route('tugas.create',['jenis_surat_id' => 2])}}">
            <button  class="add-btn"><i class="bi bi-plus-lg"></i></button>
        </a> 
    </div>

    <!-- Card Section -->
    <center>
        <div class="row">
            @foreach ($tugas as $surat)

            <div class="col-md-3">
                <div class="card-container">
                    <div class="card-flip">
                        <!-- Front side of the card -->
                        <div class="card-front shadow-sm p-3 mb-5 bg-white rounded text-center">
                            <h5>{{ $surat->hal }}</h5>
                            <p>Tanggal : {{ $surat->tanggal }}</p>
                            <p>Waktu : {{ $surat->pukul_awal }} s/d {{ $surat->pukul_akhir }}</p>
                            <p>Tempat : {{ $surat->tempat }}</p>
                            <p>Agenda : {{ $surat->agenda }}</p>
                            <p><strong>Pengesah :</strong> {{ $surat->pengesah }}</p>
                        </div>
                        <!-- Back side of the card -->
                        <div class="card-back shadow-sm p-3 mb-5 bg-white rounded">
                            <a href="{{ route('surat.edit', $surat->id) }}" class="text-primary"><i class="bi bi-pencil-square text-primary"></i></a>
                            <form action="{{ route('surat.destroy', $surat->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn text-danger"><i class="bi bi-trash-fill text-danger"></i></button>
                            </form>
                            <a href="{{ route('surat.pdf', $surat->id) }}" class="btn btn-primary">Download PDF</a>
                        </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div> 
        </div>
        </center>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>