@extends('layouts.app')

@section('title', 'Daftar Akun Pasien')

@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-avatar" aria-hidden="true">
            <i data-lucide="user-plus"></i>
        </div>
        <h1 style="margin:0 0 6px;font-size:22px;text-align:center;color:var(--ink);">Daftar Akun Pasien</h1>
        <p style="margin:0;font-size:13.5px;color:var(--muted);text-align:center;">
            Buat akun untuk mengajukan konsultasi online &amp; menyimpan riwayat konsultasi Anda.
        </p>
        <div class="auth-divider"></div>

        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <div class="field">
                <label for="name">NAMA LENGKAP</label>
                <input id="name" class="input" type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap Anda" required autofocus>
                @error('name')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="email">EMAIL</label>
                <input id="email" class="input" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
                @error('email')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="phone">NOMOR WHATSAPP (OPSIONAL)</label>
                <input id="phone" class="input" type="text" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
                @error('phone')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="password">KATA SANDI</label>
                <input id="password" class="input" type="password" name="password" placeholder="Minimal 8 karakter" required>
                @error('password')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="password_confirmation">KONFIRMASI KATA SANDI</label>
                <input id="password_confirmation" class="input" type="password" name="password_confirmation" placeholder="Ulangi kata sandi" required>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                Daftar Sekarang
                <i data-lucide="arrow-right"></i>
            </button>
        </form>

        <p style="margin:18px 0 0;text-align:center;font-size:13px;color:var(--muted);">
            Sudah punya akun? <a href="{{ route('login') }}" style="color:var(--teal);font-weight:700;">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection
