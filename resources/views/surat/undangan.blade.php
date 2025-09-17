<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form to PDF</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Invitation Preview with form fields inside -->
            <div class="col-md-8 offset-md-2 p-4" id="invitation-preview">
                <center>
                    <img src="../../img/Logo UNUYO.png" width="80" alt="">
                </center>
                <h5 class="text-center">"undangan" UNIVERSITAS NAHDLATUL ULAMA YOGYAKARTA</h5>

                <div class="form-group text-center">
                    <label for="fakultas">Fakultas:</label>
                    <select class="form-control d-inline-block" style="width:auto;" id="fakultas" onchange="updateInvitation()">
                        <option>FAKULTAS TEKNOLOGI INFORMASI</option>
                        <option>FAKULTAS EKONOMI</option>
                        <option>FAKULTAS ILMU PENDIDIKAN</option>
                        <option>FAKULTAS INDUSTRI HALAL</option>
                        <option>FAKULTAS DIRASAH ISLAMIYAH</option>
                    </select>
                </div>

                <p>No. : 008/UNU.FTI/IUND/V/2024
                <br>Hal: 
                <input type="text" class="form-control d-inline-block" id="hal" style="width:auto;" oninput="updateInvitation()">
                <br>Lampiran: 
                <input type="text" class="form-control d-inline-block" id="lampiran" style="width:auto;" oninput="updateInvitation()"></p>

                <p>Yth.<br>
                    <input type="text" class="form-control d-inline-block" id="yth" oninput="updateInvitation()" placeholder="Nama yang dituju">
                </p>

                <p>Assalamu'alaikum Wr. Wb.<br><br>
                    Teriring rasa syukur kehadirat Allah SWT serta sholawat dan salam kepada Nabi Besar Sayyidina Muhammad SAW.<br><br>
                    Sehubungan dengan adanya Rapat Rutin Fakultas Teknologi Informasi, maka kami mengundang Bapak/Ibu/Mahasiswa/i pada:</p>

                <p>Hari/Tanggal: 
                    <input type="date" class="form-control d-inline-block" id="tanggal" style="width:auto;" onchange="updateInvitation()">
                <br>
                Pukul: 
                    <input type="time" class="form-control d-inline-block" id="pukul-awal" style="width:auto;" onchange="updateInvitation()">
                    s/d 
                    <input type="time" class="form-control d-inline-block" id="pukul-akhir" style="width:auto;" onchange="updateInvitation()">
                </p>

                <p>Agenda: 
                    <textarea class="form-control d-inline-block" id="agenda" rows="3" style="width:auto;" oninput="updateInvitation()"></textarea>
                <br>
                Tempat: 
                    <input type="text" class="form-control d-inline-block" id="tempat" style="width:auto;" oninput="updateInvitation()">
                </p>

                <p>Demikian undangan ini kami sampaikan, atas perhatian dan kerjasamanya kami ucapkan
                terimakasih.<br>Wassalamu'alaikum Wr. Wb.</p>

                <p class="text-right">Yogyakarta, <span id="current-date"></span><br>
                    Dekan Fakultas Teknologi Informasi<br><br><br>
                    Dr. Eng. Mochamad Syamsiro</p>

                <button type="button" class="btn btn-primary mt-4" onclick="downloadPDF()">Download PDF</button>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    <script src="download.js"></script>
    <script src="surat.js"></script>
</body>
</html>
