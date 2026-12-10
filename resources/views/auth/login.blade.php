@extends('layouts.app')

@section('title', 'Portal Masuk Apoteker & Admin')

@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-avatar" aria-hidden="true">
            <i data-lucide="user"></i>
        </div>
        <h1 style="margin:0 0 6px;font-size:22px;text-align:center;color:var(--ink);">Portal Masuk Apoteker &amp; Admin</h1>
        <p style="margin:0;font-size:13.5px;color:var(--muted);text-align:center;">
            Masukkan kredensial terdaftar untuk mengelola antrean konsultasi pasien, stok obat, atau riwayat Anda.
        </p>
        <div class="auth-divider"></div>

        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="field">
                <label for="email">ID APOTEKER / EMAIL RESMI</label>
                <input id="email" class="input" type="email" name="email" value="{{ old('email', 'admin@samudrafarma.com') }}" placeholder="contoh@samudrafarma.com" required autofocus>
            </div>

            <div class="field">
                <label for="password">KATA SANDI (PASSWORD)</label>
                <div class="input-group">
                    <input id="password" class="input" type="password" name="password" value="password123" placeholder="Masukkan kata sandi" required style="padding-right:92px;">
                    <button type="button" class="input-toggle" onclick="const p=document.getElementById('password'); const s=p.type==='password'; p.type=s?'text':'password'; this.textContent=s?'Sembunyikan':'Tampilkan';">Tampilkan</button>
                </div>
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;font-size:13px;color:var(--muted);">
                <label style="display:flex;align-items:center;gap:6px;margin:0;font-weight:500;">
                    <input type="checkbox" name="remember" value="1" checked> Ingat sesi selama 8 jam
                </label>
                <button type="button" data-modal-open="modal-forgot-pw" style="background:none;border:none;color:var(--teal);font-weight:700;cursor:pointer;padding:0;">
                    Lupa Kata Sandi?
                </button>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                Masuk ke Dashboard Admin
                <i data-lucide="arrow-right"></i>
            </button>
        </form>

        <p style="margin:18px 0 0;text-align:center;font-size:13px;color:var(--muted);">
            Pasien baru? <a href="{{ route('register') }}" style="color:var(--teal);font-weight:700;">Daftar akun pasien</a>
        </p>
    </div>
</div>

{{-- Modal Lupa Kata Sandi (Matches Figma 150:324) --}}
<div class="modal-backdrop" id="modal-forgot-pw" role="dialog" aria-modal="true">
    <div class="modal-box">
        <h3>Reset Kata Sandi Staf</h3>
        <p class="modal-sub">Masukkan email resmi staf Apotek Samudra Farma untuk menerima tautan pemulihan kata sandi.</p>
        <div class="field">
            <label for="reset_email">EMAIL STAF TERDAFTAR</label>
            <input id="reset_email" type="email" class="input" placeholder="apt.budisantoso@samudrafarma.com">
        </div>
        <div class="modal-actions">
            <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
            <button type="button" class="btn btn-primary" data-modal-close>Kirim Tautan Reset</button>
        </div>
    </div>
</div>
@endsection
