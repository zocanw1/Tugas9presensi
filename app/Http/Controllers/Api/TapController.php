<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Gerbang;
use App\Models\KartuPendaftaran;
use App\Models\Pengaturan;
use App\Models\Presensi;
use App\Models\Siswa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TapController extends Controller
{
    /**
     * Endpoint yang dipanggil oleh perangkat RFID / simulator.
     * POST /api/tap  { rfid_uid, gerbang_kode, jenis? }
     */
    public function tap(Request $request): JsonResponse
    {
        $data = $request->validate([
            'rfid_uid' => ['required', 'string'],
            'gerbang_kode' => ['required', 'string'],
            'jenis' => ['sometimes', 'in:masuk,pulang'],
        ]);

        $jenis = $data['jenis'] ?? Pengaturan::get('mode_presensi', 'masuk');

        $now = Carbon::now();

        $pendaftaran = KartuPendaftaran::query()
            ->where('status', 'menunggu')
            ->where('expires_at', '>', $now)
            ->orderByDesc('id')
            ->first();

        if ($pendaftaran) {
            return $this->daftarkanKartu($pendaftaran, $data['rfid_uid']);
        }

        $siswa = Siswa::query()->where('rfid_uid', $data['rfid_uid'])->first();
        if (! $siswa) {
            return response()->json([
                'ok' => false,
                'message' => 'Kartu RFID tidak terdaftar.',
            ], 404);
        }

        $gerbang = $this->cariGerbang($data['gerbang_kode']);
        if (! $gerbang) {
            return response()->json([
                'ok' => false,
                'message' => 'Gerbang tidak valid atau tidak aktif.',
            ], 422);
        }

        $existing = Presensi::query()
            ->where('siswa_id', $siswa->id)
            ->whereDate('tanggal', $now->toDateString())
            ->where('jenis', $jenis)
            ->first();

        if ($existing) {
            return response()->json([
                'ok' => true,
                'message' => 'Sudah melakukan presensi '.$jenis.' hari ini.',
                'data' => [
                    'nama' => $siswa->nama,
                    'gerbang' => $existing->gerbang?->nama,
                    'waktu' => $existing->waktu?->format('H:i:s'),
                    'status' => $existing->status,
                ],
            ]);
        }

        $status = 'hadir';
        if ($jenis === 'masuk') {
            $jamMasuk = Carbon::createFromTimeString(Pengaturan::get('jam_masuk', '07:00'));
            $toleransi = (int) Pengaturan::get('toleransi_menit', 15);
            $batas = $jamMasuk->copy()->addMinutes($toleransi);
            $status = $now->greaterThan($batas) ? 'terlambat' : 'hadir';
        } else {
            $status = 'pulang';
        }

        $presensi = Presensi::query()->create([
            'siswa_id' => $siswa->id,
            'gerbang_id' => $gerbang->id,
            'tanggal' => $now->toDateString(),
            'waktu' => $now,
            'jenis' => $jenis,
            'status' => $status,
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Presensi berhasil dicatat.',
            'data' => [
                'nama' => $siswa->nama,
                'nis' => $siswa->nis,
                'gerbang' => $gerbang->nama,
                'waktu' => $presensi->waktu->format('H:i:s'),
                'jenis' => $jenis,
                'status' => $status,
            ],
        ], 201);
    }

    private function cariGerbang(string $input): ?Gerbang
    {
        $cari = $this->normalisasi($input);

        if ($cari === '') {
            return null;
        }

        foreach (Gerbang::query()->where('is_active', true)->get() as $gerbang) {
            $kode = $this->normalisasi($gerbang->kode);
            $nama = $this->normalisasi($gerbang->nama);

            if ($kode === $cari || $nama === $cari) {
                return $gerbang;
            }

            if (str_ends_with($nama, $cari) || str_ends_with($cari, $kode)) {
                return $gerbang;
            }
        }

        return null;
    }

    private function normalisasi(string $value): string
    {
        return preg_replace('/[^a-z0-9]/', '', strtolower($value));
    }

    private function daftarkanKartu(KartuPendaftaran $pendaftaran, string $uid): JsonResponse
    {
        $siswa = $pendaftaran->siswa;

        if (! $siswa) {
            $pendaftaran->update(['status' => 'gagal']);

            return response()->json([
                'ok' => false,
                'message' => 'Siswa tidak ditemukan.',
            ], 404);
        }

        $terpakai = Siswa::query()
            ->where('rfid_uid', $uid)
            ->where('id', '!=', $siswa->id)
            ->first();

        if ($terpakai) {
            $pendaftaran->update(['status' => 'gagal']);

            return response()->json([
                'ok' => false,
                'message' => 'Kartu sudah terdaftar pada '.$terpakai->nama.'.',
            ], 409);
        }

        $siswa->update(['rfid_uid' => $uid]);
        $pendaftaran->update([
            'status' => 'selesai',
            'uid' => $uid,
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Kartu berhasil didaftarkan untuk '.$siswa->nama.'.',
            'data' => [
                'nama' => $siswa->nama,
                'nis' => $siswa->nis,
                'rfid_uid' => $uid,
            ],
        ]);
    }
}
