<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\jenis_surat;
use App\Models\pegawaai;
use App\Models\Satuan_Kerja;
use App\Models\Sub_Satuan_Kerja;
use App\Models\FTI;
use App\Models\FEB;


class PegawaaiController extends Controller
{
    public function showForm()
    {
        $Satuan_Kerjas = Satuan_Kerja::all();
        return view('identitas', compact('Satuan_Kerjas'));
    }

    public function storeForm(Request $request)
    {
        $request->validate([
            'satuan_kerja' => 'required',
            'sub_satuan_kerja' => 'required',
            'unit_kerja' => 'required',
        ]);

        // Simpan data dengan ID sesuai sub_satuan_kerja
        $data = [
            'users_id' => auth()->id(),
            'satuan__kerjas_id' => $request->satuan_kerja,
            'sub_satuan__kerjas_id' => $request->sub_satuan_kerja,
            'f_t_i_s_id' => $request->sub_satuan_kerja == 6 ? $request->unit_kerja : null,
            'f_e_b_s_id' => $request->sub_satuan_kerja == 7 ? $request->unit_kerja : null
        ];

        Pegawaai::create($data);

        return redirect('dashboard')->with('success', 'Identitas Pegawai berhasil disimpan.');
    }

    public function getSubSatuanKerja($satuan_kerja_id)
    {
        $subSatuanKerjas = Sub_Satuan_Kerja::where('satuan__kerjas_id', $satuan_kerja_id)->get();
        return response()->json($subSatuanKerjas);
    }

    public function getDataBySubSatuanKerja($sub_satuan_kerja_id)
{
if ($sub_satuan_kerja_id == 6) {
    $data = FTI::all(); // Ambil data dari tabel FTI
} elseif ($sub_satuan_kerja_id == 7) {
    $data = FEB::all(); // Ambil data dari tabel FEB
} else {
    $data = [];
}

return response()->json($data);
}
}
