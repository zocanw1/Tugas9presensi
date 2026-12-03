@extends('layouts.app')

@section('title', 'Rekap Bulanan - Admin')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Administrasi sekolah</p>
        <h1>Rekap presensi bulanan</h1>
        <p class="muted">{{ $label }} &middot; {{ $totalHariSekolah }} hari sekolah</p>
    </div>
    <a class="btn secondary" href="{{ route('admin.rekap.semester', ['tahun' => $start->year]) }}">Rekap semester</a>
    <a class="btn" href="{{ route('admin.rekap.bulanan.export', ['bulan' => $bulan]) }}">Export CSV</a>
</div>

<div class="card">
    <div class="section-title"><h2>Pilih bulan</h2></div>
    <form method="GET" action="{{ route('admin.rekap.bulanan') }}" class="grid">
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
    <div class="section-title"><h2>Rekap siswa</h2><span class="muted">{{ $rows->count() }} siswa</span></div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>NIS</th>
                    <th>Kelas</th>
                    <th>Hadir</th>
                    <th>Terlambat</th>
                    <th>Pulang</th>
                    <th>Persentase</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $r)
                    <tr>
                        <td>{{ $r['siswa']->nama }}</td>
                        <td>{{ $r['siswa']->nis }}</td>
                        <td>{{ $r['siswa']->kelas?->nama_kelas ?? '-' }}</td>
                        <td>{{ $r['hadir_hari'] }}</td>
                        <td>{{ $r['terlambat'] }}</td>
                        <td>{{ $r['pulang'] }}</td>
                        <td>{{ $r['persen'] }}%</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="muted">Belum ada data siswa.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection