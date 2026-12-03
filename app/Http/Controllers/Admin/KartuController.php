<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KartuPendaftaran;
use App\Models\Siswa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KartuController extends Controller
{
    public function halaman(Siswa $siswa): View
    {
        $pendaftaran = $siswa->pendaftaranTerbaru;

        return view('admin.siswa.kartu', compact('siswa', 'pendaftaran'));
    }

    public function daftar(Siswa $siswa): RedirectResponse
    {
        KartuPendaftaran::query()
            ->where('siswa_id', $siswa->id)
            ->where('status', 'menunggu')
            ->update(['status' => 'dibatalkan']);

        KartuPendaftaran::query()->create([
            'siswa_id' => $siswa->id,
            'status' => 'menunggu',
            'expires_at' => now()->addMinutes(2),
        ]);

        return redirect()
            ->route('admin.siswa.kartu', $siswa)
            ->with('success', 'Menunggu tap kartu pada reader.');
    }

    public function batal(Siswa $siswa): RedirectResponse
    {
        KartuPendaftaran::query()
            ->where('siswa_id', $siswa->id)
            ->where('status', 'menunggu')
            ->update(['status' => 'dibatalkan']);

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', 'Pendaftaran kartu dibatalkan.');
    }

    public function status(Siswa $siswa): JsonResponse
    {
        $pendaftaran = $siswa->pendaftaranTerbaru;

        if ($pendaftaran && $pendaftaran->berstatus('menunggu') && $pendaftaran->kedaluwarsa()) {
            $pendaftaran->update(['status' => 'kedaluwarsa']);

            return response()->json([
                'status' => 'kedaluwarsa',
                'uid' => null,
                'siswa' => $siswa->nama,
            ]);
        }

        return response()->json([
            'status' => $pendaftaran?->status ?? 'kosong',
            'uid' => $pendaftaran?->uid,
            'siswa' => $siswa->nama,
        ]);
    }
}