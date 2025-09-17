<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\jenis_surat;
use App\Models\pegawaai;
use App\Models\Satuan_Kerja;
use App\Models\Sub_Satuan_Kerja;
use App\Models\FTI;
use App\Models\FEB;

class TugasController extends Controller
{
    public function index()
    {
        // Mengambil semua data tugas
        $tugas = Tugas::all();
        return view('surat_keluar.tugas.index', compact('tugas'));
        // return view('surat_keluar.tugas.index');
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
        $latestSurat = Tugas::orderBy('id', 'desc')->first();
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
    


        // Menampilkan form untuk input tugas baru
        return view('surat_keluar.tugas.create', compact('nomorSuratLengkap', 'jenis_surat'));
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

    public function store(Request $request)
    {
        // Validasi input
        $validatedData = $request->validate([
            'nomor_surat' => 'required|string',
            'surat_nomor' => 'required|string',
            'tahun' => 'required|string',
            'judul' => 'required|string',
            'ketua_peneliti' => 'required|string',
            'tempat' => 'required|string',
            'tgl_awal' => 'required|date',
            'tgl_akhir' => 'required|date',
            'pengesah' => 'required|string',
            'jabatan' => 'required|string',
        ]);

            // Attach the authenticated user ID
    $validatedData['user_id'] = Auth::id();
    $validatedData['nomor_surat'] = $request->nomor_surat;

        // Simpan data tugas ke database
        Tugas::create($validatedData);

        return redirect()->route('surat_keluar.tugas.index')->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function edit($id)
    {
        // Mengambil data tugas berdasarkan id
        $tugas = Tugas::findOrFail($id);
        return view('surat_keluar.tugas.edit', compact('tugas'));
    }

    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'nomor_surat' => 'required|string',
            'surat_nomor' => 'required|string',
            'tahun' => 'required|string',
            'judul' => 'required|string',
            'ketua_peneliti' => 'required|string',
            'tempat' => 'required|string',
            'tgl_awal' => 'required|date',
            'tgl_akhir' => 'required|date',
            'pengesah' => 'required|string',
            'jabatan' => 'required|string',
        ]);

        // Cari data tugas berdasarkan id dan update
        $tugas = Tugas::findOrFail($id);
        $tugas->update($request->all());

        return redirect()->route('surat_keluar.tugas.index')->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy($id)
    {
        // Hapus data tugas berdasarkan id
        $tugas = Tugas::findOrFail($id);
        $tugas->delete();

        return redirect()->route('surat_keluar.tugas.index')->with('success', 'Tugas berhasil dihapus.');
    }
}
