@extends('layouts.app')

@section('title', 'Dashboard Siswa - Presensi RFID')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Ruang siswa</p>
        <h1>Presensi saya</h1>
        <p class="muted">Riwayat kehadiran yang tercatat melalui kartu RFID.</p>
    </div>
    <span class="page-date">{{ now()->format('d/m/Y') }}</span>
</div>

@if ($siswa)
    <div class="profile-strip">
        <div class="profile-item"><span class="label">Nama</span><span class="value">{{ $siswa->nama }}</span></div>
        <div class="profile-item"><span class="label">NIS</span><span class="value">{{ $siswa->nis }}</span></div>
        <div class="profile-item"><span class="label">Kelas</span><span class="value">{{ $siswa->kelas?->nama_kelas ?? '-' }}</span></div>
        <div class="profile-item"><span class="label">Kartu RFID</span><span class="value">{{ $siswa->rfid_uid }}</span></div>
    </div>
@else
    <div class="card"><div class="muted">Data siswa tidak ditemukan.</div></div>
@endif

<div class="grid" style="margin-bottom:22px">
    <div class="stat"><div class="num">{{ $stats['hadir'] }}</div><div class="muted">Tap masuk</div></div>
    <div class="stat"><div class="num">{{ $stats['hari'] }}</div><div class="muted">Hari hadir</div></div>
    <div class="stat"><div class="num">{{ $stats['terlambat'] }}</div><div class="muted">Terlambat</div></div>
    <div class="stat"><div class="num">{{ $stats['pulang'] }}</div><div class="muted">Tap pulang</div></div>
</div>

<div class="card">
    <div class="section-title"><h2>Filter bulan</h2></div>
    <form method="GET" action="{{ route('siswa.dashboard') }}" class="grid">
        <div>
            <label for="bulan">Bulan</label>
            <input type="month" id="bulan" name="bulan" value="{{ $bulan }}">
        </div>
        <div style="display:flex;align-items:end">
            <button class="btn" type="submit">Tampilkan</button>
        </div>
    </form>
</div>

<div class="card">
    <div class="section-title"><h2>Riwayat kehadiran</h2><span class="muted">Terbaru lebih dulu</span></div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Tanggal</th><th>Waktu</th><th>Gerbang</th><th>Jenis</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse ($presensi as $p)
                    <tr>
                        <td>{{ $p->tanggal?->format('d M Y') }}</td>
                        <td>{{ $p->waktu?->format('H:i:s') }}</td>
                        <td>{{ $p->gerbang?->nama }}</td>
                        <td>{{ $p->jenis }}</td>
                        <td><span class="badge {{ $p->status }}">{{ $p->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="muted">Belum ada riwayat presensi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $presensi->links() }}</div>
</div>
@endsection