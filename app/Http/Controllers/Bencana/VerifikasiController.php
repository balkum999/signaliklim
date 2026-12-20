<?php

namespace App\Http\Controllers\Bencana;

use App\Http\Controllers\Controller;
use App\Models\LaporanBencana;
use App\Models\VerifikasiAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VerifikasiController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = $request->query('status');

        $query = LaporanBencana::with(['user', 'wilayah', 'verifikasiAlert.petugas'])
            ->orderByRaw("FIELD(status_validasi, 'Menunggu', 'Terverifikasi', 'Ditolak')")
            ->latest();

        if (in_array($statusFilter, ['Menunggu', 'Terverifikasi', 'Ditolak'])) {
            $query->where('status_validasi', $statusFilter);
        }

        $daftarLaporan = $query->get();
        return view('bencana.verifikasi', compact('daftarLaporan', 'statusFilter'));
    }

    public function proses(Request $request, LaporanBencana $laporan)
    {
        $validated = $request->validate([
            'status_validasi' => ['required', 'in:Terverifikasi,Ditolak'],
            'level_siaga' => ['required_if:status_validasi,Terverifikasi', 'nullable', 'in:Waspada,Siaga,Awas'],
            'pesan_peringatan' => ['required_if:status_validasi,Terverifikasi', 'nullable', 'string', 'min:5'],
        ]);

        DB::transaction(function () use ($validated, $laporan) {
            $laporan->update([
                'status_validasi' => $validated['status_validasi'],
            ]);

            if ($validated['status_validasi'] === 'Terverifikasi') {
                VerifikasiAlert::updateOrCreate(
                    ['laporan_id' => $laporan->id],
                    [
                        'petugas_id' => Auth::id(),
                        'level_siaga' => $validated['level_siaga'],
                        'pesan_peringatan' => $validated['pesan_peringatan'],
                        'waktu_terbit' => now(),
                    ]
                );
            } else {
                $laporan->verifikasiAlert()->delete();
            }
        });

        $pesan = $validated['status_validasi'] === 'Terverifikasi'
            ? 'Laporan terverifikasi dan peringatan dini telah diterbitkan ke peta utama.'
            : 'Laporan ditandai sebagai ditolak.';

        return redirect()->route('bencana.verifikasi.index')->with('success', $pesan);
    }
    public function edit(LaporanBencana $laporan)
    {
        $laporan->load(['user', 'wilayah', 'verifikasiAlert.petugas']);
        return view('bencana.verifikasi_edit', compact('laporan'));
    }

    public function update(Request $request, LaporanBencana $laporan)
    {
        return $this->proses($request, $laporan);
    }
}