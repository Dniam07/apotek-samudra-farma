@extends('layouts.admin')

@section('title', 'Kelola Artikel Kesehatan')

@section('content')
    @if(session('success'))
        <div class="card" style="background:#ECFDF5;border:1px solid #A7F3D0;color:#065F46;padding:12px 16px;margin-bottom:18px;font-size:13.5px;font-weight:600;">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="card" style="background:#FEF2F2;border:1px solid #FECACA;color:#991B1B;padding:12px 16px;margin-bottom:18px;font-size:13px;">
            <strong style="display:block;margin-bottom:4px;">Gagal menyimpan artikel, periksa kembali isian berikut:</strong>
            <ul style="margin:0;padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">TOTAL ARTIKEL TERBIT</span>
                <span class="kpi-icon"><i data-lucide="file-text"></i></span>
            </div>
            <div class="kpi-value">{{ $totalPublished }} Artikel</div>
            <div class="kpi-bar"><div class="kpi-bar-fill" style="width:65%;"></div></div>
            <div class="kpi-sub">Total keseluruhan: {{ $articles->total() }} artikel di database</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">TOTAL PEMBACA ARTIKEL</span>
                <span class="kpi-icon"><i data-lucide="eye"></i></span>
            </div>
            <div class="kpi-value">{{ number_format($totalViews, 0, ',', '.') }} Views</div>
            <div class="kpi-bar"><div class="kpi-bar-fill green" style="width:86%;"></div></div>
            <div class="kpi-sub">
                Topik terpopuler: {{ $topArticle->title ?? 'Belum ada data pembaca' }}
            </div>
        </div>
    </div>

    <section class="panel-card">
        <div class="panel-head">
            <h2>Daftar Artikel Kesehatan</h2>
            <button type="button" class="btn btn-edit" data-modal-open="modal-artikel-create">
                <i data-lucide="plus"></i> Tambah Artikel
            </button>
        </div>

        <div class="list-stack">
            @forelse($articles as $art)
                <div class="list-row">
                    <div class="list-row-left">
                        <div class="row-avatar"><i data-lucide="file-text"></i></div>
                        <div class="list-row-info">
                            <strong>
                                {{ $art->title }}
                                @if($art->is_published)
                                    <span class="badge badge-success" style="margin-left:6px;font-size:11px;">Terbit</span>
                                @else
                                    <span class="badge badge-mint" style="margin-left:6px;font-size:11px;">Draft</span>
                                @endif
                            </strong>
                            <span>
                                {{ $art->category->name ?? 'Tanpa Kategori' }}
                                · {{ $art->author->name ?? 'Tim Farmasi' }}
                                · {{ $art->read_time }} Menit Baca
                                · {{ number_format($art->views_count) }}x dibaca
                            </span>
                        </div>
                    </div>
                    <div class="list-row-actions">
                        <button type="button" class="btn btn-delete" data-modal-open="modal-confirm-delete-{{ $art->id }}">Hapus</button>
                        <button type="button" class="btn btn-edit" data-modal-open="modal-artikel-edit-{{ $art->id }}">Edit Artikel</button>
                    </div>
                </div>
            @empty
                <div style="text-align:center;padding:32px 16px;color:var(--muted);font-size:13.5px;">
                    Belum ada artikel kesehatan. Klik tombol <strong>Tambah Artikel</strong> di atas untuk membuat artikel pertama.
                </div>
            @endforelse
        </div>

        @if($articles->hasPages())
            <div style="margin-top:18px;">
                {{ $articles->links() }}
            </div>
        @endif
    </section>

    {{-- Modal Tambah Artikel Kesehatan --}}
    <div class="modal-backdrop" id="modal-artikel-create" role="dialog" aria-modal="true">
        <div class="modal-box" style="max-width:620px;max-height:90vh;overflow-y:auto;">
            <h3>Tambah Artikel Kesehatan Baru</h3>
            <p class="modal-sub">Tulis artikel edukasi kesehatan baru yang telah ditinjau oleh apoteker.</p>

            <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="field">
                    <label>JUDUL ARTIKEL *</label>
                    <input type="text" name="title" class="input" value="{{ old('title') }}" placeholder="Contoh: Panduan Dosis Paracetamol untuk Anak" required>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div class="field">
                        <label>KATEGORI ARTIKEL *</label>
                        <select name="article_category_id" class="select" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('article_category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label>ESTIMASI WAKTU BACA (MENIT) *</label>
                        <input type="number" name="read_time" class="input" min="1" max="60" value="{{ old('read_time', 5) }}" required>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div class="field">
                        <label>OBAT TERKAIT (OPSIONAL)</label>
                        <select name="related_medicine_id" class="select">
                            <option value="">-- Tidak Ada Obat Terkait --</option>
                            @foreach($medicines as $med)
                                <option value="{{ $med->id }}" {{ old('related_medicine_id') == $med->id ? 'selected' : '' }}>
                                    {{ $med->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label>THUMBNAIL ARTIKEL (JPG/PNG/WEBP, MAX 2MB)</label>
                        <input type="file" name="thumbnail" class="input" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                </div>

                <div class="field">
                    <label>RINGKASAN ARTIKEL (EXCERPT) *</label>
                    <textarea name="excerpt" class="textarea" rows="2" placeholder="Ringkasan singkat yang muncul di kartu daftar artikel..." required>{{ old('excerpt') }}</textarea>
                </div>

                <div class="field">
                    <label>ISI LENGKAP ARTIKEL *</label>
                    <textarea name="content" class="textarea" rows="5" placeholder="Tulis penjelasan lengkap edukasi kesehatan di sini..." required>{{ old('content') }}</textarea>
                </div>

                <div class="field">
                    <label>PERINGATAN KEAMANAN MEDIS (OPSIONAL)</label>
                    <textarea name="warning_note" class="textarea" rows="2" placeholder="Contoh: Jangan melebihi dosis harian maksimal atau konsultasikan ke dokter bila gejala berlanjut.">{{ old('warning_note') }}</textarea>
                </div>

                <div class="field" style="display:flex;align-items:center;gap:8px;">
                    <input type="checkbox" id="create_is_published" name="is_published" value="1" {{ old('is_published', true) ? 'checked' : '' }}>
                    <label for="create_is_published" style="margin:0;cursor:pointer;">Terbitkan Artikel Sekarang (Tampil di Halaman Publik)</label>
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan &amp; Terbitkan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit & Hapus per Artikel --}}
    @foreach($articles as $art)
        <div class="modal-backdrop" id="modal-artikel-edit-{{ $art->id }}" role="dialog" aria-modal="true">
            <div class="modal-box" style="max-width:620px;max-height:90vh;overflow-y:auto;">
                <h3>Edit Artikel Kesehatan</h3>
                <p class="modal-sub">Perbarui informasi artikel edukasi kesehatan di bawah ini.</p>

                <form action="{{ route('admin.articles.update', $art->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="field">
                        <label>JUDUL ARTIKEL *</label>
                        <input type="text" name="title" class="input" value="{{ $art->title }}" required>
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                        <div class="field">
                            <label>KATEGORI ARTIKEL *</label>
                            <select name="article_category_id" class="select" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ $art->article_category_id == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field">
                            <label>ESTIMASI WAKTU BACA (MENIT) *</label>
                            <input type="number" name="read_time" class="input" min="1" max="60" value="{{ $art->read_time }}" required>
                        </div>
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                        <div class="field">
                            <label>OBAT TERKAIT (OPSIONAL)</label>
                            <select name="related_medicine_id" class="select">
                                <option value="">-- Tidak Ada Obat Terkait --</option>
                                @foreach($medicines as $med)
                                    <option value="{{ $med->id }}" {{ $art->related_medicine_id == $med->id ? 'selected' : '' }}>
                                        {{ $med->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field">
                            <label>GANTI THUMBNAIL (OPSIONAL, MAX 2MB)</label>
                            <input type="file" name="thumbnail" class="input" accept=".jpg,.jpeg,.png,.webp">
                        </div>
                    </div>

                    <div class="field">
                        <label>RINGKASAN ARTIKEL (EXCERPT) *</label>
                        <textarea name="excerpt" class="textarea" rows="2" required>{{ $art->excerpt }}</textarea>
                    </div>

                    <div class="field">
                        <label>ISI LENGKAP ARTIKEL *</label>
                        <textarea name="content" class="textarea" rows="5" required>{{ $art->content }}</textarea>
                    </div>

                    <div class="field">
                        <label>PERINGATAN KEAMANAN MEDIS (OPSIONAL)</label>
                        <textarea name="warning_note" class="textarea" rows="2">{{ $art->warning_note }}</textarea>
                    </div>

                    <div class="field" style="display:flex;align-items:center;gap:8px;">
                        <input type="checkbox" id="edit_is_published_{{ $art->id }}" name="is_published" value="1" {{ $art->is_published ? 'checked' : '' }}>
                        <label for="edit_is_published_{{ $art->id }}" style="margin:0;cursor:pointer;">Terbitkan Artikel (Tampil di Halaman Publik)</label>
                    </div>

                    <div class="modal-actions">
                        <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="modal-backdrop" id="modal-confirm-delete-{{ $art->id }}" role="dialog" aria-modal="true">
            <div class="modal-box" style="max-width:420px;">
                <h3>Hapus Artikel Ini?</h3>
                <p class="modal-sub">
                    Artikel <strong>"{{ $art->title }}"</strong> yang sudah dihapus tidak dapat dikembalikan. Pastikan pilihan Anda sudah benar.
                </p>
                <form action="{{ route('admin.articles.destroy', $art->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-actions">
                        <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                        <button type="submit" class="btn btn-danger-solid">Ya, Hapus Data</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endsection