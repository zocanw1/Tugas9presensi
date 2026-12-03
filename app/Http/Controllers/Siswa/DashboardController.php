<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Presensi;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $siswa = Siswa::query()->where('user_id', $user->id)->with('kelas')->first();

        $bulan = $request->input('bulan', now()->format('Y-m'));
        $start = Carbon::createFromFormat('Y-m', $bulan)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $presensi = collect();
        $stats = [
            'hadir' => 0,
            'terlambat' => 0,
            'pulang' => 0,
            'hari' => 0,
        ];

        if ($siswa) {
            $presensi = Presensi::query()
                ->with(['gerbang'])
                ->where('siswa_id', $siswa->id)
                ->whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])
                ->orderByDesc('waktu')
                ->paginate(20)
                ->withQueryString();

            $semua = Presensi::query()
                ->where('siswa_id', $siswa->id)
                ->whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])
                ->get();

            $masuk = $semua->filter(fn ($x) => $x->jenis === 'masuk');

            $stats['hadir'] = $masuk->count();
            $stats['hari'] = $masuk->pluck('tanggal')->map(fn ($t) => $t->toDateString())->unique()->count();
            $stats['terlambat'] = $masuk->where('status', 'terlambat')->count();
            $stats['pulang'] = $semua->where('jenis', 'pulang')->count();
        }

        return view('siswa.dashboard', [
            'siswa' => $siswa,
            'presensi' => $presensi,
            'bulan' => $bulan,
            'stats' => $stats,
        ]);
    }
}