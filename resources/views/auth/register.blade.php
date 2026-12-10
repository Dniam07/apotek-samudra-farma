<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Pasien · Apotek Samudra Farma</title>
    <style>
        :root { --forest:#0D3B2E; --teal:#0F766E; --mint:#E6F4F1; --canvas:#F8FAFC; --ink:#0F172A; --muted:#64748B; --line:#CBD5E1; --red:#B91C1C; --red-bg:#FEF2F2; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:'Segoe UI',Inter,sans-serif; background:var(--canvas); color:var(--ink); min-height:100vh; display:flex; flex-direction:column; }
        .topbar { background:#fff; border-bottom:1px solid #E2E8F0; padding:14px 28px; display:flex; justify-content:space-between; align-items:center; }
        .brand { display:flex; align-items:center; gap:10px; text-decoration:none; color:var(--ink); }
        .brand-icon { width:36px; height:36px; border-radius:10px; background:var(--forest); color:#EAB308; display:grid; place-items:center; font-weight:800; font-size:20px; }
        .brand strong { display:block; font-size:15px; color:var(--forest); }
        .brand span { display:block; font-size:11.5px; color:var(--muted); }
        .back-link { text-decoration:none; font-size:13px; font-weight:600; color:var(--teal); border:1px solid var(--line); padding:8px 14px; border-radius:999px; background:#fff; }
        .auth-wrap { flex:1; display:grid; place-items:center; padding:32px 16px; }
        .auth-card { width:100%; max-width:460px; background:#fff; border:1px solid #E2E8F0; border-radius:16px; padding:32px; box-shadow:0 10px 30px rgba(15,23,42,.05); }
        h1 { margin:0 0 6px; font-size:22px; text-align:center; color:var(--forest); }
        .sub { margin:0 0 22px; font-size:13.5px; color:var(--muted); text-align:center; }
        .field { margin-bottom:14px; }
        label { display:block; font-size:12.5px; font-weight:700; color:var(--ink); margin-bottom:6px; }
        input { width:100%; padding:11px 13px; border:1.5px solid var(--line); border-radius:10px; font-size:14px; outline:none; background:#F8FAFC; }
        input:focus { border-color:var(--teal); background:#fff; }
        .btn-primary { width:100%; padding:12px; border:none; border-radius:10px; background:var(--forest); color:#fff; font-weight:700; font-size:14.5px; cursor:pointer; margin-top:6px; }
        .btn-primary:hover { background:var(--teal); }
        .auth-footer { margin-top:18px; text-align:center; font-size:13px; color:var(--muted); }
        .auth-footer a { color:var(--teal); font-weight:700; text-decoration:none; }
        .alert { padding:11px 14px; border-radius:10px; font-size:13px; margin-bottom:16px; }
        .alert-error { background:var(--red-bg); color:var(--red); border:1px solid #FECACA; }
        .alert ul { margin:0; padding-left:18px; }
    </style>
</head>
<body>
    <header class="topbar">
        <a href="{{ route('home') }}" class="brand">
            <div class="brand-icon">+</div>
            <div>
                <strong>Apotek Samudra Farma</strong>
                <span>Layanan Kesehatan &amp; Farmasi Terpercaya</span>
            </div>
        </a>
        <a href="{{ route('home') }}" class="back-link">← Kembali ke Beranda</a>
    </header>

    <main class="auth-wrap">
        <div class="auth-card">
            <h1>Daftar Akun Pasien</h1>
            <p class="sub">Buat akun untuk mengajukan konsultasi online &amp; menyimpan riwayat konsultasi Anda.</p>

            @include('layouts.flash')

            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <div class="field">
                    <label for="name">NAMA LENGKAP</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap Anda" required autofocus>
                </div>

                <div class="field">
                    <label for="email">EMAIL</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
                </div>

                <div class="field">
                    <label for="phone">NOMOR WHATSAPP (OPSIONAL)</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
                </div>

                <div class="field">
                    <label for="password">KATA SANDI</label>
                    <input id="password" type="password" name="password" placeholder="Minimal 8 karakter" required>
                </div>

                <div class="field">
                    <label for="password_confirmation">KONFIRMASI KATA SANDI</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi kata sandi" required>
                </div>

                <button type="submit" class="btn-primary">Daftar Sekarang →</button>
            </form>

            <div class="auth-footer">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
            </div>
        </div>
    </main>
</body>
</html>
