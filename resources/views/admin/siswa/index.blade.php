@extends('layouts.app')

@section('title', 'Kelola Siswa - Admin')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Administrasi sekolah</p>
        <h1>Data siswa</h1>
        <p class="muted">Kelola identitas siswa dan kartu RFID terdaftar.</p>
    </div>
    <a class="btn" href="{{ route('admin.siswa.create') }}">Tambah siswa</a>
</div>

<div class="card">
    <div class="section-title"><h2>Daftar siswa</h2><span class="muted">{{ $siswa->total() }} data</span></div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>NIS</th><th>Nama</th><th>Kelas</th><th>Kartu RFID</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($siswa as $s)
                    <tr>
                        <td>{{ $s->nis }}</td>
                        <td>{{ $s->nama }}</td>
                        <td>{{ $s->kelas?->nama_kelas }}</td>
                        <td>
                            @if ($s->rfid_uid)
                                <span class="mono">{{ $s->rfid_uid }}</span>
                            @else
                                <span class="muted">Belum terdaftar</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.siswa.edit', $s) }}">Edit</a>
                            <a href="{{ route('admin.siswa.kartu', $s) }}" style="margin-left:8px">Daftarkan kartu</a>
                            <form method="POST" action="{{ route('admin.siswa.destroy', $s) }}" style="display:inline;margin-left:8px" onsubmit="return confirm('Hapus siswa ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="border:none;background:none;color:#875a4e;cursor:pointer;padding:0;font-size:13px">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="muted">Belum ada data siswa.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $siswa->links() }}</div>
</div>
@endsection