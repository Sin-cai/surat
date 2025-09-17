<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Identitas Pegawai</title>
    <link rel="stylesheet" href="{{ asset('css/identitas.css') }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
</head>
<body>

    <div class="form-container">
        <h2>Pilih Identitas Pegawai</h2>

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('pegawai.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="satuan-kerja">Satuan Kerja</label>
                <select id="satuan-kerja" name="satuan_kerja" required>
                    <option value="">--Pilih Satuan Kerja--</option>
                    @foreach($Satuan_Kerjas as $satuan)
                        <option value="{{ $satuan->id }}">{{ $satuan->name }}</option>
                    @endforeach
                </select>
                @error('satuan_kerja')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="sub-satuan-kerja">Sub Satuan Kerja</label>
                <select id="sub-satuan-kerja" name="sub_satuan_kerja" required disabled>
                    <option value="">--Pilih Sub Satuan Kerja--</option>
                </select>
                @error('sub_satuan_kerja')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="unit-kerja">Unit Kerja</label>
                <select id="unit-kerja" name="unit_kerja" required disabled>
                    <option value="">--Pilih Unit Kerja--</option>
                </select>
                @error('unit_kerja')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <!-- Submit button now visible on load -->
            <button type="submit">Submit</button>
        </form>
    </div>

    <script>
        $(document).ready(function() {
            $('#satuan-kerja').on('change', function() {
                var satuanKerjaId = $(this).val();
                $('#sub-satuan-kerja').prop('disabled', false);

                $.ajax({
                    url: '/get-sub-satuan-kerja/' + satuanKerjaId,
                    type: 'GET',
                    success: function(response) {
                        $('#sub-satuan-kerja').empty().append('<option value="">--Pilih Sub Satuan Kerja--</option>');
                        $.each(response, function(key, subSatuanKerja) {
                            $('#sub-satuan-kerja').append('<option value="' + subSatuanKerja.id + '">' + subSatuanKerja.name + '</option>');
                        });
                    }
                });
            });

            $('#sub-satuan-kerja').on('change', function() {
                var subSatuanKerja = $(this).val();
                $('#unit-kerja').prop('disabled', false);

                $.ajax({
                    url: '/get-data-by-sub-satuan-kerja/' + subSatuanKerja,
                    type: 'GET',
                    success: function(response) {
                        $('#unit-kerja').empty().append('<option value="">--Pilih Unit Kerja--</option>');
                        $.each(response, function(key, unitKerja) {
                            $('#unit-kerja').append('<option value="' + unitKerja.id + '">' + unitKerja.prodi + '</option>');
                        });
                    }
                });
            });
        });
    </script>
</body>
</html>
