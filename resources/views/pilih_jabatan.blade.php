<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Jabatan</title>
    <style>
        .hidden {
            display: none;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        #lanjutkan-button {
            margin-top: 1rem;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            width: 100%;
            max-width: 500px;
        }

        h1 {
            text-align: center;
            color: #333333;
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
            color: #333333;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #dddddd;
            border-radius: 4px;
            font-size: 1rem;
            color: #333333;
            background-color: #f9f9f9;
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.2);
            outline: none;
        }

        #lanjutkan-button {
            text-align: center;
            margin-top: 2rem;
        }

        #lanjutkan-button button {
            background-color: #007bff;
            color: #ffffff;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        #lanjutkan-button button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <h1>Select Your Role</h1>

    @if(session('success'))
        <div>
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('update-role') }}" method="POST">
        @csrf
        <label for="satuan_kerja_id">Choose your work unit:</label>
        <select name="satuan_kerja_id" id="satuan_kerja_id" required>
            @foreach($satuanKerja as $sk)
                <option value="{{ $sk->id }}">{{ $sk->nama }}</option>
            @endforeach
        </select>
        <button type="submit">Submit</button>
    </form>
</body>
</html>
