@extends('layouts.app')

@section('title', ($siswa->exists ? 'Edit' : 'Tambah') . ' Siswa - Admin')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Administrasi sekolah</p>
        <h1>{{ $siswa->exists ? 'Edit data siswa' : 'Tambah siswa' }}</h1>
        <p class="muted">Identitas ini digunakan untuk menghubungkan siswa dengan catatan presensi.</p>
    </div>
</div>

<form method="POST" action="{{ $siswa->exists ? route('admin.siswa.update', $siswa) : route('admin.siswa.store') }}" class="card" style="max-width:520px">
    @csrf
    @if ($siswa->exists)
        @method('PUT')
    @endif

    <div class="form-row">
        <label for="nis">NIS</label>
        <input id="nis" type="text" name="nis" value="{{ old('nis', $siswa->nis) }}" required>
    </div>
    <div class="form-row">
        <label for="nama">Nama</label>
        <input id="nama" type="text" name="nama" value="{{ old('nama', $siswa->nama) }}" required>
    </div>
    <div class="form-row">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $siswa->user?->email) }}" required>
    </div>
    <div class="form-row">
        <label for="password">Kata Sandi {{ $siswa->exists ? '(kosongkan jika tidak diubah)' : '' }}</label>
        <input id="password" type="password" name="password" {{ $siswa->exists ? '' : 'required' }}>
    </div>
    <div class="form-row">
        <label for="kelas_id">Kelas</label>
        <select id="kelas_id" name="kelas_id" required>
            @foreach ($kelas as $k)
                <option value="{{ $k->id }}" @selected(old('kelas_id', $siswa->kelas_id) == $k->id)>{{ $k->nama_kelas }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-row">
        <label for="rfid_uid">RFID UID</label>
        <input id="rfid_uid" type="text" name="rfid_uid" value="{{ old('rfid_uid', $siswa->rfid_uid) }}" required>
    </div>

    <button class="btn" type="submit">Simpan</button>
    <a class="btn secondary" href="{{ route('admin.siswa.index') }}">Batal</a>
</form>
@endsection
