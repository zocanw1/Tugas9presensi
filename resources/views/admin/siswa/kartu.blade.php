@extends('layouts.app')

@section('title', 'Daftarkan Kartu - Admin')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Administrasi sekolah</p>
        <h1>Daftarkan kartu</h1>
        <p class="muted">Sistem menunggu tap kartu pada reader RFID.</p>
    </div>
    <a class="btn secondary" href="{{ route('admin.siswa.index') }}">Kembali</a>
</div>

<div class="card">
    <div class="profile-strip" style="margin-bottom:0">
        <div class="profile-item"><span class="label">Nama</span><span class="value">{{ $siswa->nama }}</span></div>
        <div class="profile-item"><span class="label">NIS</span><span class="value">{{ $siswa->nis }}</span></div>
        <div class="profile-item"><span class="label">Kelas</span><span class="value">{{ $siswa->kelas?->nama_kelas ?? '-' }}</span></div>
        <div class="profile-item"><span class="label">Kartu saat ini</span><span class="value">{{ $siswa->rfid_uid ?? 'Belum terdaftar' }}</span></div>
    </div>
</div>

<div class="card" id="kartu-status" data-status="{{ $pendaftaran?->status ?? 'kosong' }}">
    <div class="section-title"><h2 id="status-judul">Menunggu kartu</h2><span class="live-indicator">Pembaruan otomatis</span></div>
    <p class="muted" id="status-teks">Tempelkan kartu RFID ke reader. Kartu yang tap saat ini akan didaftarkan ke siswa di atas.</p>
    <p class="mono" id="status-uid" style="display:none"></p>

    <div style="display:flex;gap:9px;flex-wrap:wrap;margin-top:16px">
        <form method="POST" action="{{ route('admin.siswa.kartu.daftar', $siswa) }}" id="form-ulangi" style="display:none">
            @csrf
            <button class="btn" type="submit">Ulangi pendaftaran</button>
        </form>
        <form method="POST" action="{{ route('admin.siswa.kartu.batal', $siswa) }}">
            @csrf
            @method('DELETE')
            <button class="btn secondary" type="submit">Batalkan</button>
        </form>
    </div>
</div>

@push('head')
<script>
    (function () {
        var panel = document.getElementById('kartu-status');
        var judul = document.getElementById('status-judul');
        var teks = document.getElementById('status-teks');
        var uidEl = document.getElementById('status-uid');
        var ulangi = document.getElementById('form-ulangi');
        var url = '{{ route('admin.siswa.kartu.status', $siswa) }}';

        function tampilkan(data) {
            if (data.status === 'selesai') {
                judul.textContent = 'Kartu berhasil didaftarkan';
                teks.textContent = 'Kartu ' + data.uid + ' sudah terhubung ke ' + data.siswa + '.';
                uidEl.style.display = 'none';
                ulangi.style.display = 'inline-flex';
            } else if (data.status === 'dibatalkan') {
                judul.textContent = 'Pendaftaran dibatalkan';
                teks.textContent = 'Tidak ada kartu yang didaftarkan.';
                ulangi.style.display = 'inline-flex';
            } else if (data.status === 'kedaluwarsa') {
                judul.textContent = 'Waktu pendaftaran habis';
                teks.textContent = 'Tidak ada tap kartu dalam 2 menit. Ulangi pendaftaran untuk mencoba lagi.';
                ulangi.style.display = 'inline-flex';
            } else if (data.status === 'menunggu') {
                judul.textContent = 'Menunggu kartu';
                teks.textContent = 'Tempelkan kartu RFID ke reader. Kartu yang tap saat ini akan didaftarkan ke siswa di atas.';
                ulangi.style.display = 'none';
            }
        }

        function perbarui() {
            fetch(url, { headers: { 'Accept': 'application/json' } })
                .then(function (res) { return res.json(); })
                .then(tampilkan)
                .catch(function () {});
        }

        tampilkan({ status: panel.dataset.status, uid: null, siswa: '{{ $siswa->nama }}' });
        setInterval(perbarui, 2000);
    })();
</script>
@endpush
@endsection