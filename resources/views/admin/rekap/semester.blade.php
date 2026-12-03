@extends('layouts.app')

@section('title', 'Rekap Semester - Admin')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Administrasi sekolah</p>
        <h1>Rekap presensi semester</h1>
        <p class="muted">{{ $label }} &middot; {{ $totalHariSekolah }} hari sekolah</p>
    </div>
    <a class="btn secondary" href="{{ route('admin.rekap.bulanan', ['bulan' => $start->format('Y-m')]) }}">Rekap bulanan</a>
    <a class="btn" href="{{ route('admin.rekap.semester.export', ['tahun' => $tahun, 'semester' => $semester]) }}">Export CSV</a>
</div>

<div class="card">
    <div class="section-title"><h2>Pilih semester</h2></div>
    <form method="GET" action="{{ route('admin.rekap.semester') }}" class="grid">
        <div>
            <label for="tahun">Tahun</label>
            <input type="number" id="tahun" name="tahun" value="{{ $tahun }}" min="2000" max="2100">
        </div>
        <div>
            <label for="semester">Semester</label>
            <select id="semester" name="semester">
                <option value="1" @selected($semester == 1)>Semester 1 (Juli - Desember)</option>
                <option value="2" @selected($semester == 2)>Semester 2 (Januari - Juni)</option>
            </select>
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