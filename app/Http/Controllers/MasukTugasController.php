<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasukTugas;
use Illuminate\Support\Facades\Storage;

class MasukTugasController extends Controller
{
    public function index()
    {
        $surats = MasukTugas::all();
        return view('surat_masuk.tugas.index', compact('surats'));
    }

    public function create()
    {
        return view('surat_masuk.tugas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_surat' => 'nullable|string',
            'judul' => 'required|string',
            'Ketua_peneliti' => 'required|string',
            'tempat' => 'required|string',
            'tanggal_acara' => 'required|date',
            'pengesah' => 'required|array',
            'pengesah.*' => 'string',
            'file_surat' => 'required|file|mimes:pdf,doc,docx|max:10000',
        ]);

        $filePath = $request->file('file_surat')->store('public/file_surat');

        MasukTugas::create([
            'nomor_surat' => $request->nomor_surat,
            'judul' => $request->judul,
            'Ketua_peneliti' => $request->Ketua_peneliti,
            'tempat' => $request->tempat,
            'tanggal_acara' => $request->tanggal_acara,
            'pengesah' => json_encode($request->pengesah),
            'file_surat' => $filePath,
        ]);

        return redirect()->route('masuk_tugas.index')->with('success', 'Surat Tugas created successfully.');
    }

    public function edit($id)
    {
        $surat = MasukTugas::findOrFail($id);
        return view('surat_masuk.tugas.edit', compact('surat'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nomor_surat' => 'nullable|string',
            'judul' => 'required|string',
            'Ketua_peneliti' => 'required|string',
            'tempat' => 'required|string',
            'tanggal_acara' => 'required|date',
            'pengesah' => 'required|array',
            'pengesah.*' => 'string',
            'file_surat' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        $surat = MasukTugas::findOrFail($id);

        if ($request->hasFile('file_surat')) {
            if ($surat->file_surat) {
                Storage::delete($surat->file_surat);
            }
            $filePath = $request->file('file_surat')->store('public/file_surat');
            $surat->file_surat = $filePath;
        }

        $surat->update($request->only([
            'nomor_surat',
            'judul',
            'Ketua_peneliti',
            'tempat',
            'tanggal_acara',
            'pengesah' => json_encode($request->pengesah),
        ]));

        return redirect()->route('masuk_tugas.index')->with('success', 'Surat Tugas updated successfully.');
    }

    public function destroy($id)
    {
        $surat = MasukTugas::findOrFail($id);

        if ($surat->file_surat) {
            Storage::delete($surat->file_surat);
        }

        $surat->delete();

        return redirect()->route('masuk_tugas.index')->with('success', 'Surat Tugas deleted successfully.');
    }
}
