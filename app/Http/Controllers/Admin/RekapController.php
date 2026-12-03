<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Presensi;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class RekapController extends Controller
{
    public function bulanan(Request $request): View
    {
        $bulan = $request->input('bulan', now()->format('Y-m'));
        $start = Carbon::createFromFormat('Y-m', $bulan)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $data = $this->susun($bulan, $start, $end);
        $data['bulan'] = $bulan;

        return view('admin.rekap.bulanan', $data);
    }

    public function semester(Request $request): View
    {
        $tahun = (int) $request->input('tahun', now()->year);
        $semester = (int) $request->input('semester', now()->month <= 6 ? 1 : 2);

        if ($semester === 1) {
            $start = Carbon::create($tahun, 7, 1)->startOfDay();
            $end = Carbon::create($tahun, 12, 31)->endOfDay();
            $label = $tahun.' / Semester 1 (Juli - Desember)';
        } else {
            $start = Carbon::create($tahun, 1, 1)->startOfDay();
            $end = Carbon::create($tahun, 6, 30)->endOfDay();
            $label = $tahun.' / Semester 2 (Januari - Juni)';
        }

        $data = $this->susun($label, $start, $end);
        $data['tahun'] = $tahun;
        $data['semester'] = $semester;

        return view('admin.rekap.semester', $data);
    }

    public function exportBulanan(Request $request)
    {
        $bulan = $request->input('bulan', now()->format('Y-m'));
        $start = Carbon::createFromFormat('Y-m', $bulan)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $data = $this->susun($bulan, $start, $end);

        return $this->unduh($data['rows'], 'rekap-bulanan-'.$bulan.'.csv');
    }

    public function exportSemester(Request $request)
    {
        $tahun = (int) $request->input('tahun', now()->year);
        $semester = (int) $request->input('semester', now()->month <= 6 ? 1 : 2);

        if ($semester === 1) {
            $start = Carbon::create($tahun, 7, 1)->startOfDay();
            $end = Carbon::create($tahun, 12, 31)->endOfDay();
        } else {
            $start = Carbon::create($tahun, 1, 1)->startOfDay();
            $end = Carbon::create($tahun, 6, 30)->endOfDay();
        }

        $data = $this->susun($tahun.' / Semester '.$semester, $start, $end);

        return $this->unduh($data['rows'], 'rekap-semester-'.$tahun.'-'.$semester.'.csv');
    }

    private function unduh($rows, string $filename)
    {
        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, ['Nama', 'NIS', 'Kelas', 'Hadir', 'Terlambat', 'Pulang', 'Persentase']);
        foreach ($rows as $r) {
            fputcsv($handle, [
                $r['siswa']->nama,
                $r['siswa']->nis,
                $r['siswa']->kelas?->nama_kelas,
                $r['hadir_hari'],
                $r['terlambat'],
                $r['pulang'],
                $r['persen'].'%',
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

    private function susun(string $label, Carbon $start, Carbon $end): array
    {
        $presensi = Presensi::query()
            ->with(['siswa.kelas'])
            ->whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])
            ->get();

        $totalHariSekolah = $this->hariSekolah($start, $end);

        $rekap = [];

        foreach ($presensi as $p) {
            $siswa = $p->siswa;

            if (! $siswa) {
                continue;
            }

            if (! isset($rekap[$siswa->id])) {
                $rekap[$siswa->id] = [
                    'siswa' => $siswa,
                    'masuk' => 0,
                    'terlambat' => 0,
                    'pulang' => 0,
                    'hari' => [],
                ];
            }

            if ($p->jenis === 'masuk') {
                $rekap[$siswa->id]['masuk']++;
                $rekap[$siswa->id]['hari'][$p->tanggal->toDateString()] = true;

                if ($p->status === 'terlambat') {
                    $rekap[$siswa->id]['terlambat']++;
                }
            } elseif ($p->jenis === 'pulang') {
                $rekap[$siswa->id]['pulang']++;
            }
        }

        foreach (Siswa::query()->with('kelas')->orderBy('nama')->get() as $siswa) {
            if (! isset($rekap[$siswa->id])) {
                $rekap[$siswa->id] = [
                    'siswa' => $siswa,
                    'masuk' => 0,
                    'terlambat' => 0,
                    'pulang' => 0,
                    'hari' => [],
                ];
            }
        }

        $rows = collect($rekap)
            ->map(function (array $r) use ($totalHariSekolah): array {
                $hadirHari = count($r['hari']);
                $r['hadir_hari'] = $hadirHari;
                $r['persen'] = $totalHariSekolah > 0
                    ? round($hadirHari / $totalHariSekolah * 100, 1)
                    : 0;

                return $r;
            })
            ->sortBy(fn (array $r) => $r['siswa']->nama)
            ->values();

        return [
            'label' => $label,
            'start' => $start,
            'end' => $end,
            'rows' => $rows,
            'totalHariSekolah' => $totalHariSekolah,
        ];
    }

    private function hariSekolah(Carbon $start, Carbon $end): int
    {
        $total = 0;

        for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
            if ($d->isWeekday()) {
                $total++;
            }
        }

        return $total;
    }
}