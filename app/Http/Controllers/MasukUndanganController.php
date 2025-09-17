<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasukUndangan;
use Illuminate\Support\Facades\Storage;

class MasukUndanganController extends Controller
{
    public function index()
    {
        // Retrieve all records for display
        $surats = MasukUndangan::all();
        return view('surat_masuk.undangan.index', compact('surats'));
    }

    public function create()
    {
        // Show the form to create a new record
        return view('surat_masuk.undangan.create');
    }

    public function store(Request $request)
    {
        // Validate input data
        $request->validate([
            'nomor_surat' => 'nullable|string',
            'jenis_undangan' => 'required|string',
            'lampiran' => 'required|string',
            'ditujukan_untuk' => 'required|string',
            'tanggal_acara' => 'required|date',
            'waktu_acara' => 'required|date_format:H:i',
            'agenda' => 'required|string',
            'tempat' => 'required|string',
            'pengesah' => 'required|string',
            'file_surat' => 'required|file|mimes:pdf,doc,docx|max:10000',
        ]);

        // Handle file upload
        $filePath = $request->file('file_surat')->store('public/file_surat');

        // Save record to the database
        MasukUndangan::create([
            'nomor_surat' => $request->nomor_surat,
            'jenis_undangan' => $request->jenis_undangan,
            'lampiran' => $request->lampiran,
            'ditujukan_untuk' => $request->ditujukan_untuk,
            'tanggal_acara' => $request->tanggal_acara,
            'waktu_acara' => $request->waktu_acara,
            'agenda' => $request->agenda,
            'tempat' => $request->tempat,
            'pengesah' => $request->pengesah,
            'file_surat' => $filePath,
        ]);

        return redirect()->route('masuk_undangan.index')->with('success', 'Surat created successfully.');
    }

    public function edit($id)
    {
        // Find the record to edit
        $surat = MasukUndangan::findOrFail($id);
        return view('surat.edit', compact('surat'));
    }

    public function update(Request $request, $id)
    {
        // Validate input data
        $request->validate([
            'nomor_surat' => 'required|string',
            'jenis_undangan' => 'required|string',
            'lampiran' => 'required|integer',
            'ditujukan_untuk' => 'required|string',
            'tanggal_acara' => 'required|date',
            'waktu_acara' => 'required|date_format:H:i',
            'agenda' => 'required|string',
            'tempat' => 'required|string',
            'pengesah' => 'required|string',
            'file_surat' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        // Find the record to update
        $surat = MasukUndangan::findOrFail($id);

        // Handle file upload
       if ($request->hasFile('file_surat')) {
        $imagePath = $request->file('file_surat')->store('file_surats', 'public');
        $validatedData['file_surat'] = $imagePath;
    }

        // Update record in the database
        $surat->update($request->all());

        return redirect()->route('masuk_undangan.index')->with('success', 'Surat updated successfully.');
    }
    public function destroy($id)
    {
        // Find the record to delete
        $surat = MasukUndangan::findOrFail($id);

        // Delete the file if it exists
        if ($surat->file_surat) {
            Storage::delete($surat->file_surat);
        }

        $surat->delete();

        return redirect()->route('masuk_undangan.index')->with('success', 'Surat deleted successfully.');
    }
}

