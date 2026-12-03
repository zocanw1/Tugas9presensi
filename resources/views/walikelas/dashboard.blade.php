@extends('layouts.app')

@section('title', 'Dashboard Wali Kelas - Presensi RFID')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Ruang wali kelas</p>
        <h1>Presensi kelas</h1>
        <p class="muted">Pantau catatan kehadiran siswa di kelas yang Anda ampu.</p>
    </div>
    <span class="page-date">{{ \Illuminate\Support\Carbon::parse($tanggal)->format('d/m/Y') }}</span>
    <a class="btn secondary" href="{{ route('walikelas.siswa') }}">Daftar siswa</a>
</div>

<div class="card">
    <h2>Kelas yang diampu</h2>
    <div class="gate-list">
    @forelse ($kelas as $k)
        <span class="badge">{{ $k->nama_kelas }} &middot; {{ $k->siswa->count() }} siswa</span>
    @empty
        <div class="muted">Anda belum ditugaskan sebagai wali kelas.</div>
    @endforelse
    </div>
</div>

<div class="card">
    <div class="section-title"><h2>Filter catatan</h2></div>
    <form method="GET" action="{{ route('walikelas.dashboard') }}" class="grid">
        <div>
            <label for="tanggal">Tanggal</label>
            <input type="date" id="tanggal" name="tanggal" value="{{ $tanggal }}">
        </div>
        <div>
            <label for="siswa_id">Siswa</label>
            <select id="siswa_id" name="siswa_id">
                <option value="">Semua Siswa</option>
                @foreach ($daftarSiswa as $s)
                    <option value="{{ $s->id }}" @selected($siswaId == $s->id)>{{ $s->nama }} ({{ $s->kelas?->nama_kelas }})</option>
                @endforeach
            </select>
        </div>
        <div style="display:flex;align-items:end">
            <button class="btn" type="submit">Filter</button>
        </div>
    </form>
</div>

<div class="card">
    <div class="section-title"><h2>Riwayat presensi siswa</h2><span class="muted">{{ $presensi->total() }} catatan</span></div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Tanggal</th><th>Waktu</th><th>Nama</th><th>NIS</th><th>Kelas</th><th>Gerbang</th><th>Jenis</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse ($presensi as $p)
                    <tr>
                        <td>{{ $p->tanggal?->format('d/m/Y') }}</td>
                        <td>{{ $p->waktu?->format('H:i:s') }}</td>
                        <td>{{ $p->siswa?->nama }}</td>
                        <td>{{ $p->siswa?->nis }}</td>
                        <td>{{ $p->siswa?->kelas?->nama_kelas }}</td>
                        <td>{{ $p->gerbang?->nama }}</td>
                        <td>{{ $p->jenis }}</td>
                        <td><span class="badge {{ $p->status }}">{{ $p->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="muted">Tidak ada riwayat presensi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $presensi->links() }}</div>
</div>
@endsection
