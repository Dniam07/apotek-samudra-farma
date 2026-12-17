@extends($user->hasRole('admin', 'apoteker') ? 'layouts.admin' : 'layouts.app')

@section('title', 'Profil Saya')

@section('content')
    @php
        $roleSlug = $user->role?->slug;
        $roleName = $user->role?->name ?? 'Pengguna';
        $roleBadgeClass = match ($roleSlug) {
            'admin' => 'badge-info',
            'apoteker' => 'badge-mint',
            default => 'badge-success',
        };
    @endphp

    @if (! $user->hasRole('admin', 'apoteker'))
        <div class="panel-card" style="margin-bottom:20px;">
            <div class="panel-head" style="margin-bottom:0;">
                <div>
                    <h1 style="margin:0;font-size:22px;color:var(--ink);">Profil Saya</h1>
                    <p style="margin:4px 0 0;font-size:13.5px;color:var(--muted);">
                        Kelola informasi akun dan keamanan kata sandi Anda di Apotek Samudra Farma.
                    </p>
                </div>
                <span class="badge {{ $roleBadgeClass }}">{{ $roleName }}</span>
            </div>
        </div>
    @endif

    <div class="consult-grid">
        <div style="display:flex;flex-direction:column;gap:20px;">
            <section class="panel-card">
                <div class="panel-head">
                    <div>
                        <h2 style="margin:0;font-size:18px;">Informasi Profil Akun</h2>
                        <span style="font-size:12.5px;color:var(--muted);">
                            Perbarui nama lengkap, email, dan nomor telepon akun Anda.
                        </span>
                    </div>
                    <div style="display:flex;gap:6px;flex-wrap:wrap;">
                        <span class="badge {{ $roleBadgeClass }}">{{ $roleName }}</span>
                        <span class="badge {{ $user->is_active ? 'badge-success' : 'badge-danger' }}">
                            {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                </div>

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="field">
                        <label for="name">NAMA LENGKAP <span style="color:var(--danger-txt);">*</span></label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            class="input"
                            value="{{ old('name', $user->name) }}"
                            maxlength="120"
                            required
                        >
                        @error('name')
                            <small style="display:block;margin-top:5px;font-size:12px;color:var(--danger-txt);font-weight:600;">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="email">EMAIL <span style="color:var(--danger-txt);">*</span></label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            class="input"
                            value="{{ old('email', $user->email) }}"
                            maxlength="150"
                            required
                        >
                        @error('email')
                            <small style="display:block;margin-top:5px;font-size:12px;color:var(--danger-txt);font-weight:600;">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="phone">NOMOR TELEPON / WHATSAPP</label>
                        <input
                            id="phone"
                            type="text"
                            name="phone"
                            class="input"
                            value="{{ old('phone', $user->phone) }}"
                            placeholder="08xxxxxxxxxx"
                            maxlength="20"
                        >
                        @error('phone')
                            <small style="display:block;margin-top:5px;font-size:12px;color:var(--danger-txt);font-weight:600;">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="save"></i> Simpan Perubahan Profil
                    </button>
                </form>
            </section>

            @if ($user->hasRole('apoteker'))
                @php
                    $pharmacistProfile = $user->pharmacistProfile;
                @endphp
                <section class="panel-card">
                    <div class="panel-head">
                        <div>
                            <h2 style="margin:0;font-size:18px;">Informasi Profesional Apoteker</h2>
                            <span style="font-size:12.5px;color:var(--muted);">
                                Informasi ini bersifat baca-saja dan dikelola oleh Admin melalui modul Staf.
                            </span>
                        </div>
                        <span class="badge badge-mint">Read-Only</span>
                    </div>

                    @if ($pharmacistProfile)
                        <div class="info-panel" style="display:grid;gap:12px;">
                            <div class="form-row-2">
                                <div>
                                    <span style="display:block;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;">Nomor STRA</span>
                                    <strong style="font-size:13.5px;color:var(--ink);">{{ $pharmacistProfile->stra_number }}</strong>
                                </div>
                                <div>
                                    <span style="display:block;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;">Jadwal Shift</span>
                                    <strong style="font-size:13.5px;color:var(--ink);">{{ $pharmacistProfile->shift ?: 'Belum diatur' }}</strong>
                                </div>
                            </div>

                            <div class="form-row-2">
                                <div>
                                    <span style="display:block;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;">Pengalaman</span>
                                    <strong style="font-size:13.5px;color:var(--ink);">{{ $pharmacistProfile->experience_label ?: 'Belum diatur' }}</strong>
                                </div>
                                <div>
                                    <span style="display:block;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;">Spesialisasi</span>
                                    <strong style="font-size:13.5px;color:var(--ink);">{{ $pharmacistProfile->specialization ?: 'Belum diatur' }}</strong>
                                </div>
                            </div>

                            <div>
                                <span style="display:block;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;margin-bottom:4px;">Status Ketersediaan</span>
                                <span class="badge {{ $pharmacistProfile->is_available ? 'badge-success' : 'badge-warning' }}">
                                    {{ $pharmacistProfile->is_available ? 'Siaga / Tersedia' : 'Tidak Tersedia Sementara' }}
                                </span>
                            </div>
                        </div>
                    @else
                        <div class="info-panel">
                            <p style="margin:0;font-size:13px;color:var(--muted);">
                                Data profil profesional Apoteker belum tersedia. Silakan hubungi Admin untuk melengkapi profil Anda melalui modul Staf.
                            </p>
                        </div>
                    @endif
                </section>
            @endif
        </div>

        <section class="panel-card">
            <div class="panel-head">
                <div>
                    <h2 style="margin:0;font-size:18px;">Ganti Kata Sandi</h2>
                    <span style="font-size:12.5px;color:var(--muted);">
                        Masukkan kata sandi saat ini untuk memverifikasi perubahan kata sandi baru.
                    </span>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.password.update') }}">
                @csrf
                @method('PUT')

                <div class="field">
                    <label for="current_password">KATA SANDI SAAT INI <span style="color:var(--danger-txt);">*</span></label>
                    <input
                        id="current_password"
                        type="password"
                        name="current_password"
                        class="input"
                        placeholder="Masukkan kata sandi lama"
                        required
                    >
                    @error('current_password')
                        <small style="display:block;margin-top:5px;font-size:12px;color:var(--danger-txt);font-weight:600;">{{ $message }}</small>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">KATA SANDI BARU <span style="color:var(--danger-txt);">*</span></label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="input"
                        placeholder="Minimal 8 karakter"
                        required
                    >
                    @error('password')
                        <small style="display:block;margin-top:5px;font-size:12px;color:var(--danger-txt);font-weight:600;">{{ $message }}</small>
                    @enderror
                </div>

                <div class="field">
                    <label for="password_confirmation">KONFIRMASI KATA SANDI BARU <span style="color:var(--danger-txt);">*</span></label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        class="input"
                        placeholder="Ulangi kata sandi baru"
                        required
                    >
                    @error('password_confirmation')
                        <small style="display:block;margin-top:5px;font-size:12px;color:var(--danger-txt);font-weight:600;">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-teal">
                    <i data-lucide="key-round"></i> Perbarui Kata Sandi
                </button>
            </form>
        </section>
    </div>
@endsection
