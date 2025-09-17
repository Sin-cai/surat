<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Surat;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\jenis_surat;
use App\Models\pegawaai;
use App\Models\Satuan_Kerja;
use App\Models\Sub_Satuan_Kerja;
use App\Models\FTI;
use App\Models\FEB;
use Illuminate\Support\Facades\Storage;


class SuratController extends Controller
{
    public function index()
    {
        // Mengambil data 'surats' milik user yang sedang login
        $surats = Auth::user()->surat;
        return view('surat.index', compact('surats'));
    }

    public function create($jenis_surat_id)
    {
     $user = auth()->user(); // Assuming the logged-in user is associated with a Pegawai
    $pegawai = Pegawaai::where('users_id', $user->id)->first(); // Adjust 'user_id' if necessary

    // Retrieve Satuan Kerja and Sub Satuan Kerja for this Pegawai
    $satuanKerja = Satuan_Kerja::find($pegawai->satuan__kerjas_id);
    $subSatuanKerja = Sub_Satuan_Kerja::find($pegawai->sub_satuan__kerjas_id);
    $FTI = FTI::find($pegawai->f_t_i_s_id);
    $FEB = FEB::find($pegawai->f_e_b_s_id);

    // Formulate kodeLembaga, using only the available fakultas (FTI or FEB)
    $kodeLembaga = $satuanKerja?->kodelsk . '.' . $subSatuanKerja?->kodesslk;
    $kodeLembaga .= $FTI ? '.' . $FTI->kodepfti : ($FEB ? '.' . $FEB->kodepfeb : '');

    $jenis_surat = Jenis_Surat::find($jenis_surat_id);
    $kode_surat = $jenis_surat ? $jenis_surat->kode : '';




    // Get the logged-in user


    // Dapatkan nomor urut surat dari tabel surat
    $currentMonth = Carbon::now()->month;
    $currentYear = Carbon::now()->year;


    // Dapatkan nomor surat yang berikutnya
    $latestSurat = Surat::orderBy('id', 'desc')->first();
    $nextNomorSurat = $latestSurat ? $latestSurat->id + 1 : 1; // Nomor surat baru akan menjadi ID terakhir + 1

    // Konversi bulan ke format angka Romawi
    $bulanRomawi = $this->convertToRoman($currentMonth);

    // Bentuk nomor surat lengkap
    $nomorSuratLengkap = sprintf(
        "0%s.%03d/%s/%s/%d",
        $kode_surat,         // Kode surat dari jenis_surat
        $nextNomorSurat,     // Nomor surat (ID baru yang belum ada di DB)
        $kodeLembaga,        // Kode lembaga
        $bulanRomawi,        // Bulan dalam format Romawi
        $currentYear         // Tahun saat ini
    );

    // Kirim kode surat dan $jenis_surat ke view form create
    return view('surat.create', compact('nomorSuratLengkap', 'jenis_surat'));
}

    protected function convertToRoman($month)
{
    $map = [
        1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV',
        5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII',
        9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
    ];
    return $map[$month] ?? '';
}
    // Fungsi untuk menyimpan data surat
    public function store(Request $request)
{
    // Validate incoming request data
    $validatedData = $request->validate([
        'fakultas' => 'required|string',
        'nomor_surat' => 'required|string',
        'hal' => 'required|string',
        'lampiran' => 'nullable|string',
        'yth' => 'required|string',
        'tanggal' => 'required|date',  // Agenda start date
        'pukul_awal' => 'required',
        'pukul_akhir' => 'required',
        'agenda' => 'required|string',
        'tempat' => 'required|string',
        'instansi_pengesah' => 'required|string',
        'signature' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'pengesah' => 'required|string',
        'NIP' => 'required|string'
        

    ]);

    // Ensure that 'tanggal' has a value
    if (empty($validatedData['tanggal'])) {
        return redirect()->back()->withErrors(['tanggal' => 'Tanggal agenda harus diisi']);
    }

    // Set current date and day for file creation
    $now = Carbon::now();
    $validatedData['tanggal_buat'] = $now->toDateString();  // Creation date
    $validatedData['hari_buat'] = $now->locale('id')->dayName; // Current day in Indonesian

    // Attach the authenticated user ID
    $validatedData['user_id'] = Auth::id();
    $validatedData['nomor_surat'] = $request->nomor_surat;

    if ($request->hasFile('signature')) {
        $imagePath = $request->file('signature')->store('signatures', 'public');
        $validatedData['signature'] = $imagePath;
    }

    // Save data
    Surat::create($validatedData);

    return redirect()->route('surat.index')->with('success', 'Data berhasil disimpan!');
}
    public function edit($id)
    {
        $surat = Surat::findOrFail($id);
        return view('surat.edit', compact('surat'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'fakultas' => 'required|string',
            'nomor_surat'=>'required|string',
            'hal' => 'required|string',
            'lampiran' => 'nullable|string',
            'yth' => 'required|string',
            'tanggal' => 'required|date',
            'pukul_awal' => 'required',
            'pukul_akhir' => 'required',
            'agenda' => 'required|string',
            'tempat' => 'required|string',
            'instansi_pengesah' => 'required|string',
            'pengesah' => 'required|string',
        ]);



        $surat = Surat::findOrFail($id);
        
        $surat->update($request->all());

        return redirect()->route('surat.index')->with('success', 'Data berhasil disimpan!');
    }

    public function destroy($id)
    {
        $surat = Surat::findOrFail($id);
        $surat->delete();

        return redirect()->route('surat.index')->with('success', 'Surat berhasil dihapus.');
    }

    public function generatePDF($id)
    {
        $surat = Surat::findOrFail($id);

        

        $now = Carbon::now();
        $validatedData['tanggal_buat'] = $now->toDateString();  // Current date
        $validatedData['hari_buat'] = $now->locale('id')->dayName;

        // Load view with data surat
        $pdf = PDF::loadView('surat.pdf', compact('surat'));

        // Return PDF stream to the browser
        return $pdf->stream('surat' . $surat->id . '.pdf');
}
}