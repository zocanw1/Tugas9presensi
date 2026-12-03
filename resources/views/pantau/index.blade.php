@extends('layouts.app')

@section('title', 'Pantau Presensi - RFID')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Catatan gerbang</p>
        <h1>Pantau presensi</h1>
        <p class="muted" id="server-time" aria-live="polite">Memuat waktu server...</p>
    </div>
    <span class="live-indicator">Pembaruan otomatis</span>
</div>

<div class="grid">
    <div class="card">
        <p class="eyebrow">Gerbang Selatan</p>
        <div id="total-selatan" style="font-size:30px;font-weight:620;letter-spacing:-.05em;line-height:1.1">0</div>
        <p class="muted">Total tap hari ini</p>
        <p id="terakhir-selatan" class="muted">Belum ada tap.</p>
        <a class="btn secondary" href="{{ route('pantau.selatan') }}">Buka pantau selatan</a>
    </div>

    <div class="card">
        <p class="eyebrow">Gerbang Utara</p>
        <div id="total-utara" style="font-size:30px;font-weight:620;letter-spacing:-.05em;line-height:1.1">0</div>
        <p class="muted">Total tap hari ini</p>
        <p id="terakhir-utara" class="muted">Belum ada tap.</p>
        <a class="btn secondary" href="{{ route('pantau.utara') }}">Buka pantau utara</a>
    </div>
</div>

<p class="muted">Riwayat presensi ditampilkan terpisah di halaman masing-masing gerbang. <a href="{{ route('simulasi') }}">Buka simulasi tap</a></p>

@push('head')
<script>
    let terakhirWaktu = null;

    function totalGerbang(data, nama) {
        const g = (data.per_gerbang || []).find(function (x) { return x.nama === nama; });
        return g ? g.total : 0;
    }

    function tapTerakhir(data, nama) {
        const p = (data.presensi || []).find(function (x) { return x.gerbang === nama; });
        return p || null;
    }

    async function load() {
        try {
            const res = await fetch('{{ route('pantau.data') }}', { headers: { 'Accept': 'application/json' } });
            if (!res.ok) throw new Error('Request gagal');
            const data = await res.json();

            document.getElementById('server-time').textContent = 'Waktu server: ' + data.waktu_server;

            const waktuBaru = data.terakhir ? data.terakhir.waktu : null;

            if (waktuBaru !== terakhirWaktu) {
                terakhirWaktu = waktuBaru;

                document.getElementById('total-selatan').textContent = totalGerbang(data, 'Gerbang Selatan');
                document.getElementById('total-utara').textContent = totalGerbang(data, 'Gerbang Utara');

                const s = tapTerakhir(data, 'Gerbang Selatan');
                const u = tapTerakhir(data, 'Gerbang Utara');

                document.getElementById('terakhir-selatan').textContent = s
                    ? s.nama + ' · ' + s.waktu
                    : 'Belum ada tap.';
                document.getElementById('terakhir-utara').textContent = u
                    ? u.nama + ' · ' + u.waktu
                    : 'Belum ada tap.';
            }
        } catch (e) {
            document.getElementById('server-time').textContent = 'Gagal memuat data.';
        }
    }

    load();
    setInterval(load, 1000);
</script>
@endpush
@endsection