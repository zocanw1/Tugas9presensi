@extends('layouts.app')

@section('title', 'Pantau Gerbang Selatan - RFID')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Gerbang Selatan</p>
        <h1>Presensi hari ini</h1>
        <p class="muted" id="server-time" aria-live="polite">Memuat waktu server...</p>
    </div>
    <span class="live-indicator">Pembaruan otomatis</span>
    <a class="btn secondary" href="{{ route('pantau') }}">Semua gerbang</a>
</div>

<div class="grid" style="margin:0 0 22px">
    <div class="stat"><div class="num" id="total-hari-ini">0</div><div class="muted">Total tap hari ini</div></div>
</div>

<div class="terkini" style="margin:0 0 22px;text-align:center">
    <p class="eyebrow">Tap terakhir</p>
    <div id="terkini-nama" style="font-size:42px;font-weight:700;letter-spacing:-.05em;color:var(--ink);line-height:1.1">-</div>
    <p id="terkini-info" class="muted" style="margin-top:6px">Belum ada tap.</p>
</div>

<div class="card">
    <div class="section-title"><h2>Aktivitas terbaru</h2><span class="muted">30 catatan terakhir</span></div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Tanggal</th><th>Waktu</th><th>Nama</th><th>NIS</th><th>Kelas</th><th>Jenis</th><th>Status</th></tr>
            </thead>
            <tbody id="presensi-body">
                <tr><td colspan="7" class="muted">Memuat data...</td></tr>
            </tbody>
        </table>
    </div>
</div>

<p class="muted">Data diperbarui setiap detik.</p>

@push('head')
<script>
    let terakhirWaktu = null;

    async function load() {
        try {
            const res = await fetch('{{ route('pantau.data') }}?gerbang=SEL', { headers: { 'Accept': 'application/json' } });
            if (!res.ok) throw new Error('Request gagal');
            const data = await res.json();

            document.getElementById('server-time').textContent = 'Waktu server: ' + data.waktu_server;
            document.getElementById('total-hari-ini').textContent = data.total_hari_ini;

            const nama = document.getElementById('terkini-nama');
            const info = document.getElementById('terkini-info');
            const waktuBaru = data.terakhir ? data.terakhir.waktu : null;

            if (waktuBaru !== terakhirWaktu) {
                terakhirWaktu = waktuBaru;

                if (data.terakhir) {
                    nama.textContent = data.terakhir.nama;
                    info.textContent = data.terakhir.waktu + ' · ' + data.terakhir.jenis;
                } else {
                    nama.textContent = '-';
                    info.textContent = 'Belum ada tap.';
                }

                const body = document.getElementById('presensi-body');
                if (!data.presensi.length) {
                    const row = document.createElement('tr');
                    const cell = document.createElement('td');
                    cell.colSpan = 7;
                    cell.className = 'muted';
                    cell.textContent = 'Belum ada presensi hari ini.';
                    row.append(cell);
                    body.replaceChildren(row);
                } else {
                    body.replaceChildren(...data.presensi.map(function (p) {
                        const row = document.createElement('tr');
                        [p.tanggal, p.waktu, p.nama, p.nis, p.kelas, p.jenis].forEach(function (value) {
                            const cell = document.createElement('td');
                            cell.textContent = value || '-';
                            row.append(cell);
                        });
                        const statusCell = document.createElement('td');
                        const badge = document.createElement('span');
                        badge.className = 'badge ' + (p.status || '');
                        badge.textContent = p.status || '-';
                        statusCell.append(badge);
                        row.append(statusCell);
                        return row;
                    }));
                }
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