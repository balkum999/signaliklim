<?php

namespace App\Http\Controllers\Udara;

use App\Http\Controllers\Controller;
use App\Models\StasiunPantau;
use App\Models\Wilayah;
use Illuminate\Http\Request;

class StasiunController extends Controller
{
    public function index()
    {
        $stasiun = StasiunPantau::with(['wilayah', 'logTerbaru'])->latest()->get();
        return view('udara.stasiun.index', compact('stasiun'));
    }

    public function create()
    {
        $wilayah = Wilayah::orderBy('nama_kota')->orderBy('nama_kecamatan')->get();
        return view('udara.stasiun.create', compact('wilayah'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'wilayah_id' => ['required', 'exists:wilayah,id'],
            'nama_stasiun' => ['required', 'string', 'max:120'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'status_aktif' => ['required', 'boolean'],
        ]);

        StasiunPantau::create($validated);
        return redirect()->route('udara.stasiun.index')->with('success', 'Stasiun pemantau berhasil ditambahkan.');
    }

    public function edit(StasiunPantau $stasiun)
    {
        $wilayah = Wilayah::orderBy('nama_kota')->orderBy('nama_kecamatan')->get();
        return view('udara.stasiun.edit', compact('stasiun', 'wilayah'));
    }

    public function update(Request $request, StasiunPantau $stasiun)
    {
        $validated = $request->validate([
            'wilayah_id' => ['required', 'exists:wilayah,id'],
            'nama_stasiun' => ['required', 'string', 'max:120'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'status_aktif' => ['required', 'boolean'],
        ]);

        $stasiun->update($validated);
        return redirect()->route('udara.stasiun.index')->with('success', 'Data stasiun pemantau berhasil diperbarui.');
    }

    public function destroy(StasiunPantau $stasiun)
    {
        $stasiun->delete();
        return redirect()->route('udara.stasiun.index')->with('success', 'Stasiun pemantau berhasil dihapus.');
    }
}