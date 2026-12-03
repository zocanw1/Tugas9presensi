<?php

namespace App\Http\Controllers;

use App\Models\Gerbang;
use App\Models\Presensi;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class PantauController extends Controller
{
    public function index(): View
    {
        return view('pantau.index', [
            'gerbang' => Gerbang::orderBy('nama')->get(),
        ]);
    }

    public function selatan(): View
    {
        return view('pantau.selatan', [
            'gerbang' => 'Gerbang Selatan',
            'kode' => 'SEL',
        ]);
    }

    public function utara(): View
    {
        return view('pantau.utara', [
            'gerbang' => 'Gerbang Utara',
            'kode' => 'UTR',
        ]);
    }

    public function data(): JsonResponse
    {
        $kode = request('gerbang');
        $query = Presensi::query()
            ->with(['siswa.kelas', 'gerbang'])
            ->whereDate('tanggal', today())
            ->orderByDesc('waktu')
            ->limit(30);
        if ($kode) {
            $query->whereHas('gerbang', fn ($q) => $q->where('kode', $kode));
        }
        $presensi = $query->get()->map(fn (Presensi $p) => [
            'id' => $p->id,
            'nama' => $p->siswa?->nama,
            'nis' => $p->siswa?->nis,
            'kelas' => $p->siswa?->kelas?->nama_kelas,
            'gerbang' => $p->gerbang?->nama,
            'tanggal' => $p->tanggal?->format('d/m/Y'),
            'waktu' => $p->waktu?->format('H:i:s'),
            'jenis' => $p->jenis,
            'status' => $p->status,
        ]);

        $totalQuery = Presensi::query()->whereDate('tanggal', today());
        if ($kode) {
            $totalQuery->whereHas('gerbang', fn ($q) => $q->where('kode', $kode));
        }
        $totalHariIni = $totalQuery->count();

        $perGerbangQuery = Gerbang::query()
            ->withCount(['presensi as total' => fn ($q) => $q->whereDate('tanggal', today())]);
        if ($kode) {
            $perGerbangQuery->where('kode', $kode);
        }
        $perGerbang = $perGerbangQuery->get()->map(fn ($g) => ['nama' => $g->nama, 'total' => $g->total]);

        $terakhir = $presensi->first();

        return response()->json([
            'waktu_server' => now()->format('d/m/Y H:i:s'),
            'total_hari_ini' => $totalHariIni,
            'per_gerbang' => $perGerbang,
            'presensi' => $presensi,
            'terakhir' => $terakhir,
        ]);
    }
}
