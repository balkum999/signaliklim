<?php

namespace App\Http\Controllers\Bencana;

use App\Http\Controllers\Controller;
use App\Models\LaporanBencana;
use App\Models\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    public function index()
    {
        $laporan = LaporanBencana::with(['wilayah', 'verifikasiAlert'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('bencana.riwayat', compact('laporan'));
    }

    public function create()
    {
        $wilayah = Wilayah::orderBy('nama_kota')->orderBy('nama_kecamatan')->get();
        return view('bencana.lapor', compact('wilayah'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'wilayah_id' => ['required', 'exists:wilayah,id'],
            'jenis_bencana' => ['required', 'in:Banjir,Longsor,Kebakaran,Cuaca Ekstrem'],
            'deskripsi' => ['required', 'string', 'min:10'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'foto_bukti' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $pathFoto = null;
        if ($request->hasFile('foto_bukti')) {
            $pathFoto = $request->file('foto_bukti')->store('bukti_bencana', 'public');
        }

        LaporanBencana::create([
            'user_id' => Auth::id(),
            'wilayah_id' => $validated['wilayah_id'],
            'jenis_bencana' => $validated['jenis_bencana'],
            'deskripsi' => $validated['deskripsi'],
            'foto_bukti' => $pathFoto,
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'status_validasi' => 'Menunggu',
        ]);

        return redirect()->route('bencana.riwayat')
            ->with('success', 'Laporan bencana berhasil dikirim dan sedang menunggu verifikasi petugas.');
    }

    public function destroy(LaporanBencana $laporan)
    {
        if ($laporan->user_id !== Auth::id() || $laporan->status_validasi !== 'Menunggu') {
            abort(403, 'Laporan yang sudah diproses tidak dapat dibatalkan.');
        }

        if ($laporan->foto_bukti) {
            Storage::disk('public')->delete($laporan->foto_bukti);
        }

        $laporan->delete();
        return redirect()->route('bencana.riwayat')->with('success', 'Laporan berhasil dibatalkan.');
    }
    public function edit(LaporanBencana $laporan)
    {
        if ($laporan->user_id !== Auth::id() || $laporan->status_validasi !== 'Menunggu') {
            abort(403, 'Laporan yang sudah diproses tidak dapat diubah.');
        }

        $wilayah = Wilayah::orderBy('nama_kota')->orderBy('nama_kecamatan')->get();
        return view('bencana.edit', compact('laporan', 'wilayah'));
    }

    public function update(Request $request, LaporanBencana $laporan)
    {
        if ($laporan->user_id !== Auth::id() || $laporan->status_validasi !== 'Menunggu') {
            abort(403, 'Laporan yang sudah diproses tidak dapat diubah.');
        }

        $validated = $request->validate([
            'wilayah_id' => ['required', 'exists:wilayah,id'],
            'jenis_bencana' => ['required', 'in:Banjir,Longsor,Kebakaran,Cuaca Ekstrem'],
            'deskripsi' => ['required', 'string', 'min:10'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'foto_bukti' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        if ($request->hasFile('foto_bukti')) {
            if ($laporan->foto_bukti) {
                Storage::disk('public')->delete($laporan->foto_bukti);
            }
            $validated['foto_bukti'] = $request->file('foto_bukti')->store('bukti_bencana', 'public');
        } else {
            unset($validated['foto_bukti']);
        }

        $laporan->update($validated);

        return redirect()->route('bencana.riwayat')
            ->with('success', 'Laporan bencana berhasil diperbarui.');
    }
}