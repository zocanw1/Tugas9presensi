@extends('layouts.app')

@section('title', 'Siswa Kelas Saya - Wali Kelas')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Ruang wali kelas</p>
        <h1>Siswa kelas saya</h1>
        <p class="muted">Daftar siswa pada kelas yang Anda ampu.</p>
    </div>
    <a class="btn secondary" href="{{ route('walikelas.dashboard') }}">Riwayat presensi</a>
</div>

<div class="card">
    <div class="section-title"><h2>Kelas yang diampu</h2></div>
    <div class="gate-list" style="margin-top:0">
        @forelse ($kelas as $k)
            <span class="badge">{{ $k->nama_kelas }} · {{ $k->siswa->count() }} siswa</span>
        @empty
            <span class="muted">Anda belum ditugaskan sebagai wali kelas.</span>
        @endforelse
    </div>
</div>

<div class="card">
    <div class="section-title"><h2>Daftar siswa</h2><span class="muted">{{ $daftarSiswa->count() }} siswa</span></div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Nama</th><th>NIS</th><th>Kelas</th><th>Kartu RFID</th></tr>
            </thead>
            <tbody>
                @forelse ($daftarSiswa as $s)
                    <tr>
                        <td>{{ $s->nama }}</td>
                        <td>{{ $s->nis }}</td>
                        <td>{{ $s->kelas?->nama_kelas ?? '-' }}</td>
                        <td>
                            @if ($s->rfid_uid)
                                <span class="mono">{{ $s->rfid_uid }}</span>
                            @else
                                <span class="muted">Belum terdaftar</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="muted">Belum ada siswa pada kelas Anda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection