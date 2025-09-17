<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasukKeputusan;
use Illuminate\Support\Facades\Storage;

class MasukKeputusanController extends Controller
{
    public function index()
    {
        $surats = MasukKeputusan::all();
        return view('surat_masuk.keputusan.index', compact('surats'));
    }

    public function create()
    {
        return view('surat_masuk.keputusan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_surat' => 'nullable|string',
            'judul' => 'required|string',
            'menetapkan' => 'required|array|min:1',
            'menetapkan.*' => 'string',
            'tempat' => 'required|string',
            'tanggal_acara' => 'required|date',
            'pengesah' => 'required|string',
            'jabatan_pengesah' => 'required|string',
            'NRP' => 'required|string',
            'file_surat' => 'required|file|mimes:pdf,doc,docx|max:10000',
        ]);

        $filePath = $request->file('file_surat')->store('public/file_surat');

        MasukKeputusan::create([
            'nomor_surat' => $request->nomor_surat,
            'judul' => $request->judul,
            'menetapkan' => json_encode($request->menetapkan),
            'tempat' => $request->tempat,
            'tanggal_acara' => $request->tanggal_acara,
            'pengesah' => $request->pengesah,
            'jabatan_pengesah' => $request->jabatan_pengesah,
            'NRP' => $request->NRP,
            'file_surat' => $filePath,
        ]);

        return redirect()->route('masuk_keputusan.index')->with('success', 'Surat Keputusan created successfully.');
    }

    public function edit($id)
    {
        $surat = MasukKeputusan::findOrFail($id);
        return view('surat_masuk.keputusan.edit', compact('surat'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nomor_surat' => 'nullable|string',
            'judul' => 'required|string',
            'menetapkan' => 'required|string',
            'tempat' => 'required|string',
            'tanggal_acara' => 'required|date',
            'pengesah' => 'required|string',
            'jabatan_pengesah' => 'required|string',
            'NRP' => 'required|string',
            'file_surat' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        $surat = MasukKeputusan::findOrFail($id);

        if ($request->hasFile('file_surat')) {
            if ($surat->file_surat) {
                Storage::delete($surat->file_surat);
            }
            $filePath = $request->file('file_surat')->store('public/file_surat');
            $surat->file_surat = $filePath;
        }

        $surat->update($request->except(['file_surat']));

        return redirect()->route('masuk_keputusan.index')->with('success', 'Surat Keputusan updated successfully.');
    }

    public function destroy($id)
    {
        $surat = MasukKeputusan::findOrFail($id);

        if ($surat->file_surat) {
            Storage::delete($surat->file_surat);
        }

        $surat->delete();

        return redirect()->route('masuk_keputusan.index')->with('success', 'Surat Keputusan deleted successfully.');
    }
}
