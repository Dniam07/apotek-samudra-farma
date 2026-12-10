@extends('layouts.admin')

@section('title', 'Profil Saya')

@section('content')
    <div class="consult-grid">
        <section class="panel-card">
            <h2 style="margin:0 0 14px;font-size:18px;">Informasi Profil Akun</h2>
            <div class="field">
                <label>NAMA LENGKAP</label>
                <input type="text" class="input" value="Deniar Aufan Ni'am">
            </div>
            <div class="field">
                <label>EMAIL</label>
                <input type="email" class="input" value="admin@samudrafarma.com">
            </div>
            <div class="field">
                <label>NOMOR WHATSAPP</label>
                <input type="text" class="input" value="081234567890">
            </div>
            <button type="button" class="btn btn-primary">Simpan Perubahan Profil</button>
        </section>

        <section class="panel-card">
            <h2 style="margin:0 0 14px;font-size:18px;">Ganti Kata Sandi</h2>
            <div class="field">
                <label>KATA SANDI SAAT INI</label>
                <input type="password" class="input" placeholder="Masukkan kata sandi lama">
            </div>
            <div class="field">
                <label>KATA SANDI BARU</label>
                <input type="password" class="input" placeholder="Minimal 8 karakter">
            </div>
            <div class="field">
                <label>KONFIRMASI KATA SANDI BARU</label>
                <input type="password" class="input" placeholder="Ulangi kata sandi baru">
            </div>
            <button type="button" class="btn btn-teal">Perbarui Kata Sandi</button>
        </section>
    </div>
@endsection
