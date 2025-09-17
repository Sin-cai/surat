<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

    <title>MELON - Managed Electronic Letter Organization Netrowk</title>
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/option-homepage.css">
    <link rel="shortcut icon" href="../../img/Logo UNUYO.png">
</head>

<body>

    <!-- Navbar Top (Desktop Links) -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-top">
        <div class="container-fluid">
            <!-- Icon -->
            <a class="navbar-brand" href="#"
                <img src="img/logo putih unuy-wide.png" alt="Icon">
            </a>
            <!-- Links -->
             <div class="link">
                <ul>
                    <li>
                        <a class="nav-link active" href="dashboard">
                            Home
                        </a>
                    </li>
                    <li>
                        <a class="nav-link" href="pilih">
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
                    <a class="nav-link active" href="#"> 
                        <i class="bi bi-house-fill"></i><br>
                        Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="pilih">
                        <i class="bi bi-file-earmark-arrow-up"></i><br>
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
    <!-- Your other content goes here -->

    <center>
        <div class="melon">
            <img src="img/melon.svg" alt="">
        </div>
    </center>
    

    <center>
        <div class="responsive-div">
            <a href="pilih">
                <div class="left">
                    <i class="bi bi-file-earmark-arrow-up"></i><br>
                    <p>
                        Surat Keluar <br>
                        <span class="sub">buat surat untuk fakultas</span>
                    </p>
                </div>
            </a>
            <a href="milih">
                <div class="right">
                    <i class="bi bi-file-earmark-arrow-down"></i> <br>
                    <p>
                        Surat Masuk <br>
                        <span class="sub">kelola surat yang masuk</span>
                    </p>
                </div>
            </a>
        </div>
    </center>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
