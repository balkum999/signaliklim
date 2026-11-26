<?php

namespace App\Http\Controllers;

use App\Models\Wilayah;
use Illuminate\Http\Request;

class WilayahController extends Controller
{
    public function index()
    {
        $wilayah = Wilayah::orderBy('nama_kota')->orderBy('nama_kecamatan')->get();
        return view('wilayah.index', compact('wilayah'));
    }

    public function create()
    {
        return view('wilayah.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kecamatan' => ['required', 'string', 'max:100'],
            'nama_kota' => ['required', 'string', 'max:100'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'populasi_terdampak' => ['required', 'integer', 'min:0'],
        ]);

        Wilayah::create($validated);
        return redirect()->route('wilayah.index')->with('success', 'Data wilayah berhasil ditambahkan.');
    }

    public function edit(Wilayah $wilayah)
    {
        return view('wilayah.edit', compact('wilayah'));
    }

    public function update(Request $request, Wilayah $wilayah)
    {
        $validated = $request->validate([
            'nama_kecamatan' => ['required', 'string', 'max:100'],
            'nama_kota' => ['required', 'string', 'max:100'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'populasi_terdampak' => ['required', 'integer', 'min:0'],
        ]);

        $wilayah->update($validated);
        return redirect()->route('wilayah.index')->with('success', 'Data wilayah berhasil diperbarui.');
    }

    public function destroy(Wilayah $wilayah)
    {
        try {
            $wilayah->delete();
            return redirect()->route('wilayah.index')->with('success', 'Data wilayah berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('wilayah.index')->with('error', 'Wilayah tidak dapat dihapus karena masih digunakan oleh stasiun atau laporan bencana.');
        }
    }
}