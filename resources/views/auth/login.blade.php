@extends('layouts.app')

@section('title', 'Login - Presensi RFID')

@section('content')
<div class="login-box">
    <p class="eyebrow">Presensi sekolah</p>
    <h1>Masuk ke akun</h1>
    <p class="muted">Gunakan akun siswa, admin, atau wali kelas.</p>
    <form method="POST" action="{{ route('login') }}" class="card">
        @csrf
        <div class="form-row">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>
        <div class="form-row">
            <label for="password">Kata Sandi</label>
            <input id="password" type="password" name="password" required>
        </div>
        <div class="form-row">
            <label><input type="checkbox" name="remember" value="1" style="width:auto;margin-right:6px">Ingat saya</label>
        </div>
        <button class="btn" type="submit" style="width:100%">Masuk</button>
    </form>
</div>
@endsection
