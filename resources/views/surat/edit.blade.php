<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form to PDF</title>
    <link rel="stylesheet" href="css/undangan v2.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar Form -->
            <div class="col-md-4 p-4 bg-light">
                <h4>Form Undangan Rapat</h4>
                <form action="{{ route('surat.update', $surat->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="fakultas">Fakultas:</label>
                        <select class="form-control" name="fakultas" id="fakultas">
                            <option>FAKULTAS TEKNOLOGI INFORMASI</option>
                            <option>FAKULTAS EKONOMI</option>
                            <option>FAKULTAS ILMU PENDIDIKAN</option>
                            <option>FAKULTAS INDUSTRI HALAL</option>
                            <option>FAKULTAS DIRASAH ISLAMIYAH</option>
                        </select>
                    </div>

                    <!-- Form untuk Hal dan Lampiran -->

                    <div class="form-group">
                        <label for="hal">nomor surat:</label>
                        <input type="text" value="{{ $surat->nomor_surat}}" class="form-control" name="nomor_surat" id="nomor_surat">
                    </div>

                    <div class="form-group">
                        <label for="hal">Hal:</label>
                        <input type="text" class="form-control" value="{{ $surat->hal }}" name="hal" id="hal">
                    </div>
                    <div class="form-group">
                        <label for="lampiran">Lampiran:</label>
                        <input type="text" class="form-control" value="{{ $surat->lampiran }}" name="lampiran" id="lampiran">
                    </div>

                    <div class="form-group">
                        <label for="yth">Yth:</label>
                        <input type="text" class="form-control" value="{{ $surat->yth }}" name="yth" id="yth">
                    </div>
                    <button type="button" class="btn btn-secondary" onclick="addYthField()">Tambah Yth</button>
                    
                    <div class="form-group">
                        <label for="tanggal">Hari/Tanggal:</label>
                        <input type="date" class="form-control" value="{{ $surat->tanggal }}" name="tanggal" id="tanggal">
                    </div>
                    <div class="form-group">
                        <label for="pukul">Pukul:</label>
                        <div class="input-group">
                            <input type="time" class="form-control" value="{{ $surat->pukul_awal }}" name="pukul_awal" id="pukul-awal">
                            <div class="input-group-append">
                                <span class="input-group-text">s/d</span>
                            </div>
                            <input type="time" class="form-control" value="{{ $surat->pukul_akhir }}" name="pukul_akhir" id="pukul-akhir">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="agenda">Agenda:</label>
                        <textarea class="form-control" name="agenda" id="agenda" rows="3">{{ $surat->agenda }}</textarea>
                    </div>
                    <div class="form-group">
                        <label for="tempat">Tempat:</label>
                        <input type="text" class="form-control" value="{{ $surat->tempat }}" name="tempat" id="tempat">
                    </div>

                    <!-- HTML for Instansi Pengesah Form -->
                    <div class="form-group">
                        <label for="instansi_pengesah">Instansi Pengesah:</label>
                        <input type="text" class="form-control" value="{{ $surat->instansi_pengesah }}" name="instansi_pengesah" id="instansi-pengesah">
                    </div>

                    

                    <!-- Form input pengesah -->
                    <div class="form-group">
                        <label for="pengesah">Pengesah:</label>
                        <input type="text" class="form-control" value="{{ $surat->pengesah }}" name="pengesah" id="pengesah">
                    </div>

                    <!-- Input NRP yang hanya muncul jika pengesah tidak ada di daftar -->
                    <div class="form-group" id="nrp-input" style="display: none;">
                        <label for="nrp">NRP:</label>
                        <input type="text" class="form-control" id="nrp" oninput="updateCustomPengesah()">
                    </div>


                    <button type="button" class="btn btn-primary" id="updatePreview">Update Preview</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-secondary" onclick="goBack()">Kembali</button>
                </form>
            </div>

            <!-- Invitation Preview -->
            <div class="col-md-8 p-4">
                <div id="invitation-preview">
                    <center>
                        <img src="../../img/Logo UNUYO.png" width="80" alt="">
                    </center>
                    <h5 class="text-center">
                        UNIVERSITAS NAHDLATUL ULAMA YOGYAKARTA
                    </h5>

                    <p>Fakultas: <span id="previewFakultas"></span></p>
                    <p>
                        No. : 008/UNU.FTI/IUND/V/2024
                        <p>Hal: <span id="previewHal"></span></p>
                        <p>Lampiran:<span id="previewLampiran"></span></p>
                    </p>
                    <p>Yth: <span id="previewYth"></span></p>
                    <p>Assalamu'alaikum Wr. Wb.<br><br>
                        Teriring rasa syukur kehadirat Allah SWT serta sholawat dan salam kepada Nabi Besar Sayyidina Muhammad SAW.<br><br>
                        Sehubungan dengan adanya Rapat Rutin Fakultas Teknologi Informasi, maka kami mengundang Bapak/Ibu/Mahasiswa/i pada:</p>
                    
                    <p>Tanggal:<span id="previewTanggal"></span></p>
                    <p>Pukul: <span id="previewPukul"></span></p>
                    <p>Agenda: <span id="previewAgenda"></span></p>
                    <p>empat:<span id="previewTempat"></span></p>
                    
                    <p class="text-right">
                        Yogyakarta, <span id="current-date">
                            <p>Instansi Pengesah:<span id="previewInstansi"></span></p>
                        
                        <br><br><br><br>

                        <p>Pengesah: <span id="previewPengesah"></span></p>
                        <p id="preview-pengesah"></p>
                    </p>
                    
                </div>
                <button type="button" class="btn btn-success mt-4" onclick="downloadPDF()">Download PDF</button>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    <script src="download.js"></script>
    <script src="surat.js"></script>

    <script>
        document.getElementById('updatePreview').addEventListener('click', function() {
            // Ambil nilai dari form
            var fakultas = document.getElementById('fakultas').value;
            var hal = document.getElementById('hal').value;
            var lampiran = document.getElementById('lampiran').value;
            var yth = document.getElementById('yth').value;
            var tanggal = document.getElementById('tanggal').value;
            var pukul_awal = document.getElementById('pukul-awal').value;
            var pukul_akhir = document.getElementById('pukul-akhir').value;
            var agenda = document.getElementById('agenda').value;
            var tempat = document.getElementById('tempat').value;
            var instansi_pengesah = document.getElementById('instansi-pengesah').value;
            var pengesah = document.getElementById('pengesah').value;
    
            // Update preview di bagian kanan
            document.getElementById('previewFakultas').innerText = fakultas;
            document.getElementById('previewHal').innerText = hal;
            document.getElementById('previewLampiran').innerText = lampiran;
            document.getElementById('previewYth').innerText = yth;
            document.getElementById('previewTanggal').innerText = tanggal;
            document.getElementById('previewPukul').innerText = pukul_awal + ' - ' + pukul_akhir;
            document.getElementById('previewAgenda').innerText = agenda;
            document.getElementById('previewTempat').innerText = tempat;
            document.getElementById('previewInstansi').innerText = instansi_pengesah;
            document.getElementById('previewPengesah').innerText = pengesah;
        });
    </script>

<script>
    // JavaScript function to go back to the previous page
    function goBack() {
        window.history.back();
    }
</script>
    
</body>
</html>