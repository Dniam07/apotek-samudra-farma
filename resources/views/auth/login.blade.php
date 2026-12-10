@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-badge">🔒</div>
        <h1 style="margin:0 0 6px;font-size:22px;text-align:center;color:var(--forest);">Masuk ke Akun Anda</h1>
        <p style="margin:0 0 22px;font-size:13.5px;color:var(--muted);text-align:center;">
            Akses layanan konsultasi online, riwayat, atau portal staf Apotek Samudra Farma.
        </p>

        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="field">
                <label for="email">EMAIL</label>
                <input id="email" class="input" type="email" name="email" value="{{ old('email') }}" placeholder="contoh@samudrafarma.com" required autofocus>
            </div>

            <div class="field">
                <label for="password">KATA SANDI</label>
                <input id="password" class="input" type="password" name="password" placeholder="Masukkan kata sandi" required>
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;font-size:13px;color:var(--muted);">
                <label style="display:flex;align-items:center;gap:6px;margin:0;font-weight:500;">
                    <input type="checkbox" name="remember" value="1"> Ingat sesi saya
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Masuk →</button>
        </form>

        <p style="margin:18px 0 0;text-align:center;font-size:13px;color:var(--muted);">
            Belum punya akun pasien? <a href="{{ route('register') }}" style="color:var(--teal);font-weight:700;">Daftar sekarang</a>
        </p>
    </div>
</div>
@endsection
