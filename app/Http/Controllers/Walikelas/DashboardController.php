<?php

namespace App\Http\Controllers\Walikelas;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Presensi;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $kelas = Kelas::query()
            ->where('wali_kelas_id', $user->id)
            ->with('siswa')
            ->get();

        $kelasIds = $kelas->pluck('id');

        $tanggal = $request->input('tanggal', today()->toDateString());
        $siswaId = $request->input('siswa_id');

        $query = Presensi::query()
            ->with(['siswa.kelas', 'gerbang'])
            ->whereDate('tanggal', $tanggal)
            ->whereHas('siswa', fn ($q) => $q->whereIn('kelas_id', $kelasIds));

        if ($siswaId) {
            $query->where('siswa_id', $siswaId);
        }

        $presensi = $query->orderByDesc('waktu')->paginate(20)->withQueryString();

        $daftarSiswa = $kelas->flatMap(fn ($k) => $k->siswa)->sortBy('nama')->values();

        return view('walikelas.dashboard', [
            'kelas' => $kelas,
            'presensi' => $presensi,
            'daftarSiswa' => $daftarSiswa,
            'tanggal' => $tanggal,
            'siswaId' => $siswaId,
        ]);
    }
}
