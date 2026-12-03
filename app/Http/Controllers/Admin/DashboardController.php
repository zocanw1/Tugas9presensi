<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gerbang;
use App\Models\Kelas;
use App\Models\Pengaturan;
use App\Models\Presensi;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $tanggal = $request->input('tanggal', today()->toDateString());
        $gerbangId = $request->input('gerbang_id');
        $kelasId = $request->input('kelas_id');

        $query = Presensi::query()
            ->with(['siswa.kelas', 'gerbang'])
            ->whereDate('tanggal', $tanggal);

        if ($gerbangId) {
            $query->where('gerbang_id', $gerbangId);
        }
        if ($kelasId) {
            $query->whereHas('siswa', fn ($q) => $q->where('kelas_id', $kelasId));
        }

        $presensi = $query->orderByDesc('waktu')->paginate(20)->withQueryString();

        $totalSiswa = Siswa::count();
        $hadir = Presensi::whereDate('tanggal', $tanggal)->where('jenis', 'masuk')->count();
        $terlambat = Presensi::whereDate('tanggal', $tanggal)->where('jenis', 'masuk')->where('status', 'terlambat')->count();
        $tidakHadir = max($totalSiswa - $hadir, 0);

        return view('admin.dashboard', [
            'presensi' => $presensi,
            'tanggal' => $tanggal,
            'gerbangId' => $gerbangId,
            'kelasId' => $kelasId,
            'gerbang' => Gerbang::orderBy('nama')->get(),
            'kelas' => Kelas::orderBy('nama_kelas')->get(),
            'stats' => compact('totalSiswa', 'hadir', 'terlambat', 'tidakHadir'),
            'modePresensi' => Pengaturan::get('mode_presensi', 'masuk'),
        ]);
    }

    public function export(Request $request)
    {
        $tanggal = $request->input('tanggal', today()->toDateString());
        $gerbangId = $request->input('gerbang_id');
        $kelasId = $request->input('kelas_id');

        $query = Presensi::query()
            ->with(['siswa.kelas', 'gerbang'])
            ->whereDate('tanggal', $tanggal);

        if ($gerbangId) {
            $query->where('gerbang_id', $gerbangId);
        }
        if ($kelasId) {
            $query->whereHas('siswa', fn ($q) => $q->where('kelas_id', $kelasId));
        }

        $presensi = $query->orderBy('waktu')->get();

        $filename = 'presensi-'.$tanggal.'.csv';
        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, ['Tanggal', 'NIS', 'Nama', 'Kelas', 'Gerbang', 'Waktu', 'Jenis', 'Status']);
        foreach ($presensi as $p) {
            fputcsv($handle, [
                $p->tanggal?->format('d/m/Y'),
                $p->siswa?->nis,
                $p->siswa?->nama,
                $p->siswa?->kelas?->nama_kelas,
                $p->gerbang?->nama,
                $p->waktu?->format('H:i:s'),
                $p->jenis,
                $p->status,
            ]);
        }
        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}
