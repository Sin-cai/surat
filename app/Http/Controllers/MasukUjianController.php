<?php

namespace App\Http\Controllers;

use App\Models\MasukUjian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MasukUjianController extends Controller
{
    public function index()
    {
        // Retrieve all records for display
        $ujians = MasukUjian::all();
        return view('surat_masuk.ujian.index', compact('ujians'));
    }

    public function create()
    {
        // Show the form to create a new record
        return view('surat_masuk.ujian.create');
    }

    public function store(Request $request)
    {
        // Validate input data
        $request->validate([
            'semester' => 'nullable|string',
            'tahun_awal' => 'required|string',
            'tahun_akhir' => 'required|string',
            'tenang_awal' => 'nullable|date',
            'tenang_akhir' => 'nullable|date',
            'pelaksanaan_awal' => 'required|date',
            'pelaksanaan_akhir' => 'required|date',
            'tgl_pengumpulan' => 'required|date',
            'waktu_pengumpulan' => 'required|date_format:H:i',
            'batas_pengumpulan' => 'required|date',
            'tgl_disahkan' => 'required|date',
            'pengesah' => 'required|string',
            'NRP' => 'required|string',
            'file_surat' => 'required|file|mimes:pdf,doc,docx|max:10000',
        ]);

        // Handle file upload
        $filePath = $request->file('file_surat')->store('public/file_surat');

        // Save record to the database
        MasukUjian::create([
            'semester' => $request->semester,
            'tahun_awal' => $request->tahun_awal,
            'tahun_akhir' => $request->tahun_akhir,
            'tenang_awal' => $request->tenang_awal,
            'tenang_akhir' => $request->tenang_akhir,
            'pelaksanaan_awal' => $request->pelaksanaan_awal,
            'pelaksanaan_akhir' => $request->pelaksanaan_akhir,
            'tgl_pengumpulan' => $request->tgl_pengumpulan,
            'waktu_pengumpulan' => $request->waktu_pengumpulan,
            'batas_pengumpulan' => $request->batas_pengumpulan,
            'tgl_disahkan' => $request->tgl_disahkan,
            'pengesah' => $request->pengesah,
            'NRP' => $request->NRP,
            'file_surat' => $filePath,
        ]);

        return redirect()->route('masuk_ujian.index')->with('success', 'Surat Ujian created successfully.');
    }

    public function edit($id)
    {
        // Find the record to edit
        $ujian = MasukUjian::findOrFail($id);
        return view('surat_masuk.ujian.edit', compact('ujian'));
    }

    public function update(Request $request, $id)
    {
        // Validate input data
        $request->validate([
            'semester' => 'nullable|string',
            'tahun_awal' => 'required|string',
            'tahun_akhir' => 'required|string',
            'tenang_awal' => 'nullable|date',
            'tenang_akhir' => 'nullable|date',
            'pelaksanaan_awal' => 'required|date',
            'pelaksanaan_akhir' => 'required|date',
            'tgl_pengumpulan' => 'required|date',
            'waktu_pengumpulan' => 'required|date_format:H:i',
            'batas_pengumpulan' => 'required|date',
            'tgl_disahkan' => 'required|date',
            'pengesah' => 'required|string',
            'NRP' => 'required|string',
            'file_surat' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        // Find the record to update
        $ujian = MasukUjian::findOrFail($id);

        // Handle file upload if a new file is uploaded
        if ($request->hasFile('file_surat')) {
            // Delete the old file if it exists
            if ($ujian->file_surat) {
                Storage::delete($ujian->file_surat);
            }
            $filePath = $request->file('file_surat')->store('public/file_surat');
            $ujian->file_surat = $filePath;
        }

        // Update record in the database
        $ujian->update($request->except('file_surat'));

        return redirect()->route('masuk_ujian.index')->with('success', 'Surat Ujian updated successfully.');
    }

    public function destroy($id)
    {
        // Find the record to delete
        $ujian = MasukUjian::findOrFail($id);

        // Delete the file if it exists
        if ($ujian->file_surat) {
            Storage::delete($ujian->file_surat);
        }

        $ujian->delete();

        return redirect()->route('masuk_ujian.index')->with('success', 'Surat Ujian deleted successfully.');
    }
}
