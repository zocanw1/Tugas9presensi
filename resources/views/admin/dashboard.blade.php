@extends('layouts.app')

@section('title', 'Dashboard Admin - Presensi RFID')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Administrasi sekolah</p>
        <h1>Pemantauan presensi</h1>
        <p class="muted">Ringkasan kehadiran siswa dan catatan kartu RFID.</p>
    </div>
    <span class="page-date">{{ \Illuminate\Support\Carbon::parse($tanggal)->format('d/m/Y') }}</span>
</div>

<div class="card">
    <div class="section-title"><div><h2>Sakelar mode presensi</h2><p class="muted">Tanggal {{ \Illuminate\Support\Carbon::parse($tanggal)->format('d/m/Y') }} &middot; Perangkat hanya membaca kartu. Mode di sini yang menentukan tap tercatat sebagai datang atau pulang.</p></div><span class="badge">{{ \Illuminate\Support\Carbon::parse($tanggal)->format('d/m/Y') }}</span></div>
    <div class="gate-list" style="margin-top:0">
        <form method="POST" action="{{ route('admin.mode.update') }}">
            @csrf
            <input type="hidden" name="mode" value="masuk">
            <button class="btn {{ $modePresensi === 'masuk' ? '' : 'secondary' }}" type="submit" @disabled($modePresensi === 'masuk')>Mode Datang</button>
        </form>
        <form method="POST" action="{{ route('admin.mode.update') }}">
            @csrf
            <input type="hidden" name="mode" value="pulang">
            <button class="btn {{ $modePresensi === 'pulang' ? '' : 'secondary' }}" type="submit" @disabled($modePresensi === 'pulang')>Mode Pulang</button>
        </form>
        <span class="badge {{ $modePresensi === 'masuk' ? 'hadir' : 'pulang' }}">Aktif: {{ $modePresensi === 'masuk' ? 'Datang' : 'Pulang' }}</span>
    </div>
</div>

<div class="grid" style="margin-bottom:22px">
    <div class="stat"><div class="num">{{ $stats['totalSiswa'] }}</div><div class="muted">Total Siswa</div></div>
    <div class="stat"><div class="num">{{ $stats['hadir'] }}</div><div class="muted">Hadir</div></div>
    <div class="stat"><div class="num">{{ $stats['terlambat'] }}</div><div class="muted">Terlambat</div></div>
    <div class="stat"><div class="num">{{ $stats['tidakHadir'] }}</div><div class="muted">Tidak Hadir</div></div>
</div>

<div class="card">
    <div class="section-title"><h2>Filter catatan</h2></div>
    <form method="GET" action="{{ route('admin.dashboard') }}" class="grid">
        <div>
            <label for="tanggal">Tanggal</label>
            <input type="date" id="tanggal" name="tanggal" value="{{ $tanggal }}">
        </div>
        <div>
            <label for="gerbang_id">Gerbang</label>
            <select id="gerbang_id" name="gerbang_id">
                <option value="">Semua Gerbang</option>
                @foreach ($gerbang as $g)
                    <option value="{{ $g->id }}" @selected($gerbangId == $g->id)>{{ $g->nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="kelas_id">Kelas</label>
            <select id="kelas_id" name="kelas_id">
                <option value="">Semua Kelas</option>
                @foreach ($kelas as $k)
                    <option value="{{ $k->id }}" @selected($kelasId == $k->id)>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
        </div>
        <div style="display:flex;align-items:end;gap:8px">
            <button class="btn" type="submit">Filter</button>
            <a class="btn secondary" href="{{ route('admin.export', ['tanggal' => $tanggal]) }}">Export CSV</a>
        </div>
    </form>
</div>

<div class="card">
    <div class="section-title"><h2>Data presensi</h2><span class="muted">{{ $presensi->total() }} catatan</span></div>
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
                    <tr><td colspan="8" class="muted">Tidak ada data presensi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $presensi->links() }}</div>
</div>

<div class="card">
    <div class="section-title"><div><h2>Data siswa dan kartu</h2><p class="muted">Kelola identitas siswa serta UID kartu RFID.</p></div><a class="btn secondary" href="{{ route('admin.siswa.index') }}">Buka data siswa</a></div>
</div>

<div class="card">
    <div class="section-title"><div><h2>Rekap presensi</h2><p class="muted">Ringkasan kehadiran per periode untuk pelaporan.</p></div></div>
    <div class="gate-list" style="margin-top:0">
        <a class="btn secondary" href="{{ route('admin.rekap.bulanan') }}">Rekap bulanan</a>
        <a class="btn secondary" href="{{ route('admin.rekap.semester') }}">Rekap semester</a>
    </div>
</div>
@endsection
