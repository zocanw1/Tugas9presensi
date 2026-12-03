<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class SiswaController extends Controller
{
    public function index(): View
    {
        $siswa = Siswa::query()->with(['kelas', 'user'])->orderBy('nama')->paginate(20);

        return view('admin.siswa.index', compact('siswa'));
    }

    public function create(): View
    {
        return view('admin.siswa.form', [
            'siswa' => new Siswa,
            'kelas' => Kelas::orderBy('nama_kelas')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);

        $user = User::query()->create([
            'name' => $data['nama'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'siswa',
            'is_active' => true,
        ]);

        Siswa::query()->create([
            'user_id' => $user->id,
            'nis' => $data['nis'],
            'nama' => $data['nama'],
            'kelas_id' => $data['kelas_id'],
            'rfid_uid' => $data['rfid_uid'],
        ]);

        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function edit(Siswa $siswa): View
    {
        return view('admin.siswa.form', [
            'siswa' => $siswa,
            'kelas' => Kelas::orderBy('nama_kelas')->get(),
        ]);
    }

    public function update(Request $request, Siswa $siswa): RedirectResponse
    {
        $data = $this->validateData($request, $siswa);

        $siswa->update([
            'nis' => $data['nis'],
            'nama' => $data['nama'],
            'kelas_id' => $data['kelas_id'],
            'rfid_uid' => $data['rfid_uid'],
        ]);

        if ($siswa->user) {
            $siswa->user->update([
                'name' => $data['nama'],
                'email' => $data['email'],
            ]);
        }

        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa): RedirectResponse
    {
        $siswa->user?->delete();
        $siswa->delete();

        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil dihapus.');
    }

    private function validateData(Request $request, ?Siswa $siswa = null): array
    {
        $userId = $siswa?->user_id;

        return $request->validate([
            'nis' => 'required|string|unique:siswa,nis,'.$siswa?->id,
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$userId,
            'password' => $siswa ? 'nullable|min:6' : 'required|min:6',
            'kelas_id' => 'required|exists:kelas,id',
            'rfid_uid' => 'nullable|string|unique:siswa,rfid_uid,'.$siswa?->id,
        ]);
    }
}
