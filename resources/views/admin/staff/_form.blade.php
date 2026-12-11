@php
    $isEdit = isset($staff) && $staff !== null;
    $profile = $staff?->pharmacistProfile;
    $selectedRoleId = (string) old('role_id', $staff?->role_id ?? '');
    $selectedActive = (string) old('is_active', $isEdit ? ($staff->is_active ? '1' : '0') : '1');
    $selectedAvailable = (string) old('is_available', $profile ? ($profile->is_available ? '1' : '0') : '1');
    $isSelfEdit = $isEdit && auth()->id() === $staff->id;
@endphp

<div style="display:grid;gap:20px;">
    <div class="form-row-2">
        <div class="field">
            <label for="name">NAMA LENGKAP <span style="color:var(--danger-txt);">*</span></label>
            <input
                id="name"
                type="text"
                name="name"
                class="input"
                value="{{ old('name', $staff?->name) }}"
                placeholder="Contoh: apt. Budi Santoso, S.Farm."
                maxlength="120"
                required
            >
            @error('name')
                <small style="display:block;margin-top:5px;font-size:12px;color:var(--danger-txt);font-weight:600;">{{ $message }}</small>
            @enderror
        </div>

        <div class="field">
            <label for="email">EMAIL RESMI STAF <span style="color:var(--danger-txt);">*</span></label>
            <input
                id="email"
                type="email"
                name="email"
                class="input"
                value="{{ old('email', $staff?->email) }}"
                placeholder="nama@samudrafarma.com"
                maxlength="150"
                required
            >
            @error('email')
                <small style="display:block;margin-top:5px;font-size:12px;color:var(--danger-txt);font-weight:600;">{{ $message }}</small>
            @enderror
        </div>
    </div>

    <div class="form-row-2">
        <div class="field">
            <label for="phone">NOMOR TELEPON / WHATSAPP</label>
            <input
                id="phone"
                type="text"
                name="phone"
                class="input"
                value="{{ old('phone', $staff?->phone) }}"
                placeholder="08xxxxxxxxxx"
                maxlength="20"
            >
            @error('phone')
                <small style="display:block;margin-top:5px;font-size:12px;color:var(--danger-txt);font-weight:600;">{{ $message }}</small>
            @enderror
        </div>

        <div class="field">
            <label for="role_id">PERAN &amp; HAK AKSES (RBAC) <span style="color:var(--danger-txt);">*</span></label>
            <select id="role_id" name="role_id" class="select" required>
                <option value="" data-role-slug="">-- Pilih Peran Staf --</option>
                @foreach ($roles as $role)
                    <option
                        value="{{ $role->id }}"
                        data-role-slug="{{ $role->slug }}"
                        @selected($selectedRoleId === (string) $role->id)
                    >
                        {{ $role->name }}
                    </option>
                @endforeach
            </select>
            @if ($isSelfEdit)
                <small style="display:block;margin-top:5px;font-size:12px;color:var(--muted);">
                    Anda sedang mengedit akun Anda sendiri; peran Admin tidak dapat diturunkan.
                </small>
            @endif
            @error('role_id')
                <small style="display:block;margin-top:5px;font-size:12px;color:var(--danger-txt);font-weight:600;">{{ $message }}</small>
            @enderror
        </div>
    </div>

    <div class="form-row-2">
        <div class="field">
            <label for="is_active">STATUS AKUN <span style="color:var(--danger-txt);">*</span></label>
            <select id="is_active" name="is_active" class="select" required>
                <option value="1" @selected($selectedActive === '1')>Aktif</option>
                <option value="0" @selected($selectedActive === '0')>Nonaktif</option>
            </select>
            @if ($isSelfEdit)
                <small style="display:block;margin-top:5px;font-size:12px;color:var(--muted);">
                    Akun yang sedang Anda gunakan tidak dapat dinonaktifkan.
                </small>
            @endif
            @error('is_active')
                <small style="display:block;margin-top:5px;font-size:12px;color:var(--danger-txt);font-weight:600;">{{ $message }}</small>
            @enderror
        </div>

        <div class="field"></div>
    </div>

    <div class="form-row-2">
        <div class="field">
            <label for="password">
                KATA SANDI
                @if (! $isEdit)
                    <span style="color:var(--danger-txt);">*</span>
                @endif
            </label>
            <input
                id="password"
                type="password"
                name="password"
                class="input"
                placeholder="{{ $isEdit ? 'Kosongkan jika tidak ingin mengubah kata sandi' : 'Minimal 8 karakter' }}"
                @if (! $isEdit) required @endif
            >
            @error('password')
                <small style="display:block;margin-top:5px;font-size:12px;color:var(--danger-txt);font-weight:600;">{{ $message }}</small>
            @enderror
        </div>

        <div class="field">
            <label for="password_confirmation">
                KONFIRMASI KATA SANDI
                @if (! $isEdit)
                    <span style="color:var(--danger-txt);">*</span>
                @endif
            </label>
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                class="input"
                placeholder="Ulangi kata sandi"
                @if (! $isEdit) required @endif
            >
        </div>
    </div>

    <div
        id="pharmacist-profile-section"
        style="display:none;padding:18px;border:1px solid var(--mint-border);border-radius:12px;background:var(--canvas);"
    >
        <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:14px;">
            <div>
                <strong style="display:block;font-size:14.5px;color:var(--ink);">Data Profil Klinis Apoteker</strong>
                <span style="font-size:12.5px;color:var(--muted);">Wajib melengkapi Nomor STRA untuk akun dengan peran Apoteker.</span>
            </div>
            <span class="badge badge-mint">Khusus Apoteker</span>
        </div>

        <div class="form-row-2">
            <div class="field">
                <label for="stra_number">NOMOR STRA <span style="color:var(--danger-txt);">*</span></label>
                <input
                    id="stra_number"
                    type="text"
                    name="stra_number"
                    class="input"
                    value="{{ old('stra_number', $profile?->stra_number) }}"
                    placeholder="Contoh: 19920814/STRA-UI/2020"
                    maxlength="80"
                >
                @error('stra_number')
                    <small style="display:block;margin-top:5px;font-size:12px;color:var(--danger-txt);font-weight:600;">{{ $message }}</small>
                @enderror
            </div>

            <div class="field">
                <label for="shift">JADWAL SHIFT</label>
                <input
                    id="shift"
                    type="text"
                    name="shift"
                    class="input"
                    value="{{ old('shift', $profile?->shift) }}"
                    placeholder="Contoh: Shift Pagi (07:00 – 14:00 WIB)"
                    maxlength="80"
                >
                @error('shift')
                    <small style="display:block;margin-top:5px;font-size:12px;color:var(--danger-txt);font-weight:600;">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="form-row-2">
            <div class="field">
                <label for="experience_label">PENGALAMAN PRAKTIK</label>
                <input
                    id="experience_label"
                    type="text"
                    name="experience_label"
                    class="input"
                    value="{{ old('experience_label', $profile?->experience_label) }}"
                    placeholder="Contoh: 5+ Tahun"
                    maxlength="50"
                >
                @error('experience_label')
                    <small style="display:block;margin-top:5px;font-size:12px;color:var(--danger-txt);font-weight:600;">{{ $message }}</small>
                @enderror
            </div>

            <div class="field">
                <label for="specialization">SPESIALISASI</label>
                <input
                    id="specialization"
                    type="text"
                    name="specialization"
                    class="input"
                    value="{{ old('specialization', $profile?->specialization) }}"
                    placeholder="Contoh: Farmasi Komunitas &amp; Anak"
                    maxlength="120"
                >
                @error('specialization')
                    <small style="display:block;margin-top:5px;font-size:12px;color:var(--danger-txt);font-weight:600;">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="field" style="margin-bottom:0;">
            <label for="is_available">KETERSEDIAAN SIAGA APOTEKER</label>
            <select id="is_available" name="is_available" class="select">
                <option value="1" @selected($selectedAvailable === '1')>Siaga / Tersedia untuk Konsultasi</option>
                <option value="0" @selected($selectedAvailable === '0')>Tidak Tersedia Sementara</option>
            </select>
            @error('is_available')
                <small style="display:block;margin-top:5px;font-size:12px;color:var(--danger-txt);font-weight:600;">{{ $message }}</small>
            @enderror
        </div>
    </div>

    <div style="display:flex;justify-content:flex-end;gap:12px;flex-wrap:wrap;padding-top:8px;border-top:1px solid var(--border-light);">
        <a href="{{ route('admin.staff.index') }}" class="btn btn-outline">Batal</a>
        <button type="submit" class="btn btn-primary">
            <i data-lucide="save"></i>
            {{ $isEdit ? 'Perbarui Akun Staf' : 'Simpan Akun Staf' }}
        </button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const roleSelect = document.getElementById('role_id');
    const section = document.getElementById('pharmacist-profile-section');
    const straInput = document.getElementById('stra_number');

    if (!roleSelect || !section || !straInput) {
        return;
    }

    const pharmacistFields = section.querySelectorAll('input, select');

    const syncPharmacistSection = () => {
        const selectedOption = roleSelect.options[roleSelect.selectedIndex];
        const isApoteker = selectedOption && selectedOption.dataset.roleSlug === 'apoteker';

        section.style.display = isApoteker ? 'block' : 'none';
        straInput.required = isApoteker;
        pharmacistFields.forEach((field) => {
            field.disabled = !isApoteker;
        });
    };

    roleSelect.addEventListener('change', syncPharmacistSection);
    syncPharmacistSection();
});
</script>
