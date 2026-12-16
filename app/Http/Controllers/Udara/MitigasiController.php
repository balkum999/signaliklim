<?php

namespace App\Http\Controllers\Udara;

use App\Http\Controllers\Controller;
use App\Models\RekomendasiMitigasi;
use Illuminate\Http\Request;

class MitigasiController extends Controller
{
    public function index()
    {
        $mitigasi = RekomendasiMitigasi::all();
        return view('udara.mitigasi.index', compact('mitigasi'));
    }

    public function edit(RekomendasiMitigasi $mitigasi)
    {
        return view('udara.mitigasi.edit', compact('mitigasi'));
    }

    public function update(Request $request, RekomendasiMitigasi $mitigasi)
    {
        $validated = $request->validate([
            'saran_kesehatan' => ['required', 'string'],
            'tindakan_pencegahan' => ['required', 'string'],
        ]);

        $mitigasi->update($validated);
        return redirect()->route('udara.mitigasi.index')->with('success', 'Panduan mitigasi kategori ' . $mitigasi->kategori_udara . ' berhasil diperbarui.');
    }
}