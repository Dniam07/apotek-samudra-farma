@php
    $user = auth()->user();
    $isStaff = $user?->hasRole('admin', 'apoteker') ?? false;
@endphp

@extends($isStaff ? 'layouts.admin' : 'layouts.app')

@section('title', 'Profil Saya')

@section('content')
    @if (! $isStaff)
        <div class="breadcrumb-bar">
            <div>
                <h1 style="margin:0 0 4px;font-size:24px;color:var(--forest);">Profil Akun Saya</h1>
                <p style="margin:0;font-size:13.5px;color:var(--muted);">Kelola informasi akun pasien dan keamanan kata sandi Anda.</p>
            </div>
            <a href="{{ route('consultations.index') }}" class="btn btn-outline btn-sm">
                <i data-lucide="history"></i> Riwayat Konsultasi
            </a>
        </div>
    @endif

    <div class="consult-grid">
        <section class="panel-card">
            <h2 style="margin:0 0 14px;font-size:18px;">Informasi Profil Akun</h2>
            <div class="field">
                <label>NAMA LENGKAP</label>
                <input type="text" class="input" value="{{ $user?->name ?? '' }}" readonly>
            </div>
            <div class="field">
                <label>EMAIL</label>
                <input type="email" class="input" value="{{ $user?->email ?? '' }}" readonly>
            </div>
            <div class="field">
                <label>NOMOR WHATSAPP</label>
                <input type="text" class="input" value="{{ $user?->phone ?? '' }}" placeholder="Belum diisi" readonly>
            </div>
            <button type="button" class="btn btn-primary" disabled style="opacity:.7;cursor:not-allowed;">Simpan Perubahan Profil</button>
        </section>

        <section class="panel-card">
            <h2 style="margin:0 0 14px;font-size:18px;">Ganti Kata Sandi</h2>
            <div class="field">
                <label>KATA SANDI SAAT INI</label>
                <input type="password" class="input" placeholder="Masukkan kata sandi lama" readonly>
            </div>
            <div class="field">
                <label>KATA SANDI BARU</label>
                <input type="password" class="input" placeholder="Minimal 8 karakter" readonly>
            </div>
            <div class="field">
                <label>KONFIRMASI KATA SANDI BARU</label>
                <input type="password" class="input" placeholder="Ulangi kata sandi baru" readonly>
            </div>
            <button type="button" class="btn btn-teal" disabled style="opacity:.7;cursor:not-allowed;">Perbarui Kata Sandi</button>
        </section>
    </div>
@endsection
