<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Jabatan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        form {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 300px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        select, button {
            width: 100%;
            padding: 8px;
            margin-bottom: 12px;
            border-radius: 4px;
            border: 1px solid #ddd;
            font-size: 16px;
        }

        button {
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }

        .hidden {
            display: none;
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <form action="{{ route('select.role.submit') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="satuan_kerja">Satuan Kerja:</label>
                <select id="satuan_kerja" name="satuan_kerja" class="form-control">
                    @foreach ($satuanKerja as $sk)
                        <option value="{{ $sk->name }}">{{ $sk->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="sub_satuan_kerja">Sub Satuan Kerja:</label>
                <select id="sub_satuan_kerja" name="sub_satuan_kerja" class="form-control">
                    @foreach ($subsatuankerja as $ssk)
                        <option value="{{ $ssk->name }}">{{ $ssk->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="unit_kerja_f_t_i">Unit Kerja FTI:</label>
                <select id="unit_kerja_f_t_i" name="unit_kerja_f_t_i" class="form-control">
                    @foreach ($fti as $ukfti)
                        <option value="{{ $ukfti->name }}">{{ $ukfti->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="unit_kerja_f_e_b">Unit Kerja FTI:</label>
                <select id="unit_kerja_f_e_b" name="unit_kerja_f_e_b" class="form-control">
                    @foreach ($feb as $ukfe)
                        <option value="{{ $ukfe->name }}">{{ $ukfe->name }}</option>
                    @endforeach
                </select>
            </div>

            <div id="lanjutkan-button" class="hidden">
                <button type="submit">Lanjutkan</button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('satuan_kerja').addEventListener('change', function() {
            const subSatuan = document.getElementById('sub_satuan');
            const lanjutkanButton = document.getElementById('lanjutkan-button');
            subSatuan.classList.add('hidden');
            lanjutkanButton.classList.add('hidden');

            if (this.value === 'fakultas') {
                subSatuan.classList.remove('hidden');
                subSatuan.classList.add('fade-in');
            }
        });

        document.getElementById('sub_satuan_kerja').addEventListener('change', function() {
            const ftiOptions = document.getElementById('fti-options');
            const feOptions = document.getElementById('fe-options');
            const lanjutkanButton = document.getElementById('lanjutkan-button');
            
            ftiOptions.classList.add('hidden');
            feOptions.classList.add('hidden');
            lanjutkanButton.classList.add('hidden');

            if (this.value === 'fti') {
                ftiOptions.classList.remove('hidden');
                ftiOptions.classList.add('fade-in');
            } else if (this.value === 'fe') {
                feOptions.classList.remove('hidden');
                feOptions.classList.add('fade-in');
            }
        });

        document.getElementById('prodi-fti').addEventListener('change', function() {
            const lanjutkanButton = document.getElementById('lanjutkan-button');
            lanjutkanButton.classList.remove('hidden');
            lanjutkanButton.classList.add('fade-in');
        });

        document.getElementById('prodi-fe').addEventListener('change', function() {
            const lanjutkanButton = document.getElementById('lanjutkan-button');
            lanjutkanButton.classList.remove('hidden');
            lanjutkanButton.classList.add('fade-in');
        });
    </script>
</body>
</html>