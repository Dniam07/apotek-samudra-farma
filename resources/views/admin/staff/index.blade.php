@extends('layouts.admin')

@section('title', 'Kelola Akun Staf & Apoteker')

@section('content')
    @php
        $hasActiveFilter = $filters['search'] !== '' || $filters['role'] !== '' || $filters['status'] !== '';
    @endphp

    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">TOTAL AKUN STAF</span>
                <span class="kpi-icon"><i data-lucide="users"></i></span>
            </div>
            <div class="kpi-value">{{ $stats['total'] }} Staf</div>
            <div class="kpi-bar"><div class="kpi-bar-fill" style="width:{{ $stats['pharmacist_rate'] }}%;"></div></div>
            <div class="kpi-sub">{{ $stats['apoteker'] }} Apoteker · {{ $stats['admin'] }} Admin operasional</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">STATUS STAF AKTIF &amp; NONAKTIF</span>
                <span class="kpi-icon"><i data-lucide="user-check"></i></span>
            </div>
            <div class="kpi-value">{{ $stats['active'] }} Aktif</div>
            <div class="kpi-bar"><div class="kpi-bar-fill green" style="width:{{ $stats['active_rate'] }}%;"></div></div>
            <div class="kpi-sub">{{ $stats['inactive'] }} Nonaktif · {{ $stats['available_pharmacists'] }} Apoteker siaga</div>
        </div>
    </div>

    <section class="panel-card">
        <div class="panel-head">
            <div>
                <h2>Daftar Akun Staf &amp; Apoteker</h2>
                <span style="font-size:12.5px;color:var(--muted);">
                    Menampilkan {{ $staffMembers->total() }} akun internal apotek (Admin &amp; Apoteker)
                </span>
            </div>
            <a href="{{ route('admin.staff.create') }}" class="btn btn-edit">
                <i data-lucide="plus"></i> Tambah Staf
            </a>
        </div>

        <form method="GET" action="{{ route('admin.staff.index') }}" class="filter-bar" style="margin-bottom:18px;">
            <div class="search-box" style="flex:1 1 260px;">
                <i data-lucide="search"></i>
                <input
                    type="text"
                    name="search"
                    value="{{ $filters['search'] }}"
                    placeholder="Cari nama atau email staf..."
                    aria-label="Cari nama atau email staf"
                >
            </div>

            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                <select name="role" class="select" style="width:auto;min-width:155px;" aria-label="Filter peran staf">
                    <option value="">Semua Peran</option>
                    <option value="apoteker" @selected($filters['role'] === 'apoteker')>Apoteker</option>
                    <option value="admin" @selected($filters['role'] === 'admin')>Admin</option>
                </select>

                <select name="status" class="select" style="width:auto;min-width:150px;" aria-label="Filter status akun">
                    <option value="">Semua Status</option>
                    <option value="1" @selected($filters['status'] === '1')>Aktif</option>
                    <option value="0" @selected($filters['status'] === '0')>Nonaktif</option>
                </select>

                <button type="submit" class="btn btn-primary btn-sm">
                    <i data-lucide="filter"></i> Terapkan
                </button>

                @if ($hasActiveFilter)
                    <a href="{{ route('admin.staff.index') }}" class="btn btn-outline btn-sm">Reset</a>
                @endif
            </div>
        </form>

        <div class="list-stack">
            @forelse ($staffMembers as $staff)
                @php
                    $isAdmin = $staff->role?->slug === 'admin';
                    $profile = $staff->pharmacistProfile;
                @endphp
                <div class="list-row">
                    <div class="list-row-left">
                        <div class="row-avatar">
                            <i data-lucide="{{ $isAdmin ? 'shield' : 'user' }}"></i>
                        </div>
                        <div class="list-row-info">
                            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:3px;">
                                <strong style="margin:0;">{{ $staff->name }}</strong>
                                <span class="badge {{ $isAdmin ? 'badge-info' : 'badge-mint' }}">
                                    {{ $staff->role?->name ?? 'Staf' }}
                                </span>
                                <span class="badge {{ $staff->is_active ? 'badge-success' : 'badge-danger' }}">
                                    {{ $staff->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                                @if (auth()->id() === $staff->id)
                                    <span class="badge badge-warning">Akun Anda</span>
                                @endif
                            </div>
                            <span>
                                {{ $staff->email }}
                                @if ($staff->phone)
                                    · {{ $staff->phone }}
                                @endif
                                @if (! $isAdmin && $profile)
                                    · STRA: {{ $profile->stra_number }}
                                    @if ($profile->shift)
                                        · {{ $profile->shift }}
                                    @endif
                                @endif
                            </span>
                        </div>
                    </div>

                    <div class="list-row-actions">
                        @if (auth()->id() !== $staff->id)
                            <button
                                type="button"
                                class="btn btn-delete"
                                data-modal-open="modal-confirm-delete"
                                data-delete-url="{{ route('admin.staff.destroy', $staff) }}"
                                data-staff-name="{{ $staff->name }}"
                                data-staff-email="{{ $staff->email }}"
                            >Hapus</button>
                        @endif
                        <a href="{{ route('admin.staff.edit', $staff) }}" class="btn btn-edit">Edit Staf</a>
                    </div>
                </div>
            @empty
                <div style="padding:28px 20px;text-align:center;border:1px dashed var(--border);border-radius:12px;background:var(--canvas);">
                    <p style="margin:0 0 10px;font-weight:700;color:var(--ink);">Tidak ada akun staf ditemukan</p>
                    <p style="margin:0 0 14px;font-size:13px;color:var(--muted);">
                        @if ($hasActiveFilter)
                            Coba ubah kata kunci pencarian atau reset filter peran/status.
                        @else
                            Belum ada akun Admin atau Apoteker yang terdaftar di database.
                        @endif
                    </p>
                    @if ($hasActiveFilter)
                        <a href="{{ route('admin.staff.index') }}" class="btn btn-outline btn-sm">Reset Filter</a>
                    @endif
                </div>
            @endforelse
        </div>

        {{ $staffMembers->links('admin.staff._pagination') }}
    </section>

    {{-- Modal Konfirmasi Hapus Akun Staf (H3) --}}
    <div class="modal-backdrop" id="modal-confirm-delete" role="dialog" aria-modal="true" aria-labelledby="modal-delete-title">
        <div class="modal-box" style="max-width:440px;">
            <h3 id="modal-delete-title">Hapus Akun Staf Ini?</h3>
            <p class="modal-sub">
                Data akun yang dihapus tidak dapat dikembalikan. Jika staf memiliki riwayat klinis atau artikel, gunakan fitur Edit Staf untuk menonaktifkan akun.
            </p>

            <div style="padding:12px 14px;border:1px solid var(--danger-border);border-radius:10px;background:var(--danger-bg);margin-bottom:4px;">
                <strong id="delete-target-name" style="display:block;font-size:14px;color:var(--ink);"></strong>
                <span id="delete-target-email" style="display:block;font-size:12.5px;color:var(--danger-txt);"></span>
            </div>

            <form id="form-confirm-delete" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="modal-actions">
                    <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                    <button type="submit" class="btn btn-danger-solid">Ya, Hapus Akun</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const deleteModal = document.getElementById('modal-confirm-delete');
        const deleteForm = document.getElementById('form-confirm-delete');
        const nameTarget = document.getElementById('delete-target-name');
        const emailTarget = document.getElementById('delete-target-email');

        if (!deleteModal || !deleteForm || !nameTarget || !emailTarget) {
            return;
        }

        document.querySelectorAll('[data-delete-url]').forEach((btn) => {
            btn.addEventListener('click', () => {
                deleteForm.action = btn.getAttribute('data-delete-url') || '';
                nameTarget.textContent = btn.getAttribute('data-staff-name') || '';
                emailTarget.textContent = btn.getAttribute('data-staff-email') || '';
            });
        });

        deleteForm.addEventListener('submit', (event) => {
            if (!deleteForm.getAttribute('action')) {
                event.preventDefault();
            }
        });
    });
    </script>
@endsection
