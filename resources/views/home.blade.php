@extends('layouts.app')

@section('title', 'Beranda - Presensi Siswa RFID')

@section('content')
<section class="hero">
    <div>
        <p class="eyebrow">Sistem informasi sekolah</p>
        <h1>Kehadiran tercatat, kegiatan belajar lebih tertata.</h1>
        <p>{{ $namaSekolah }} &mdash; {{ $alamatSekolah }}</p>
        <p>Presensi siswa dengan kartu RFID. Catatan kehadiran dari setiap gerbang tersimpan dan dapat dipantau oleh sekolah.</p>
        <div class="gate-list">
            <a class="btn" href="{{ route('pantau') }}">Lihat presensi hari ini</a>
            <a class="btn secondary" href="{{ route('login') }}">Masuk ke akun</a>
        </div>
    </div>
    <aside class="hero-note">
        <div class="note-number">01 / PENCATATAN HARIAN</div>
        <h2>Tap kartu saat tiba</h2>
        <p>Gunakan kartu RFID di gerbang sekolah. Waktu dan lokasi tap masuk ke catatan presensi secara otomatis.</p>
    </aside>
</section>

<section class="home-details">
    <div>
        <p class="eyebrow">Alur penggunaan</p>
        <h2>Ringkas untuk siswa, jelas untuk sekolah.</h2>
        <ol>
            <li>Siswa melakukan tap kartu di gerbang.</li>
            <li>Presensi tersimpan bersama waktu dan jenis kehadiran.</li>
            <li>Wali kelas dan admin memantau catatan sesuai aksesnya.</li>
        </ol>
    </div>
    <div>
        <p class="eyebrow">Akses cepat</p>
        <h2>Pantau tanpa menunggu rekap.</h2>
        <p>Halaman pantau menampilkan catatan terbaru hari ini. Admin dan wali kelas dapat membuka riwayat lebih lengkap setelah masuk.</p>
    </div>
</section>
@endsection
