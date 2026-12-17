@extends('layouts.admin')

@section('title', 'Edit Akun Staf')

@section('content')
    <section class="panel-card">
        <div class="panel-head">
            <div>
                <h2>Edit Akun Staf: {{ $staff->name }}</h2>
                <span style="font-size:12.5px;color:var(--muted);">
                    Perbarui identitas, peran, status aktif, kata sandi, atau profil klinis Apoteker.
                </span>
            </div>
            <a href="{{ route('admin.staff.index') }}" class="btn btn-outline btn-sm">
                <i data-lucide="arrow-left"></i> Kembali ke Daftar Staf
            </a>
        </div>

        <form method="POST" action="{{ route('admin.staff.update', $staff) }}">
            @csrf
            @method('PUT')
            @include('admin.staff._form', ['staff' => $staff, 'roles' => $roles])
        </form>
    </section>
@endsection
