<?php

namespace App\Http\Controllers\Udara;

use App\Http\Controllers\Controller;
use App\Models\LogKualitasUdara;
use App\Models\StasiunPantau;
use Illuminate\Http\Request;

class LogUdaraController extends Controller
{
    private function tentukanKategoriISPU(int $ispu): string
    {
        if ($ispu <= 50) {
            return 'Baik';
        } elseif ($ispu <= 100) {
            return 'Sedang';
        } elseif ($ispu <= 200) {
            return 'Tidak Sehat';
        }
        return 'Berbahaya';
    }

    public function index()
    {
        $logs = LogKualitasUdara::with(['stasiun.wilayah', 'rekomendasi'])
            ->orderByDesc('waktu_catat')
            ->paginate(15);

        return view('udara.log.index', compact('logs'));
    }

    public function create()
    {
        $stasiun = StasiunPantau::with('wilayah')->where('status_aktif', true)->get();
        return view('udara.log.create', compact('stasiun'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'stasiun_id' => ['required', 'exists:stasiun_pantau,id'],
            'nilai_ispu' => ['required', 'integer', 'min:0', 'max:1000'],
            'pm25' => ['required', 'numeric', 'min:0', 'max:9999.99'],
            'waktu_catat' => ['required', 'date'],
        ]);

        $validated['kategori'] = $this->tentukanKategoriISPU((int) $validated['nilai_ispu']);

        LogKualitasUdara::create($validated);
        return redirect()->route('udara.log.index')->with('success', 'Data log kualitas udara berhasil dicatat (Kategori: ' . $validated['kategori'] . ').');
    }

    public function destroy(LogKualitasUdara $log)
    {
        $log->delete();
        return redirect()->route('udara.log.index')->with('success', 'Catatan log kualitas udara dihapus.');
    }

    public function grafik(Request $request)
    {
        $daftarStasiun = StasiunPantau::with('wilayah')->get();
        $stasiunId = $request->query('stasiun_id', $daftarStasiun->first()?->id);

        $stasiunTerpilih = $stasiunId ? StasiunPantau::with('wilayah')->find($stasiunId) : null;

        // Ambil 20 pencatatan terakhir lalu urutkan kronologis untuk grafik
        $riwayat = collect();
        if ($stasiunTerpilih) {
            $riwayat = LogKualitasUdara::where('stasiun_id', $stasiunTerpilih->id)
                ->orderByDesc('waktu_catat')
                ->take(20)
                ->get()
                ->reverse()
                ->values();
        }

        $labels = $riwayat->map(fn($item) => $item->waktu_catat->format('d/m H:i'));
        $dataIspu = $riwayat->pluck('nilai_ispu');
        $dataPm25 = $riwayat->pluck('pm25');

        return view('udara.grafik', compact(
            'daftarStasiun',
            'stasiunTerpilih',
            'labels',
            'dataIspu',
            'dataPm25'
        ));
    }
}