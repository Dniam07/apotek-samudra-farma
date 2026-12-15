@extends('layouts.app')

@section('title', 'Masuk Akun')

@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-avatar" aria-hidden="true">
            <i data-lucide="user"></i>
        </div>
        <h1 style="margin:0 0 6px;font-size:22px;text-align:center;color:var(--ink);">Masuk ke Samudra Farma</h1>
        <p style="margin:0;font-size:13.5px;color:var(--muted);text-align:center;">
            Masuk dengan akun terdaftar untuk mengakses konsultasi online pasien, panel apoteker, atau dashboard admin.
        </p>
        <div class="auth-divider"></div>

        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="field">
                <label for="email">ALAMAT EMAIL</label>
                <input id="email" class="input" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                @error('email')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="password">KATA SANDI (PASSWORD)</label>
                <div class="input-group">
                    <input id="password" class="input" type="password" name="password" placeholder="Masukkan kata sandi" required style="padding-right:92px;">
                    <button type="button" class="input-toggle" onclick="const p=document.getElementById('password'); const s=p.type==='password'; p.type=s?'text':'password'; this.textContent=s?'Sembunyikan':'Tampilkan';">Tampilkan</button>
                </div>
                @error('password')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;font-size:13px;color:var(--muted);">
                <label style="display:flex;align-items:center;gap:6px;margin:0;font-weight:500;">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))> Ingat sesi login
                </label>
                <button type="button" data-modal-open="modal-forgot-pw" style="background:none;border:none;color:var(--teal);font-weight:700;cursor:pointer;padding:0;">
                    Lupa Kata Sandi?
                </button>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                Masuk
                <i data-lucide="arrow-right"></i>
            </button>
        </form>

        <p style="margin:18px 0 0;text-align:center;font-size:13px;color:var(--muted);">
            Belum punya akun pasien? <a href="{{ route('register') }}" style="color:var(--teal);font-weight:700;">Daftar akun pasien</a>
        </p>
    </div>
</div>

{{-- Modal Lupa Kata Sandi --}}
<div class="modal-backdrop" id="modal-forgot-pw" role="dialog" aria-modal="true">
    <div class="modal-box">
        <h3>Reset Kata Sandi</h3>
        <p class="modal-sub">Masukkan email terdaftar Anda untuk menerima bantuan pemulihan kata sandi dari Apotek Samudra Farma.</p>
        <div class="field">
            <label for="reset_email">EMAIL TERDAFTAR</label>
            <input id="reset_email" type="email" class="input" placeholder="nama@email.com">
        </div>
        <div class="modal-actions">
            <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
            <button type="button" class="btn btn-primary" data-modal-close>Kirim Permintaan</button>
        </div>
    </div>
</div>
@endsection
