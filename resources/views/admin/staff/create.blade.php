@extends('layouts.admin')

@section('title', 'Tambah Akun Staf')

@section('content')
    <section class="panel-card">
        <div class="panel-head">
            <div>
                <h2>Tambah Akun Staf &amp; Apoteker Baru</h2>
                <span style="font-size:12.5px;color:var(--muted);">
                    Buat akun internal Admin atau Apoteker beserta kredensial dan hak aksesnya.
                </span>
            </div>
            <a href="{{ route('admin.staff.index') }}" class="btn btn-outline btn-sm">
                <i data-lucide="arrow-left"></i> Kembali ke Daftar Staf
            </a>
        </div>

        <form method="POST" action="{{ route('admin.staff.store') }}">
            @csrf
            @include('admin.staff._form', ['staff' => null, 'roles' => $roles])
        </form>
    </section>
@endsection
