@extends('layouts.app')

@section('title', 'Simulasi Tap RFID')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Perangkat uji</p>
        <h1>Simulasi tap RFID</h1>
        <p class="muted">Uji pencatatan tap tanpa perangkat fisik melalui <code>POST /api/tap</code>.</p>
    </div>
</div>

<div class="grid">
    <div class="card">
        <h2>Data tap</h2>
        <form id="tap-form">
            <div class="form-row">
                <label for="rfid_uid">Kartu RFID (UID)</label>
                <select id="rfid_uid" name="rfid_uid" required>
                    @foreach ($siswa as $s)
                        <option value="{{ $s->rfid_uid }}">{{ $s->rfid_uid }} &mdash; {{ $s->nama }} ({{ $s->kelas?->nama_kelas }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-row">
                <label for="gerbang_kode">Gerbang</label>
                <select id="gerbang_kode" name="gerbang_kode" required>
                    @foreach ($gerbang as $g)
                        <option value="{{ $g->kode }}">{{ $g->nama }} ({{ $g->kode }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-row">
                <label for="jenis">Jenis</label>
                <select id="jenis" name="jenis">
                    <option value="masuk">Masuk</option>
                    <option value="pulang">Pulang</option>
                </select>
            </div>
            <button class="btn" type="submit">Kirim Tap</button>
        </form>
    </div>

    <div class="card">
        <h2>Respons sistem</h2>
        <div id="hasil" class="muted">Belum ada tap.</div>
    </div>
</div>

@push('head')
<script>
    document.getElementById('tap-form').addEventListener('submit', async function (e) {
        e.preventDefault();
        const payload = {
            rfid_uid: document.getElementById('rfid_uid').value,
            gerbang_kode: document.getElementById('gerbang_kode').value,
            jenis: document.getElementById('jenis').value,
        };
        const hasil = document.getElementById('hasil');
        hasil.className = '';
        hasil.textContent = 'Memproses...';
        try {
            const res = await fetch('{{ route('api.tap') }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify(payload),
            });
            const data = await res.json();
            if (data.ok) {
                hasil.className = 'flash success';
                const result = document.createDocumentFragment();
                const message = document.createElement('strong');
                message.textContent = data.message;
                result.append(message);
                [
                    ['Nama', data.data.nama],
                    ['Gerbang', data.data.gerbang],
                    ['Waktu', data.data.waktu],
                    ['Status', data.data.status],
                ].filter(function (item) { return item[1]; }).forEach(function (item) {
                    result.append(document.createElement('br'), document.createTextNode(item[0] + ': ' + item[1]));
                });
                hasil.replaceChildren(result);
            } else {
                hasil.className = 'flash error';
                hasil.textContent = data.message;
            }
        } catch (err) {
            hasil.className = 'flash error';
            hasil.textContent = 'Terjadi kesalahan koneksi.';
        }
    });
</script>
@endpush
@endsection
