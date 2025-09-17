<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Undangan PDF</title>
    <link rel="stylesheet" href="css/pdf.css">
</head>
<body>
    <div class="content">
        <div class="col-md-8 p-4">
            <div id="invitation-preview">
                <center>
                    <img src="img/Logo UNUYO.jpg" width="80" alt="">
                    <h5 class="text-center">
                        UNIVERSITAS NAHDLATUL ULAMA YOGYAKARTA
                    </h5>
                    <p class="fakultas"> {{ $surat->fakultas }}</p>
                </center>

                <div class="keterangan">
                    <p class="no" >No. : {{ $surat->nomor_surat }} </p>
                    <p class="hal">Hal: {{ $surat->hal }}</p>
                    <p class="lampiran">Lampiran: {{ $surat->lampiran }}</p>
                </div>

                <div class="isi">
                    <p class="yth">Yth: {{ $surat->yth }}</p>
                    <p class="template">Assalamu'alaikum Wr. Wb.<br><br>
                        Teriring rasa syukur kehadirat Allah SWT serta sholawat dan salam kepada Nabi Besar Sayyidina Muhammad SAW.<br>
                        Sehubungan dengan adanya {{ $surat->agenda }}, maka kami mengundang Bapak/Ibu/Mahasiswa/i pada:</p>

                    <div class="form">
                        <p class="tanggal">Tanggal &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; : {{ $surat->tanggal }}</p>
                        <p class="pukul">Pukul &nbsp; &nbsp; &nbsp; &nbsp;  &nbsp; &nbsp; &nbsp; &nbsp; : {{ $surat->pukul_awal }} s/d {{ $surat->pukul_akhir }}</p>
                        <p class="agenda">Agenda &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;: {{ $surat->agenda }}</p>
                        <p class="tempat">Tempat &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  &nbsp;: {{ $surat->tempat }}</p>
                    </div>

                    <div class="penutup">
                    `<p>
                        Demikian undangan ini kami sampaikan, atas perhatian dan kerjasamanya kami ucapkan terimakasih.
                        Wassalamu'alaikum Wr. Wb.
                        </p>
                    </div>
                </div>

                <div class="pengesah">
                        <p class="text-right">
                            Yogyakarta, {{ $surat->hari_buat }}, {{ \Carbon\Carbon::parse($surat->tanggal_buat)->translatedFormat('d F Y') }} <span id="current-date">
                                <p> {{ $surat->instansi_pengesah }}</p>

                                @if($surat->signature)
                                <img src="{{ public_path('storage/' . $surat->signature) }}" style="width: 150px; margin-top: 20px;" alt="Signature">
                                @endif
                            <br><br><br><br>

                        <p>{{ $surat->pengesah }}</p>
                    </p>
                </div>

                <div class="footer">
                    <p>
                        Jl. SIliwangi, Ringroad Barat, Dowangan, Banyuraden Gamping, Sleman, Daerah Istimewa Yogyakarta, Indonesia
                    <br>
                        Telp.(0274) 414 708, 419 769 e-mail : info@unu-jogja.ac.id, Website : unu-jogja.ac.id
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>