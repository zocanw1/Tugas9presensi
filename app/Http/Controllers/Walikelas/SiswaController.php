<?php

namespace App\Http\Controllers\Walikelas;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiswaController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $kelas = Kelas::query()
            ->where('wali_kelas_id', $user->id)
            ->with(['siswa' => fn ($q) => $q->orderBy('nama')])
            ->orderBy('nama_kelas')
            ->get();

        $daftarSiswa = $kelas
            ->flatMap(fn ($k) => $k->siswa)
            ->sortBy('nama')
            ->values();

        return view('walikelas.siswa', [
            'kelas' => $kelas,
            'daftarSiswa' => $daftarSiswa,
        ]);
    }
}