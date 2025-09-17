<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

    <link rel="shortcut icon" href="img/Logo UNUYO.png">
    <title>MELON - Managed Electronic Letter Organization Netrowk</title>

    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/option-keluar.css">
</head>

<body>

    <!-- Navbar Top (Desktop Links) -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-top">
        <div class="container-fluid">
            <!-- Icon -->
            <a class="navbar-brand" href="index.html">
                <img src="img/logo putih unuy-wide.png" alt="Icon">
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
                    <a class="nav-link" href="index.html"> 
                        <i class="bi bi-house"></i><br>
                        Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="keluar.html">
                        <i class="bi bi-file-earmark-arrow-up-fill"></i><br>
                        Surat Keluar
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="masuk.html">
                        <i class="bi bi-file-earmark-arrow-down"></i> <br>
                        Surat Masuk
                    </a>
                </li>
            </ul>
        </div>
    </nav>
    <!-- Your other content goes here -->



    <center>

        <h1>Silahkan Pilih Jenis Surat</h1>
        
        <div class="responsive-div">
            <a href="surat">
                <div class="left">
                    <i class="bi bi-file-text"></i> <br>
                    <p>
                        Surat Undangan <br>
                        <span class="sub">buat surat untuk fakultas</span>
                    </p>
                </div>
            </a>

            <a href="tugas">
                <div class="right">
                    <i class="bi bi-file-text"></i> <br>
                    <p>
                        Surat Tugas <br>
                        <span class="sub">kelola surat yang masuk</span>
                    </p>
                </div>
            </a>
        </div>


        <div class="responsive-div bwh">
            <a href="keluar.html">
                <div class="left">
                    <i class="bi bi-file-text"></i> <br>
                    <p>
                        Surat Keputusan Dekan <br>
                        <span class="sub">buat surat untuk fakultas</span>
                    </p>
                </div>
            </a>

            <a href="masuk.html">
                <div class="right">
                    <i class="bi bi-file-text"></i> <br>
                    <p>
                        Surat Pemberitahuan UAS <br>
                        <span class="sub">kelola surat yang masuk</span>
                    </p>
                </div>
            </a>
        </div>
    </center>
    
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>